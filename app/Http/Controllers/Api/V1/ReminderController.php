<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ReminderCampaign;
use App\Models\ReminderRecipient;
use App\Services\ReminderMessageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Jobs\SendFonnteReminderJob;

class ReminderController extends Controller
{
    /**
     * Menyiapkan reminder manual.
     */
    public function manual(
        Request $request,
        ReminderMessageService $messageService
    ) {
        // 1. Validasi request
        $validated = $request->validate([
            'recipients' => 'required|array|min:1|max:100',
            'recipients.*.kd_krd' => 'required|string',
            'recipients.*.kd_cust' => 'required|string',
        ]);

        $selectedRecipients = collect($validated['recipients'])
            ->map(fn($item) => [
                'kd_krd' => trim($item['kd_krd']),
                'kd_cust' => trim($item['kd_cust']),
            ])
            ->values()
            ->all();

        // 2. Periksa duplikasi pasangan kd_krd + kd_cust
        $uniquePairs = collect($selectedRecipients)
            ->map(fn($item) => $item['kd_krd'] . '|' . $item['kd_cust'])
            ->unique();

        if ($uniquePairs->count() !== count($selectedRecipients)) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat penerima duplikat.',
            ], 422);
        }

        // 3. Ambil data pinjaman dan customer

        // 3. Ambil pasangan kd_krd dan kd_cust dari tr_kredit
        // Membuat subquery untuk mengelompokkan transaksi angsuran
        $angsuran = DB::table('tr_kredit')
            ->select('kd_krd')
            ->selectRaw('SUM(ang_pokok) AS ang_pokok')
            ->groupBy('kd_krd');

        // 4. Ambil data kredit dan pemilik kredit
        $query = DB::table('tm_kredit as k')
            ->joinSub($angsuran, 'tr', function ($join) {
                $join->on('k.kd_krd', '=', 'tr.kd_krd');
            })
            ->join('tm_customer as c', 'k.kd_cust', '=', 'c.kd_cust')
            ->where(function ($where) use ($selectedRecipients) {
                foreach ($selectedRecipients as $item) {
                    $where->orWhere(function ($pair) use ($item) {
                        $pair->where('k.kd_krd', $item['kd_krd'])
                            ->where('k.kd_cust', $item['kd_cust']);
                    });
                }
            })
            // Pastikan kredit masih memiliki sisa pokok
            ->whereColumn('tr.ang_pokok', '<', 'k.realisasi')
            ->select(
                'k.kd_krd',
                'k.kd_cust',
                'k.jt',
                'c.id as customer_id',
                'c.nm_cust',
                'c.hp'
            );

        $data = $query->get();

        $data = $data->map(function ($item) {
            $item->kd_krd = trim($item->kd_krd);
            $item->kd_cust = trim($item->kd_cust);
            $item->nm_cust = trim($item->nm_cust);

            return $item;
        });

        // 4. Pastikan setiap pasangan hanya menghasilkan satu customer
        $dataByPair = $data->groupBy(
            fn($item) => $item->kd_krd . '|' . $item->kd_cust
        );

        $recipients = collect();
        $errors = [];

        foreach ($selectedRecipients as $item) {
            $key = $item['kd_krd'] . '|' . $item['kd_cust'];
            $matches = $dataByPair->get($key, collect());

            if ($matches->count() === 0) {
                $errors[] = [
                    'kd_krd' => $item['kd_krd'],
                    'kd_cust' => $item['kd_cust'],
                    'message' => 'Data pinjaman atau customer tidak ditemukan.',
                ];

                continue;
            }

            if ($matches->count() > 1) {
                $errors[] = [
                    'kd_krd' => $item['kd_krd'],
                    'kd_cust' => $item['kd_cust'],
                    'message' => 'Data customer tidak unik. Perlu pemeriksaan data.',
                ];

                continue;
            }

            $customer = $matches->first();

            // 5. Normalisasi nomor HP
            $nomor = $this->normalizePhone($customer->hp);

            if (!$nomor) {
                $errors[] = [
                    'kd_krd' => $item['kd_krd'],
                    'kd_cust' => $item['kd_cust'],
                    'message' => 'Nomor HP tidak valid atau kosong.',
                ];

                continue;
            }

            // 6. Format tanggal jatuh tempo
            $tanggalJatuhTempo = '-';

            if (!empty($customer->jt)) {
                try {
                    $tanggalJatuhTempo = Carbon::parse(
                        $customer->jt
                    )->format('d-m-Y');
                } catch (\Throwable $e) {
                    $tanggalJatuhTempo = (string) $customer->jt;
                }
            }

            // 7. Buat isi pesan
            $message = $messageService->make([
                'nama' => $customer->nm_cust,
                'kd_krd' => $customer->kd_krd,
                'jt' => $tanggalJatuhTempo,
            ]);

            $recipients->push([
                'kd_krd' => $customer->kd_krd,
                'kd_cust' => $customer->kd_cust,
                'nm_cust' => $customer->nm_cust,
                'jt' => $tanggalJatuhTempo,
                'no_hp' => $nomor,
                'message' => $message,
            ]);
        }

        // Jika ada satu saja data yang bermasalah, batalkan semuanya
        if (!empty($errors)) {
            return response()->json([
                'success' => false,
                'message' => 'Sebagian data penerima tidak dapat diproses.',
                'errors' => $errors,
            ], 422);
        }



        // 8. Simpan campaign dan seluruh penerima
        $campaign = DB::transaction(function () use ($recipients) {
            $campaign = ReminderCampaign::create([
                'method' => 'manual',
                'total' => $recipients->count(),
                'success' => 0,
                'failed' => 0,
                'skipped' => 0,
                'status' => 'processing',
            ]);

            foreach ($recipients as $item) {
                $campaign->recipients()->create([
                    'kd_krd' => $item['kd_krd'],
                    'kd_cust' => $item['kd_cust'],
                    'no_hp' => $item['no_hp'],
                    'message' => $item['message'],
                    'status' => 'prepared',
                ]);
            }

            return $campaign;
        });

        // 9. Siapkan URL WhatsApp
        // 9. Siapkan URL WhatsApp
        $campaign->load('recipients');

        // Buat collection berdasarkan pasangan kode kredit dan customer
        $recipientDataByPair = $recipients->keyBy(
            fn($item) => $item['kd_krd'] . '|' . $item['kd_cust']
        );

        $result = $campaign->recipients->map(function ($item) use ($recipientDataByPair) {

            $key = trim($item->kd_krd) . '|' . trim($item->kd_cust);

            $recipientData = $recipientDataByPair->get($key);

            return [
                'id' => $item->id,
                'kd_krd' => trim($item->kd_krd),
                'kd_cust' => trim($item->kd_cust),
                'nm_cust' => $recipientData['nm_cust'],
                'jt' => $recipientData['jt'],
                'no_hp' => $item->no_hp,
                'message' => $item->message,
                'wa_url' => 'https://wa.me/'
                    . $item->no_hp
                    . '?text=' . urlencode($item->message),
                'status' => $item->status,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesan reminder berhasil disiapkan.',
            'data' => [
                'campaign_id' => $campaign->id,
                'total' => $campaign->total,
                'status' => $campaign->status,
                'recipients' => $result,
            ],
        ], 201);
    }

    public function automatic(
        Request $request,
        ReminderMessageService $messageService
    ) {
        // 1. Validasi request
        $validated = $request->validate([
            'recipients' => 'required|array|min:1|max:100',
            'recipients.*.kd_krd' => 'required|string',
            'recipients.*.kd_cust' => 'required|string',
        ]);

        $selectedRecipients = collect($validated['recipients'])
            ->map(fn($item) => [
                'kd_krd' => trim($item['kd_krd']),
                'kd_cust' => trim($item['kd_cust']),
            ])
            ->values()
            ->all();

        // 2. Periksa duplikasi input
        $uniquePairs = collect($selectedRecipients)
            ->map(fn($item) => $item['kd_krd'] . '|' . $item['kd_cust'])
            ->unique();

        if ($uniquePairs->count() !== count($selectedRecipients)) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat penerima duplikat.',
            ], 422);
        }

        // 3. Periksa pengiriman hari ini
        $today = Carbon::today();

        $alreadySent = DB::table('reminder_recipients as rr')
            ->whereDate('rr.created_at', $today)
            ->whereIn('rr.status', [
                'pending',
                'sending',
                'processing',
                'success',
                'sent',
            ])
            ->select('rr.kd_krd', 'rr.kd_cust')
            ->get()
            ->map(function ($item) {
                return trim($item->kd_krd)
                    . '|'
                    . trim($item->kd_cust);
            })
            ->flip();

        // 4. Pisahkan penerima yang boleh dikirim dan di-skip
        $eligibleRecipients = [];
        $skippedRecipients = [];

        foreach ($selectedRecipients as $recipient) {
            $key = $recipient['kd_krd']
                . '|'
                . $recipient['kd_cust'];

            if ($alreadySent->has($key)) {
                $skippedRecipients[] = $recipient;
            } else {
                $eligibleRecipients[] = $recipient;
            }
        }

        // 5. Subquery transaksi angsuran
        $angsuran = DB::table('tr_kredit')
            ->select('kd_krd')
            ->selectRaw('SUM(ang_pokok) AS ang_pokok')
            ->groupBy('kd_krd');

        // 6. Ambil data hanya untuk penerima yang eligible
        $data = collect();

        if (!empty($eligibleRecipients)) {
            $data = DB::table('tm_kredit as k')
                ->joinSub($angsuran, 'tr', function ($join) {
                    $join->on('k.kd_krd', '=', 'tr.kd_krd');
                })
                ->join('tm_customer as c', 'k.kd_cust', '=', 'c.kd_cust')
                ->where(function ($where) use ($eligibleRecipients) {
                    foreach ($eligibleRecipients as $item) {
                        $where->orWhere(function ($pair) use ($item) {
                            $pair->where('k.kd_krd', $item['kd_krd'])
                                ->where('k.kd_cust', $item['kd_cust']);
                        });
                    }
                })
                // Hanya kredit yang masih memiliki sisa pokok
                ->whereColumn('tr.ang_pokok', '<', 'k.realisasi')
                ->select(
                    'k.kd_krd',
                    'k.kd_cust',
                    'k.jt',
                    'c.id as customer_id',
                    'c.nm_cust',
                    'c.hp'
                )
                ->get()
                ->map(function ($item) {
                    $item->kd_krd = trim($item->kd_krd);
                    $item->kd_cust = trim($item->kd_cust);
                    $item->nm_cust = trim($item->nm_cust);

                    return $item;
                });
        }

        // 7. Kelompokkan berdasarkan pasangan kode
        $dataByPair = $data->groupBy(
            fn($item) => $item->kd_krd . '|' . $item->kd_cust
        );

        $preparedRecipients = [];
        $errors = [];

        foreach ($eligibleRecipients as $item) {
            $key = $item['kd_krd'] . '|' . $item['kd_cust'];

            $matches = $dataByPair->get($key, collect());

            if ($matches->count() === 0) {
                $errors[] = [
                    ...$item,
                    'message' => 'Data kredit tidak ditemukan, sudah lunas, atau customer tidak ditemukan.',
                ];
                continue;
            }

            if ($matches->count() > 1) {
                $errors[] = [
                    ...$item,
                    'message' => 'Data customer tidak unik.',
                ];
                continue;
            }

            $customer = $matches->first();

            // 8. Normalisasi nomor HP
            $nomor = $this->normalizePhone($customer->hp);

            if (!$nomor) {
                $errors[] = [
                    ...$item,
                    'message' => 'Nomor HP tidak valid atau kosong.',
                ];
                continue;
            }

            // 9. Format tanggal jatuh tempo
            $tanggalJatuhTempo = '-';

            if (!empty($customer->jt)) {
                try {
                    $tanggalJatuhTempo = Carbon::parse(
                        $customer->jt
                    )->format('d-m-Y');
                } catch (\Throwable $e) {
                    $tanggalJatuhTempo = (string) $customer->jt;
                }
            }

            // 10. Buat pesan
            $message = $messageService->make([
                'nama' => $customer->nm_cust,
                'kd_krd' => $customer->kd_krd,
                'jt' => $tanggalJatuhTempo,
            ]);

            $preparedRecipients[] = [
                'kd_krd' => $customer->kd_krd,
                'kd_cust' => $customer->kd_cust,
                'no_hp' => $nomor,
                'message' => $message,
            ];
        }

        // 11. Batalkan jika ada data eligible yang tidak valid
        if (!empty($errors)) {
            return response()->json([
                'success' => false,
                'message' => 'Sebagian data penerima tidak dapat diproses.',
                'errors' => $errors,
            ], 422);
        }

        // 12. Simpan campaign dan seluruh recipient
        $campaign = DB::transaction(function () use (
            $preparedRecipients,
            $skippedRecipients,
            $eligibleRecipients
        ) {
            $total = count($preparedRecipients)
                + count($skippedRecipients);

            $campaign = ReminderCampaign::create([
                'method' => 'automatic',
                'total' => $total,
                'success' => 0,
                'failed' => 0,
                'skipped' => count($skippedRecipients),
                'status' => count($preparedRecipients) > 0
                    ? 'processing'
                    : 'completed',
                'completed_at' => count($preparedRecipients) === 0
                    ? now()
                    : null,
            ]);

            // Simpan penerima yang di-skip
            foreach ($skippedRecipients as $recipient) {
                $campaign->recipients()->create([
                    'kd_krd' => $recipient['kd_krd'],
                    'kd_cust' => $recipient['kd_cust'],
                    'no_hp' => '',
                    'message' => '',
                    'status' => 'skipped',
                    'error_message' => 'Sudah memiliki pengiriman reminder hari ini.',
                ]);
            }

            // Simpan penerima yang akan dikirim
            foreach ($preparedRecipients as $recipient) {
                $campaign->recipients()->create([
                    'kd_krd' => $recipient['kd_krd'],
                    'kd_cust' => $recipient['kd_cust'],
                    'no_hp' => $recipient['no_hp'],
                    'message' => $recipient['message'],
                    'status' => 'pending',
                ]);
            }

            return $campaign;
        });

        // 13. Dispatch hanya recipient pending
        $delaySeconds = max(
            0,
            (int) config('services.fonnte.delay_seconds', 5)
        );

        $campaign->recipients()
            ->where('status', 'pending')
            ->orderBy('id')
            ->get()
            ->values()
            ->each(function ($recipient, $index) use ($delaySeconds) {
                SendFonnteReminderJob::dispatch($recipient->id)
                    ->onQueue('reminders')
                    ->delay(now()->addSeconds($delaySeconds * $index));
            });

        // 14. Response
        return response()->json([
            'success' => true,
            'message' => 'Campaign reminder otomatis berhasil dibuat.',
            'data' => [
                'campaign_id' => $campaign->id,
                'method' => $campaign->method,
                'total' => $campaign->total,
                'sent_to_queue' => count($preparedRecipients),
                'skipped' => count($skippedRecipients),
                'status' => $campaign->status,
                'delay_seconds' => $delaySeconds,
            ],
        ], 201);
    }



    /**
     * Konfirmasi bahwa admin sudah mengirim pesan.
     */
    public function confirmManual($id)
    {
        return DB::transaction(function () use ($id) {
            $recipient = ReminderRecipient::with('campaign')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($recipient->campaign->method !== 'manual') {
                return response()->json([
                    'success' => false,
                    'message' => 'Penerima bukan bagian dari campaign manual.',
                ], 422);
            }

            if ($recipient->status !== 'prepared') {
                return response()->json([
                    'success' => false,
                    'message' => 'Penerima sudah diproses.',
                ], 422);
            }

            $recipient->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            $this->updateCampaignStatus($recipient->campaign_id);

            return response()->json([
                'success' => true,
                'message' => 'Konfirmasi pengiriman berhasil dicatat.',
            ]);
        });
    }

    /**
     * Melewati penerima.
     */
    public function skipManual($id)
    {
        return DB::transaction(function () use ($id) {
            $recipient = ReminderRecipient::with('campaign')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($recipient->campaign->method !== 'manual') {
                return response()->json([
                    'success' => false,
                    'message' => 'Penerima bukan bagian dari campaign manual.',
                ], 422);
            }

            if ($recipient->status !== 'prepared') {
                return response()->json([
                    'success' => false,
                    'message' => 'Penerima sudah diproses.',
                ], 422);
            }

            $recipient->update([
                'status' => 'skipped',
            ]);

            $this->updateCampaignStatus($recipient->campaign_id);

            return response()->json([
                'success' => true,
                'message' => 'Penerima berhasil dilewati.',
            ]);
        });
    }

    /**
     * Mengambil status campaign dan seluruh penerima.
     */
    public function status($id)
    {
        // 1. Ambil campaign dan seluruh recipient
        $campaign = ReminderCampaign::with('recipients')
            ->findOrFail($id);

        $recipients = $campaign->recipients;

        // 2. Hitung status setiap recipient
        $counts = $recipients->countBy('status');

        // 3. Siapkan pasangan kd_krd dan kd_cust
        $pairs = $recipients->map(fn($item) => [
            'kd_krd' => trim($item->kd_krd),
            'kd_cust' => trim($item->kd_cust),
        ]);

        // 4. Ambil data customer dan jatuh tempo
        $customerData = collect();

        if ($pairs->isNotEmpty()) {

            // Subquery untuk menghindari duplikasi transaksi
            $angsuran = DB::table('tr_kredit')
                ->select('kd_krd', 'kd_cust')
                ->groupBy('kd_krd', 'kd_cust');

            $customerData = DB::table('tm_kredit as k')
                ->joinSub($angsuran, 'tr', function ($join) {
                    $join->on('k.kd_krd', '=', 'tr.kd_krd');
                })
                ->join('tm_customer as c', 'tr.kd_cust', '=', 'c.kd_cust')
                ->where(function ($where) use ($pairs) {
                    foreach ($pairs as $pair) {
                        $where->orWhere(function ($query) use ($pair) {
                            $query->where('k.kd_krd', $pair['kd_krd'])
                                ->where('tr.kd_cust', $pair['kd_cust']);
                        });
                    }
                })
                ->select(
                    'k.kd_krd',
                    'tr.kd_cust',
                    'k.jt',
                    'c.nm_cust',
                    'c.hp as no_hp'
                )
                ->get()
                ->map(function ($item) {
                    $item->kd_krd = trim($item->kd_krd);
                    $item->kd_cust = trim($item->kd_cust);
                    $item->nm_cust = trim($item->nm_cust);
                    $item->no_hp = trim($item->no_hp ?? '');

                    // Format jatuh tempo
                    $item->jt = !empty($item->jt)
                        ? Carbon::parse($item->jt)->format('d-m-Y')
                        : '-';

                    return $item;
                });
        }

        // 5. Kelompokkan berdasarkan pasangan kredit dan customer
        $customerDataByPair = $customerData->groupBy(
            fn($item) => $item->kd_krd . '|' . $item->kd_cust
        );

        // 6. Tambahkan nama dan jatuh tempo ke setiap recipient
        $result = $recipients->map(function ($item) use ($customerDataByPair) {

            $key = trim($item->kd_krd) . '|' . trim($item->kd_cust);

            $customer = $customerDataByPair->get($key, collect())->first();

            // Tambahkan atribut sementara, tidak disimpan ke database
            $item->setAttribute(
                'nm_cust',
                $customer?->nm_cust ?? '-'
            );

            $item->setAttribute(
                'jt',
                $customer?->jt ?? '-'
            );

            $item->setAttribute('no_hp', $customer?->no_hp ?? '-');

            return $item;
        });

        // 7. Response
        return response()->json([
            'success' => true,
            'data' => [
                'campaign_id' => $campaign->id,
                'method' => $campaign->method,
                'total' => $campaign->total,

                'summary' => [
                    'pending' => $counts->get('pending', 0),
                    'sending' => $counts->get('sending', 0),
                    'processing' => $counts->get('processing', 0),
                    'sent' => $counts->get('sent', 0),
                    'success' => $counts->get('success', 0),
                    'failed' => $counts->get('failed', 0),
                    'skipped' => $counts->get('skipped', 0),
                ],

                'status' => $campaign->status,
                'recipients' => $result,
            ],
        ]);
    }

    /**
     * Memperbarui nomor HP ke format internasional Indonesia.
     */
    private function normalizePhone($phone)
    {
        if (empty($phone)) {
            return null;
        }

        $number = preg_replace('/\D/', '', $phone);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        // Validasi sederhana nomor Indonesia
        if (!preg_match('/^62[1-9][0-9]{7,12}$/', $number)) {
            return null;
        }

        return $number;
    }

    /**
     * Memperbarui jumlah dan status campaign.
     */
    private function updateCampaignStatus($campaignId)
    {
        $campaign = ReminderCampaign::with('recipients')
            ->findOrFail($campaignId);

        $recipients = $campaign->recipients;

        $success = $recipients
            ->whereIn('status', ['sent', 'success'])
            ->count();

        $failed = $recipients
            ->where('status', 'failed')
            ->count();

        $skipped = $recipients
            ->where('status', 'skipped')
            ->count();

        $finished = $success + $failed + $skipped;

        $completed = $finished === $recipients->count();

        $campaign->update([
            'success' => $success,
            'failed' => $failed,
            'skipped' => $skipped,
            'status' => $completed ? 'completed' : 'processing',
            'completed_at' => $completed ? now() : null,
        ]);
    }


    public function fonnteStatus(Request $request, string $secret)
    {
        // 1. Verifikasi secret webhook
        $expectedSecret = config('services.fonnte.webhook_secret');

        if (
            !$expectedSecret ||
            !hash_equals($expectedSecret, $secret)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized webhook.',
            ], 403);
        }

        // 2. Ambil ID pesan dan state
        $fonnteId = $request->input('id');
        $stateId = $request->input('stateid');

        if (!$fonnteId && !$stateId) {
            return response()->json([
                'success' => false,
                'message' => 'ID pesan atau state ID tidak ditemukan.',
            ], 422);
        }

        // 3. Cari penerima berdasarkan ID Fonnte
        $recipient = ReminderRecipient::query()
            ->when($fonnteId, function ($query) use ($fonnteId) {
                $query->where('fonnte_id', (string) $fonnteId);
            })
            ->when(!$fonnteId && $stateId, function ($query) use ($stateId) {
                $query->where('fonnte_stateid', (string) $stateId);
            })
            ->first();

        if (!$recipient) {
            return response()->json([
                'success' => false,
                'message' => 'Penerima dengan ID Fonnte tersebut tidak ditemukan.',
            ], 404);
        }

        // 4. Normalisasi status dari Fonnte
        $fonnteStatus = strtolower(
            trim((string) $request->input('status', ''))
        );

        $fonnteState = $request->input('state');

        $newStatus = $recipient->status;
        $sentAt = $recipient->sent_at;
        $successAt = $recipient->success_at;
        $errorMessage = $recipient->error_message;

        switch ($fonnteStatus) {
            case 'pending':
            case 'waiting':
            case 'processing':
                $newStatus = 'processing';
                break;

            case 'sent':
                // Fonnte melaporkan pesan berhasil dikirim
                $newStatus = 'success';
                $sentAt = $sentAt ?? now();
                $successAt = $successAt ?? now();
                $errorMessage = null;
                break;

            case 'failed':
            case 'invalid':
            case 'expired':
            case 'url unreachable':
                $newStatus = 'failed';
                $errorMessage = 'Status Fonnte: ' . $fonnteStatus;
                break;
        }

        // 5. Simpan perubahan status
        DB::transaction(function () use (
            $recipient,
            $request,
            $fonnteId,
            $stateId,
            $fonnteStatus,
            $fonnteState,
            $newStatus,
            $sentAt,
            $successAt,
            $errorMessage
        ) {
            $recipient->update([
                'fonnte_id' => $fonnteId
                    ? (string) $fonnteId
                    : $recipient->fonnte_id,

                'fonnte_stateid' => $stateId
                    ? (string) $stateId
                    : $recipient->fonnte_stateid,

                'fonnte_status' => $fonnteStatus ?: $recipient->fonnte_status,

                'fonnte_state' => is_string($fonnteState)
                    ? $fonnteState
                    : ($fonnteState !== null
                        ? json_encode($fonnteState)
                        : $recipient->fonnte_state),

                'delivery_response' => $request->all(),

                'status' => $newStatus,
                'sent_at' => $sentAt,
                'success_at' => $successAt,
                'error_message' => $errorMessage,
            ]);

            $this->updateCampaignStatus($recipient->campaign_id);
        });

        return response()->json([
            'success' => true,
            'message' => 'Status pesan berhasil diperbarui.',
        ]);
    }
}

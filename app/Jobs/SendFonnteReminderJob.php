<?php

namespace App\Jobs;

use App\Models\ReminderRecipient;
use App\Models\ReminderCampaign;
use App\Services\FonnteService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Throwable;

class SendFonnteReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Jangan retry otomatis untuk menghindari pesan ganda
    // ketika request sebenarnya sudah diterima Fonnte.
    public $tries = 1;

    public $timeout = 45;

    public function __construct(
        public int $recipientId
    ) {}

    public function handle(FonnteService $fonnte): void
    {
        $recipient = ReminderRecipient::find($this->recipientId);

        if (!$recipient || $recipient->status !== 'pending') {
            return;
        }

        $recipient->update([
            'status' => 'sending',
            'attempts' => $recipient->attempts + 1,
            'error_message' => null,
        ]);

        try {
            $result = $fonnte->send(
                $recipient->no_hp,
                $recipient->message
            );

            if (!$result['success']) {
                $recipient->update([
                    'status' => 'failed',
                    'fonnte_response' => $result['response'],
                    'error_message' => $result['message'],
                ]);

                $this->updateCampaign($recipient->campaign_id);
                return;
            }

            $recipient->update([
                'status' => 'processing',
                'fonnte_id' => $result['fonnte_id'],
                'fonnte_status' => $result['process'],
                'fonnte_response' => $result['response'],
                'error_message' => null,
            ]);

            $this->updateCampaign($recipient->campaign_id);

        } catch (Throwable $e) {
            $recipient->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $this->updateCampaign($recipient->campaign_id);
        }
    }

    private function updateCampaign($campaignId): void
    {
        DB::transaction(function () use ($campaignId) {
            $campaign = ReminderCampaign::with('recipients')
                ->lockForUpdate()
                ->find($campaignId);

            if (!$campaign) {
                return;
            }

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
                'status' => $completed
                    ? 'completed'
                    : 'processing',
                'completed_at' => $completed ? now() : null,
            ]);
        });
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AngsuranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $reminder = DB::table('reminder_recipients')
            ->select('kd_krd', 'kd_cust')
            ->selectRaw('MAX(created_at) AS tanggal_reminder')
            ->whereIn('status', ['sent', 'success', 'processing'])
            ->groupBy('kd_krd', 'kd_cust');

        $angsuran = DB::table('tr_kredit')
            ->select('kd_krd')
            ->selectRaw('SUM(ang_pokok) AS ang_pokok')
            ->groupBy('kd_krd');

        $query = DB::table('tm_kredit as k')
            ->joinSub($angsuran, 'tr', function ($join) {
                $join->on('k.kd_krd', '=', 'tr.kd_krd');
            })
            ->join('tm_customer as c', 'k.kd_cust', '=', 'c.kd_cust')
            ->leftJoinSub($reminder, 'r', function ($join) {
                $join->on('k.kd_krd', '=', 'r.kd_krd')
                    ->on('k.kd_cust', '=', 'r.kd_cust');
            })
            ->selectRaw('
        ROW_NUMBER() OVER (ORDER BY k.kd_krd) AS nomor,
        k.kd_krd,
        k.t_real,
        k.jt,
        k.kd_cust,
        (k.realisasi - tr.ang_pokok) AS sisa_pinjaman,
        c.nm_cust AS nama_customer,
        replace(c.hp, " ", "") AS telp,
        k.realisasi,
        tr.ang_pokok,
        r.tanggal_reminder
    ')
            ->whereColumn('tr.ang_pokok', '<', 'k.realisasi');

        if ($request->filled('kd_krd')) {
            $query->where(
                'k.kd_krd',
                'LIKE',
                '%' . $request->kd_krd . '%'
            );
        }

        if ($request->filled('kd_cust')) {
            $query->where(
                'k.kd_cust',
                'LIKE',
                '%' . $request->kd_cust . '%'
            );
        }

        if ($request->filled('nama')) {
            $query->where(
                'c.nm_cust',
                'LIKE',
                '%' . $request->nama . '%'
            );
        }

        if ($request->filled('jt')) {
            $query->whereDate('k.jt', $request->jt);
        }

        if ($request->filled('hari') && $request->filled('mode_jatuh_tempo')) {

            $hari = (int) $request->input('hari');
            $mode = $request->input('mode_jatuh_tempo');

            if (
                filter_var($request->input('hari'), FILTER_VALIDATE_INT) !== false &&
                $hari >= -365 &&
                $hari <= 365
            ) {
                $tanggal = now()->addDays($hari)->toDateString();
                $hariIni = now()->toDateString();

                if ($mode === 'range') {
                    if ($hari < 0) {
                        // Jatuh tempo yang sudah lewat
                        $query->whereBetween('k.jt', [
                            $tanggal,
                            $hariIni
                        ]);
                    } else {
                        // Jatuh tempo hari ini sampai beberapa hari ke depan
                        $query->whereBetween('k.jt', [
                            $hariIni,
                            $tanggal
                        ]);
                    }
                } elseif ($mode === 'tepat') {
                    $query->whereDate('k.jt', $tanggal);
                }
            }
        }

        $allowedSortColumns = [
            'kd_krd' => 'k.kd_krd',
            'kd_cust' => 'tr.kd_cust',
            'nama_customer' => 'c.nm_cust',
            't_real' => 'k.t_real',
            'jt' => 'k.jt',
            'realisasi' => 'k.realisasi',
            'ang_pokok' => 'tr.ang_pokok',
        ];

        $sortBy = $request->input('sort_by', 'kd_krd');

        if (!array_key_exists($sortBy, $allowedSortColumns)) {
            $sortBy = 'kd_krd';
        }

        $direction = strtolower(
            $request->input('sort_direction', 'asc')
        );

        $direction = $direction === 'desc' ? 'desc' : 'asc';

        $query->orderBy($allowedSortColumns[$sortBy], $direction);

        $perPage = min(
            max((int) $request->input('per_page', 10), 1),
            100
        );

        return response()->json(
            $query->paginate($perPage)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

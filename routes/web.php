<?php

use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     $bp         = new nasabah();
//     $data       = DB::table("tb_nasabah")->select("*")->get();
//     $curl       = curl_init();
//     $i          = 0;
//     $dataUserJT = [];

//     while ($i < count($data)) {
//         // $dataUserJT[$i]["nama"] = $data[$i]->nama;
//         $dataUserJT[$i]["target"] = $data[$i]->telp;
//         $dataUserJT[$i]["message"] = "Hallo pelanggan ".$data[$i]->nama;
//         $dataUserJT[$i]["delay"] = "0";

//         $i++;
//     }
// //    return json_encode($dataUserJT);
//     // $formatData = implode(",", $dataUserJT);
//     // echo $formatData;
//     $curl = curl_init();
//     curl_setopt_array($curl, array(
//         CURLOPT_URL => 'https://api.fonnte.com/send',
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_ENCODING => '',
//         CURLOPT_MAXREDIRS => 10,
//         CURLOPT_TIMEOUT => 0,
//         CURLOPT_FOLLOWLOCATION => true,
//         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//         CURLOPT_CUSTOMREQUEST => 'POST',
//         CURLOPT_POSTFIELDS => array(
//             'data'=>json_encode($dataUserJT)
//         ),
//         CURLOPT_HTTPHEADER => array(
//             'Authorization: iqZZBNihN1jEFzz4z9p5' //change TOKEN to your actual token
//         ),
//     ));

//     $response = curl_exec($curl);

//     curl_close($curl);
// });
Route::get('/', function () {
    // $bp = new nasabah();
    $data = DB::table("tr_kredit")
        ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
        ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
        ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
    SUM(tr_kredit.ang_pokok) as ang_pokok")
        ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();

    $waktu       = date('j-m-Y');
    $waktuFormat = explode("-", $waktu);

    // return $waktuFormat[0] - $waktuDBFormat[0];
    for ($k = 0; $k < count($data); $k++) {
        $phpdate       = strtotime($data[$k]->t_real);
        $waktudb       = date('j', $phpdate);
        $waktuDBFormat = explode("-", $waktudb);
        $msg ="";
        $waktuBerjalan = $waktuFormat[0] - $waktuDBFormat[0];

        // return $waktuBerjalan;
        if ($waktuBerjalan == -2) {
            $msg = "send";
        }
            $dataFormatPerangkat[] = [
                "notify" => $msg,
                "hari"=>$waktuBerjalan,
                "t_real"             => $data[$k]->t_real,
                "jt"             => $data[$k]->jt,
                // "nama_perangkat" => $perangkat[$k]["nama_perangkat"],
                // "waktu_berjalan" => $waktuBerjalan,
                // "tanggal_mulai"  => date('d F Y', strtotime($perangkat[$k]["tanggal_mulai"])),
                // "isStart"        => $perangkat[$k]["isStart"],
            ];


    }
    return $dataFormatPerangkat;
    // return $data;

//     $curl       = curl_init();
//     $i          = 0;
//     $dataUserJT = [];

//     while ($i < count($data)) {
//         // $dataUserJT[$i]["nama"] = $data[$i]->nama;
//         $dataUserJT[$i]["target"] = $data[$i]->telp;
//         $dataUserJT[$i]["message"] = "Hallo pelanggan ".$data[$i]->nama;
//         $dataUserJT[$i]["delay"] = "0";
//         $i++;
//     }
// //    return json_encode($dataUserJT);
//     // $formatData = implode(",", $dataUserJT);
//     // echo $formatData;
//     $curl = curl_init();
//     curl_setopt_array($curl, array(
//         CURLOPT_URL => 'https://api.fonnte.com/send',
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_ENCODING => '',
//         CURLOPT_MAXREDIRS => 10,
//         CURLOPT_TIMEOUT => 0,
//         CURLOPT_FOLLOWLOCATION => true,
//         CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//         CURLOPT_CUSTOMREQUEST => 'POST',
//         CURLOPT_POSTFIELDS => array(
//             'data'=>json_encode($dataUserJT)
//         ),
//         CURLOPT_HTTPHEADER => array(
//             'Authorization: iqZZBNihN1jEFzz4z9p5' //change TOKEN to your actual token
//         ),
//     ));

//     $response = curl_exec($curl);

//     curl_close($curl);
});
Route::get('/notify', [NotificationController::class, 'notify']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NasabahController;
use App\Http\Middleware\AuthLogin;
use App\Models\nasabah;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
Route::get('/test/wa',function(){
    $data = DB::table("tr_kredit")
    ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
    ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
    ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
SUM(tr_kredit.ang_pokok) as ang_pokok")
    ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
// $data = nasabah::all();
$waktu       = date('j-m-Y');
$waktuFormat = explode("-", $waktu);
// return $waktuFormat[0] - $waktuDBFormat[0];
$k =0;
$dataSend=[];
while($k < count($data)) {
    $phpdate       = strtotime($data[$k]->t_real);
    $waktudb       = date('j', $phpdate);
    $waktuDBFormat = explode("-", $waktudb);
    $msg           = "";
    $waktuBerjalan = $waktuDBFormat[0] - $waktuFormat[0];
    $telp          = str_replace(' ', '', $data[$k]->telp);
    if ($waktuBerjalan == 2) {
        $msg = "send";

        $dataSend[] = [

            "target"      => $telp,
            "message"   => "Hallo " . str_replace(' ', '', $data[$k]->nama_customer) . "! Tagihan anda akan jatuh tempo " . "2" . " hari lagi. Yuk, bayar sekarang ke koperasi Kumbasari ",
            "delay"     => "0",
        ];
    }
    $k++;
}

// return $dataSend;
// return $data;
//     $curl       = curl_init();
    // $i          = 0;
//     $dataUserJT = [];

    // while ($i < count($data)) {
    //     // $dataUserJT[$i]["nama"] = $data[$i]->nama;
    //     $dataUserJT[$i]["target"] = $data[$i]->telp;
    //     $dataUserJT[$i]["message"] = "Hallo pelanggan ".$data[$i]->nama;
    //     $dataUserJT[$i]["delay"] = "0";
    //     $i++;
    // }
// //    return json_encode($dataUserJT);
//     // $formatData = implode(",", $dataUserJT);
//     // echo $formatData;
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'data'=>json_encode($dataSend)
        ),
        CURLOPT_HTTPHEADER => array(
            'Authorization: VedPonTyuNZK1RJ72PqY' //change TOKEN to your actual token
        ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
});
Route::get('/login',[AuthController::class,'index'])->middleware('redirect');
Route::post('/login',[AuthController::class,'login'])->middleware('redirect');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');
Route::get('/api/data/realisasi',function(){
    $data = DB::table("tr_kredit")
    ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
    ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
    ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
SUM(tr_kredit.ang_pokok) as ang_pokok")
    ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
   return $data;
});
Route::get('/api/data', function () {
    $value = Cache::remember('users', 60, function () {
    $waktu       = date('j-z-m-Y');
    $waktuFormat = explode("-", $waktu);
    $no =0;
    // Algo for next month
    $dateDay = date('Y-m-d');
    $dateFormat = explode("-", $dateDay);
    $incMonth = $dateFormat[1] + 1;
        if($incMonth > 12){
        $incMonth = 1;
        }
        $dateFormat[1] = (string)$incMonth;
        $nextMonth = implode("-",$dateFormat);
        $dateNext = date('z-m-Y',strtotime($nextMonth));
        $waktuYear = explode("-", $dateNext);
        // end algo for next month
    $data = DB::table("tr_kredit")
        ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
        ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
        ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
SUM(tr_kredit.ang_pokok) as ang_pokok")
        ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
    for ($k = 0; $k < count($data); $k++) {
        $phpdate       = strtotime($data[$k]->t_real);
        $waktudb       = date('j-z', $phpdate);
        $waktuDBFormat = explode("-", $waktudb);
        $telp          = str_replace(' ', '', $data[$k]->telp);
        $realisasi = 'Rp ' . number_format($data[$k]->realisasi, 0, ",", ".");
        $ang_pokok = 'Rp ' . number_format($data[$k]->ang_pokok, 0, ",", ".");
        $waktuBerjalan = $waktuDBFormat[0] - $waktuFormat[0];
        $dayConvert = ($waktuYear[0]-$waktuFormat[1])-($waktuFormat[0]-$waktuDBFormat[0]);
        $kd_cust = str_replace(' ', '', $data[$k]->kd_cust);
        if($waktuBerjalan < 0){
            $dayConvert = $dayConvert . " Hari Lagi";
        }else{
            $dayConvert =   $waktuDBFormat[0] - $waktuFormat[0] . " Hari Lagi";

        }
            $msg = "send";
            $no+=1;
            $dataSend[] = [
                "#"        => $no ,
                "kd_cust"=>$kd_cust,
                "Nama Nasabah"=>$data[$k]->nama_customer,
                "Total Pinjaman"=>$realisasi,
                "realisasi"=>$data[$k]->realisasi,
                "Total Angsuran Pokok"=>$ang_pokok,
                "ang_pokok"=>$data[$k]->ang_pokok,
                "Hp"=>$telp,
                "t_real"    => $data[$k]->t_real,
                "Hari JT"   => $dayConvert ,
                "JT"        => $data[$k]->jt,
                "action"    => ""
                ];
    }
    $dataRes["data"] = $dataSend;
   return  $dataRes;
});
return $value;
});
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
    return view('dashboard');
})->middleware('auth');

Route::get('/notify', [NotificationController::class, 'notify']);
Route::get('/notify/{slug}', [NotificationController::class, 'NotifyByKode']);
Route::get('/notifybyday', [NotificationController::class, 'NotifyByDay']);
Route::get('/nasabah', [NasabahController::class, 'index']);
Route::apiResource('/api/nasabah',\App\Http\Controllers\Api\Nasabah::class);


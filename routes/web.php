<?php

use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Models\nasabah;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    $bp = new nasabah();
    $data = DB::table("tb_nasabah")->select("*")->get();
    $curl = curl_init();
    $i = 0;
    $dataUserJT = [];
    while ($i < count($data)) {
        // $dataUserJT[$i]["nama"] = $data[$i]->nama;
        $dataUserJT[] = $data[$i]->telp;
        // $dataUserJT[] = $data[$i]->telp;
        // array_push($dataUserJT, $data[$i]["telp"]);
        $i++;
    }
    $format = json_encode($dataUserJT);
    echo $dataUserJT;
    // var_dump($data);
    // $formatData = implode(",", $dataUserJT);

    // curl_setopt_array($curl, array(
    //     CURLOPT_URL => 'https://api.fonnte.com/send',
    //     CURLOPT_RETURNTRANSFER => true,
    //     CURLOPT_ENCODING => '',
    //     CURLOPT_MAXREDIRS => 10,
    //     CURLOPT_TIMEOUT => 0,
    //     CURLOPT_FOLLOWLOCATION => true,
    //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //     CURLOPT_CUSTOMREQUEST => 'POST',
    //     CURLOPT_POSTFIELDS => array(
    //         'target' => $formatData,
    //         'message' => 'Test Lagi',
    //         'delay' => '0',
    //         'countryCode' => '62', //optional
    //     ),
    //     CURLOPT_HTTPHEADER => array(
    //         'Authorization: iqZZBNihN1jEFzz4z9p5' //change TOKEN to your actual token
    //     ),
    // ));

    // $response = curl_exec($curl);

    // curl_close($curl);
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

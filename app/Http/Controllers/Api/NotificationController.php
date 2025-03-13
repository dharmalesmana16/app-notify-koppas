<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    protected $WA_API_GATEWAY = 'AT6aWGP45VjepK80d4sdsXGAC9hf6QDAm1qAT3Ao5WZ5ADWaHC';
    // protected $WA_PHONE_GATEWAY = '082145554374';
    protected $WA_ID_DEVICE = '1334';
    public function notify()
    {
        $data = DB::table("tr_kredit")
        ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
        ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
        ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
    SUM(tr_kredit.ang_pokok) as ang_pokok")
        ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
    // $data = nasabah::all();
    $waktu       = date('j-z-m-Y');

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
        $telp         = str_replace(' ', '', $data[$k]->telp);
        // $telp          = str_replace('/', '', $data[$k]->telp);
        // if($telp[0] )
        if ($waktuBerjalan == 2 && $telp != "") {
            $msg = "send";

            $dataSend[] = [

                "target"      => $telp,
                "message"   => "Hallo *" . str_replace(' ', '', $data[$k]->nama_customer) . "!* Tagihan anda akan jatuh tempo " . "2" . " hari lagi \nYuk, bayar sekarang ke koperasi Kumbasari.\n\n\n_Abaikan pesan ini jika anda sudah melakukan pembayaran_",
                "delay"     => "1",
            ];
        }
        $k++;
    }
}
    public function NotifyByDay(Request $request)
    {
        $day = $request->input("day");
        $data = DB::table("tr_kredit")
        ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
        ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
        ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
    SUM(tr_kredit.ang_pokok) as ang_pokok")
        ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
    $waktu       = date('j-m-Y');
    $waktuFormat = explode("-", $waktu);

    $k =0;
    $dataSend=[];
    while($k < count($data)) {
        $phpdate       = strtotime($data[$k]->t_real);
        $waktudb       = date('j', $phpdate);
        $waktuDBFormat = explode("-", $waktudb);
        $msg           = "";
        $waktuBerjalan = $waktuDBFormat[0] - $waktuFormat[0];
        $telp         = str_replace(' ', '', $data[$k]->telp);
        // $telp          = str_replace('/', '', $data[$k]->telp);
        // if($telp[0] )
        if ($waktuBerjalan == $day && $telp != "") {
            $msg = "send";

            $dataSend[] = [

                "target"      => $telp,
                "message"   => "Hallo *" . str_replace(' ', '', $data[$k]->nama_customer) . "!* Tagihan anda akan jatuh tempo " . $waktuBerjalan . " hari lagi \nYuk, bayar sekarang ke koperasi Kumbasari.\n\n\n_Abaikan pesan ini jika anda sudah melakukan pembayaran_",
                "delay"     => "1",
            ];
        }
        $k++;
    }
    return $dataSend;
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
        // $curl = curl_init();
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
        //         'data'=>json_encode($dataSend)
        //     ),
        //     CURLOPT_HTTPHEADER => array(
        //         // 'Authorization: iqZZBNihN1jEFzz4z9p5' //change TOKEN to your actual token
        //         'Authorization: VedPonTyuNZK1RJ72PqY' //change TOKEN to your actual token
        //     ),
        // ));

        // $response = curl_exec($curl);

        // curl_close($curl);

    }
    public function NotifyByKode($kd = false){
        $datas = DB::table("tr_kredit")
        ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
        ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
        ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
    SUM(tr_kredit.ang_pokok) as ang_pokok")->whereRaw("tr_kredit.kd_cust = '$kd'")
        ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
        $waktu       = date('j-z-m-Y');
        $waktuFormat = explode("-", $waktu);
        $phpdate       = strtotime($datas[0]->t_real);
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
        $waktudb       = date('j', $phpdate);
        $waktuDBFormat = explode("-", $waktudb);
        $msg           = "";
        $waktuBerjalan = $waktuDBFormat[0] - $waktuFormat[0];
        $dayConvert = ($waktuYear[0]-$waktuFormat[1])-($waktuFormat[0]-$waktuDBFormat[0]);
        if($waktuBerjalan == 0){
            $msg           .= "Hallo *" . rtrim($datas[0]->nama_customer," ") . "!* Tagihan anda telah " . "Jatuh Tempo" . " hari ini \nYuk, bayar sekarang ke koperasi Kumbasari.\n\n\n_Abaikan pesan ini jika anda sudah melakukan pembayaran_";
        }else if($waktuBerjalan < 0 ){
            $msg           .= "Hallo *" . rtrim($datas[0]->nama_customer," ") . "!* Tagihan anda akan jatuh tempo " . $dayConvert . " Hari Lagi\nYuk, bayar sekarang ke koperasi Kumbasari.\n\n\n_Abaikan pesan ini jika anda sudah melakukan pembayaran_";

        }else{
            $msg           .= "Hallo *" . rtrim($datas[0]->nama_customer," ") . "!* Tagihan anda akan jatuh tempo " . $waktuBerjalan . " Hari Lagi\nYuk, bayar sekarang ke koperasi Kumbasari.\n\n\n_Abaikan pesan ini jika anda sudah melakukan pembayaran_";

        }
        // return $msg;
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
                'target'=>str_replace(" ",'',$datas[0]->telp),
                "message"   => $msg,
                'delay' => '0'
            ),
            CURLOPT_HTTPHEADER => array(
                // 'Authorization: iqZZBNihN1jEFzz4z9p5' //change TOKEN to your actual token
                'Authorization: VedPonTyuNZK1RJ72PqY' //change TOKEN to your actual token
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);

    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Request as FacadesRequest;

class NotificationController extends Controller
{
    protected $WA_API_GATEWAY = 'AT6aWGP45VjepK80d4sdsXGAC9hf6QDAm1qAT3Ao5WZ5ADWaHC';
    protected $WA_URL_GATEWAY = 'https://app.wapanels.com/api/create-message';
    // protected $WA_PHONE_GATEWAY = '082145554374';
    protected $WA_ID_DEVICE = '1334';
    public function notify()
    {
        $data = array(
            'appkey' => '6a40a96b-22be-41df-8300-473478bc6768',
            'authkey' => 'AT6aWGP45VjepK80d4sdsXGAC9hf6QDAm1qAT3Ao5WZ5ADWaHC',
            'to' => '6282145554374',
            'message' => 'Example message',
            'sandbox' => 'false'
        );
        $response = Http::post("http://app.wapanels.com/api/create-message", $data);
        // $curl = curl_init();

        // curl_setopt_array($curl, array(
        //     CURLOPT_URL => 'https://app.wapanels.com/api/create-message',
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_ENCODING => '',
        //     CURLOPT_MAXREDIRS => 5,
        //     CURLOPT_TIMEOUT => 0,
        //     CURLOPT_FOLLOWLOCATION => true,
        //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        //     CURLOPT_CUSTOMREQUEST => 'POST',
        //     CURLOPT_POSTFIELDS => array(
        //         'appkey' => '6a40a96b-22be-41df-8300-473478bc6768',
        //         'authkey' => 'AT6aWGP45VjepK80d4sdsXGAC9hf6QDAm1qAT3Ao5WZ5ADWaHC',
        //         'to' => '6282145554374',
        //         'message' => 'Example message',
        //         'sandbox' => 'false'
        //     ),
        // ));

        // $response = curl_exec($curl);
        // curl_close($curl);
        echo $response;
    }
}

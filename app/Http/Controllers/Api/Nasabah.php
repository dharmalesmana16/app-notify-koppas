<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Nasabah extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $data;
     public function __construct(){
        $this->data = new \App\Models\nasabah();
    }
    public function index(Request $request)
    {
        try{


        $opt = $request->input("opt");
        if(!$opt){

            $req = $this->data::all();
            return response()->json($req);
        }else if($opt == "kredit"){
          $dataRes =   Cache::remember("nasabah",60,function(){


            $data = DB::table("tr_kredit")
                ->join('tm_kredit', 'tr_kredit.kd_krd', '=', 'tm_kredit.kd_krd')
                ->join('tm_customer', 'tr_kredit.kd_cust', '=', 'tm_customer.kd_cust')
                ->selectRaw("tm_kredit.kd_krd as kd_krd,tm_kredit.t_real as t_real,tm_kredit.jt as jt,tr_kredit.kd_cust as kd_cust,tm_customer.nm_cust as nama_customer,tm_customer.hp as telp,tm_kredit.realisasi as realisasi,
        SUM(tr_kredit.ang_pokok) as ang_pokok")
                ->groupByRaw('tm_kredit.kd_krd,tr_kredit.kd_cust,tm_customer.nm_cust,tm_customer.hp')->havingRaw('SUM(tr_kredit.ang_pokok) != tm_kredit.realisasi')->get();
                $no=0;
                for ($k = 0; $k < count($data); $k++) {
                    $telp          = str_replace(' ', '', $data[$k]->telp);
                    $cust          = str_replace(' ', '', $data[$k]->kd_cust);
                    $msg = "send";
                    $no+=1;
                    $dataSend[] = [
                        "#"        => $no ,
                        "kode"=>$cust,
                        "NamaNasabah"=>$data[$k]->nama_customer,
                        "Hp"=>$telp,
                        "action"    => ""
                        ];
            }
            $dataRes["data"] = $dataSend;
           return  $dataRes;
        });
        return $dataRes;
        }else{
            return response()->json([]);
        }
    }catch (\Exception $e){
        return response()->json(["msg"=>"err"]);
    }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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

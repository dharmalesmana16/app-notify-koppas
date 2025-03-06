<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class seedNasabah extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //         Shierra - 081237227044
        // Naura - 082340254972
        // Mother - 081238797009
        // Mas Rahman - 085223481760
        // Mas Rizki - 082140007787
        // Mas Eko - 081339766101
        // Om Komang - 081805602017
        // Ayu - 085395560491
        // Admin Nuansa - 087777922262
        // Dharma - 082145554374

        $data = [
            "081237227044",
            "082340254972",
            "081238797009",
            "085223481760",
            "082140007787",
            "081339766101",
            "081805602017",
            "085395560491",
            "087777922262",
            "082145554374"
        ];
        foreach ($data as $res) {
            DB::table("tb_nasabah")->insert([
                "nama" => Str::random(20),
                "telp" => $res,
                "alamat" => Str::random(20)
            ]);
        }
    }
}

<?php

namespace App\Services;

class ReminderMessageService
{
    public function make(array $data): string
    {
        return "Yth. Bapak/Ibu {$data['nama']},\n\n"
            . "Kami ingin mengingatkan mengenai "
            . "kewajiban angsuran pinjaman Bapak/Ibu.\n\n"
            . "Nomor Kredit: {$data['kd_krd']}\n"
            . "Tanggal Jatuh Tempo: {$data['jt']}\n\n"
            . "Mohon melakukan pembayaran sesuai "
            . "ketentuan yang berlaku.\n\n"
            . "Abaikan pesan ini jika sudah melakukan pembayaran.\n\n"
            . "Terima kasih.\n"
            . "Koperasi Konsumen Kumbasari Badung";
    }
}

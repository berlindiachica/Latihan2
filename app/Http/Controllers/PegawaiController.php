<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $birthDate = new \DateTime("2006-06-12");
        $today     = new \DateTime();
        $age       = $today->diff($birthDate)->y;

        $tglWisuda = new \DateTime("2028-07-25");
        $daysLeft  = $today->diff($tglWisuda)->days;

        $currentSemester = 5;

        $message = $currentSemester < 3
            ? "Masih Awal, Kejar TAK"
            : "Jangan main-main, kurang-kurangi main game!";

        $data['name']             = 'Berlindi Achica Tama';
        $data['my_age']           = $age;
        $data['hobbies']          = ['Menggambar', 'Melukis', 'Mendengarkan musik', 'Membaca', 'Makan kue'];
        $data['tgl_harus_wisuda'] = $tglWisuda->format('Y-m-d');
        $data['time_to_study_left'] = $daysLeft . " hari";
        $data['current_semester'] = $currentSemester;
        $data['message']          = $message;
        $data['future_goal']      = 'Menjadi Software Engineer sukses';

        return view('pegawai', $data);
    }

}
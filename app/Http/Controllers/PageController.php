<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }

    public function store(Request $request)
    {
        session([
            'username' => $request->username
        ]);

        return redirect()->route('dashboard');
    }
    public function dashboard()
    {
        $postingan = [
            [
                'category' => 'Sistem Informasi',
                'time' => '26 menit lalu',
                'content' => 'Ngerasa burn out banget sama tugas APS & OOD minggu ini.'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '7 menit lalu',
                'content' => 'IoT PPL bikin aku makin bingung.'
            ],
            [
                'category' => 'Informatika',
                'time' => '19 menit lalu',
                'content' => 'Pak gama gamasuk kelas hari ini 😭'
            ],
            [
                'category' => 'Informatika',
                'time' => '45 menit lalu',
                'content' => 'Algoritma Greedy-nya nggak jalan, malah sayanya yang rakus makan gara-gara stres.'
            ],
            [
                'category' => 'Sistem Informasi',
                'time' => '40 menit lalu',
                'content' => 'Wawancara user buat requirement analysis batal mendadak, padahal udah rapi siap berangkat.'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '38 menit lalu',
                'content' => 'Konfigurasi IP Address di lab gagal terus, ternyata kabel LAN-nya yang bermasalah.'
            ],
            [
                'category' => 'Informatika',
                'time' => '35 menit lalu',
                'content' => 'Nyoba implementasi rekursif malah stack overflow. Emang beneran butuh kopi ini mah.'
            ],
            [
                'category' => 'Sistem Informasi',
                'time' => '30 menit lalu',
                'content' => 'Capek-capek bikin prototype di Figma, eh dosennya bilang "warnanya kurang korporat".'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '25 menit lalu',
                'content' => 'Lagi asik oprek server, tiba-tiba koneksi internet kampus mati. Kelar sudah.'
            ],
            [
                'category' => 'Informatika',
                'time' => '20 menit lalu',
                'content' => 'Regex itu kayak bahasa alien, dipandangin sejam tetep nggak paham maksudnya apa.'
            ],
            [
                'category' => 'Sistem Informasi',
                'time' => '15 menit lalu',
                'content' => 'Data flow diagram (DFD) level 2 udah kayak jaring laba-laba, pusing liat panahnya.'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '12 menit lalu',
                'content' => 'Belajar Cloud Computing tapi kuota sendiri sekarat. Ironis sekali.'
            ],
            [
                'category' => 'Informatika',
                'time' => '10 menit lalu',
                'content' => 'Tadi di kelas asdosnya jelasinnya kecepetan, pas mau nanya malah ditinggal keluar.'
            ],
            [
                'category' => 'Sistem Informasi',
                'time' => '8 menit lalu',
                'content' => 'Lagi nyusun ERD, eh lupa entitas ini hubungannya Many-to-Many atau One-to-Many.'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '5 menit lalu',
                'content' => 'Udah instal OS di VM sampe 2 jam, pas mau dipake malah lemotnya minta ampun.'
            ],
            [
                'category' => 'Informatika',
                'time' => '3 menit lalu',
                'content' => 'Baru sadar kalau logic di fungsi utama kebalik semua. Hapus-tulis ulang lagi deh.'
            ],
            [
                'category' => 'Sistem Informasi',
                'time' => '1 menit lalu',
                'content' => 'Modul manajemen risiko tugasnya lebih berisiko bikin saya tipes daripada risikonya sendiri.'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => 'Baru saja',
                'content' => 'Dosen minta bikin laporan pake format IEEE, tapi marginnya nggak pas terus di Word.'
            ]
        ];
        return view('dashboard', compact('postingan'));
    }
    public function pengelolaan()
    {
        $postingan = [
            [
                'category' => 'Sistem Informasi',
                'time' => '5 menit lalu',
                'content' => 'Capek banget tugas numpuk 😭',
                'status' => 'pending'
            ],
            [
                'category' => 'Teknologi Informasi',
                'time' => '10 menit lalu',
                'content' => 'IoT bikin stress banget sumpah...',
                'status' => 'pending'
            ],
            [
                'category' => 'Informatika',
                'time' => '1 jam lalu',
                'content' => 'Hari ini produktif banget!',
                'status' => 'approved'
            ],
            [
                'category' => 'Ekonomi',
                'time' => '2 jam lalu',
                'content' => 'Spam tidak jelas',
                'status' => 'rejected'
            ],
        ];

        return view('pengelolaan', compact('postingan'));
    }
    public function profile()
    {
        return view('profile');
    }
}

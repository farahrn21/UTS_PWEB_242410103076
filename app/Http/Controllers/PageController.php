<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //nampilin halaman login
    public function showLogin()
    {
        return view('login');
    }

    //ngeproses form login
    public function handleLogin(Request $request)
    {
        //ngambil semua data dari form
        $username = $request->input('username');
        $nim = $request->input('nim');
        $prodi = $request->input('prodi');

        //redirect ke dashboard dengan membawa SEMUA data
        return redirect()->route('dashboard', [
            'username' => $username,
            'nim' => $nim,
            'prodi' => $prodi
        ]);
    }

    //nampilin halaman dashboard
    public function showDashboard(Request $request)
    {
        //ngambil semua data dari query parameter
        $username = $request->input('username');
        $nim = $request->input('nim');
        $prodi = $request->input('prodi');

        //ngirim semua data ke view
        return view('dashboard', [
            'username' => $username,
            'nim' => $nim,
            'prodi' => $prodi
        ]);
    }

    //nampilin halaman profile
    public function showProfile(Request $request)
    {
        //ngambil semua data dari query parameter
        $username = $request->input('username');
        $nim = $request->input('nim');
        $prodi = $request->input('prodi');

        //ngirim semua data ke view profile
        return view('profile', [
            'username' => $username,
            'nim' => $nim,
            'prodi' => $prodi
        ]);
    }

    //nampilin halaman pengelolaan
    public function showPengelolaan(Request $request)
    {
        //ngambil semua data dari query parameter
        $username = $request->input('username');
        $nim = $request->input('nim');
        $prodi = $request->input('prodi');

        //Data jadwal kuliah
        $jadwalKuliah = [
            ['kode' => 'KSU1302', 'matkul' => 'Arsitektur Komputer', 'ruang' => 'Ruang Kuliah A3.3', 'hari' => 'Senin', 'jam' => '08:50 - 10:30'],
            ['kode' => 'KSF1308	', 'matkul' => 'Grafika Komputer', 'ruang' => 'Ruang Kuliah C 2.3', 'hari' => 'Senin', 'jam' => '10:40 - 12:20'],
            ['kode' => 'KSF1304', 'matkul' => 'Kecerdasan Buatan', 'ruang' => '	Ruang Kuliah A3.2', 'hari' => 'Senin', 'jam' => '12:30 - 14:10'],
            ['kode' => 'KSF1401', 'matkul' => 'Analisa dan Desain Perangkat Lunak', 'ruang' => 'Ruang Kuliah A3.1', 'hari' => 'Senin', 'jam' => '16:10 - 17:50'],
            ['kode' => 'KSF1310', 'matkul' => 'Pemrograman Fungsional', 'ruang' => 'Ruang Kuliah CDAST 1', 'hari' => 'Selasa', 'jam' => '07:00 - 08:40'],
            ['kode' => 'KSF1414', 'matkul' => 'Teori Bahasa dan Otomata', 'ruang' => 'Ruang Kuliah CDAST 2', 'hari' => 'Selasa', 'jam' => '13:20 - 15:10'],
            ['kode' => 'KSF1308', 'matkul' => 'Praktikum Grafika Komputer', 'ruang' => 'Ruang Kuliah B1', 'hari' => 'Selasa', 'jam' => '15:10 - 17:50'],
            ['kode' => 'KSF1304', 'matkul' => 'Praktikum Kecerdasan Buatan', 'ruang' => 'Ruang Kuliah B1', 'hari' => 'Selasa', 'jam' => '18:00 - 20:40'],
            ['kode' => 'KSF1503', 'matkul' => 'Struktur Data', 'ruang' => 'Ruang Kuliah C 2.4', 'hari' => 'Rabu', 'jam' => '10:40 - 12:20'],
            ['kode' => 'KSF1412', 'matkul' => 'Statistika', 'ruang' => 'Ruang Kuliah C 2.3', 'hari' => 'Kamis', 'jam' => '10:40 - 12:20'],
            ['kode' => 'KSF1409', 'matkul' => 'Pemrograman Berbasis Website', 'ruang' => 'Ruang Kuliah A 3.2', 'hari' => 'Kamis', 'jam' => '12:30 - 14:10'],
            ['kode' => 'KSF1408', 'matkul' => 'Manajemen Keamanan Sistem Sistem Informasi', 'ruang' => 'Ruang Kuliah A 3.4', 'hari' => 'Kamis', 'jam' => '15:10 - 17:00'],
            ['kode' => 'KSF1409', 'matkul' => 'Praktikum Pemrograman Berbasis Website', 'ruang' => 'Ruang Kuliah B1', 'hari' => 'Jumat', 'jam' => '09:40 - 12:20'],
            ['kode' => 'KSF1401', 'matkul' => 'Praktikum Analisis Desain dan Perangkat Lunak', 'ruang' => 'Ruang Kuliah B1', 'hari' => 'Jumat', 'jam' => '12:30 - 15:10']
        ];

        //ngirim semua data ke view pengelolaan
        return view('pengelolaan', [
            'jadwal' => $jadwalKuliah,
            'username' => $username,
            'nim' => $nim,
            'prodi' => $prodi
        ]);
    }
}

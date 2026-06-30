<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Krs;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        if ($user->role === 'admin') {
            $data['total_mahasiswa'] = Mahasiswa::count();
            $data['total_dosen']     = Dosen::count();
            $data['total_matkul']    = MataKuliah::count();

        } elseif ($user->role === 'dosen') {
            $data['total_krs'] = Krs::count();

        } elseif ($user->role === 'mahasiswa') {
            // Cari data mahasiswa berdasarkan user_id
            $mahasiswa         = Mahasiswa::where('user_id', $user->id)->first();
            $data['mahasiswa'] = $mahasiswa;
            $data['krs']       = $mahasiswa
                ? Krs::where('mahasiswa_id', $mahasiswa->id)
                    ->with('jadwalKuliah.mataKuliah')
                    ->get()
                : collect();
        }

        return view('dashboard', compact('data'));
    }
}
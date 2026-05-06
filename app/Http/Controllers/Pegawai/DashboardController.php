<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Mencari data Employee berdasarkan id_pegawai dari tabel users
        $pegawai = Employee::where('id_pegawai', $user->id_pegawai)->first();

        return view('pegawai.dashboard', compact('pegawai', 'user'));
    }
}

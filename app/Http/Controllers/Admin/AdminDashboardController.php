<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Data Grafik Gender
        $genderData = [
            'Laki-laki' => Employee::where('jenis_kelamin', 'Laki-laki')->count(),
            'Perempuan' => Employee::where('jenis_kelamin', 'Perempuan')->count(),
        ];

        // 2. Data Grafik Pendidikan
        $eduData = Employee::select('pendidikan', DB::raw('count(*) as total'))
                    ->groupBy('pendidikan')
                    ->pluck('total', 'pendidikan');

        // 3. Data Grafik Usia
        $ages = Employee::all()->map(function($p) {
            return Carbon::parse($p->tanggal_lahir)->age;
        });
        
        $ageGroups = [
            '18-25' => $ages->whereBetween(null, [18, 25])->count(),
            '26-35' => $ages->whereBetween(null, [26, 35])->count(),
            '36-45' => $ages->whereBetween(null, [36, 45])->count(),
            '46+'   => $ages->where(null, '>', 45)->count(),
        ];

        return view('admin.dashboard', compact('genderData', 'eduData', 'ageGroups'));
    }
}
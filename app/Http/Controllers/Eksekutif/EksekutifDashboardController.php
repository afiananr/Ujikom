<?php

namespace App\Http\Controllers\Eksekutif;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EksekutifDashboardController extends Controller
{
    public function index()
    {
        $totalPegawai = Employee::count();
        
        // Perbandingan Gender
        $genderData = [
            'Laki-laki' => Employee::where('jenis_kelamin', 'Laki-laki')->count(),
            'Perempuan' => Employee::where('jenis_kelamin', 'Perempuan')->count(),
        ];
        
        // Mayoritas Pendidikan
        $eduData = Employee::selectRaw('pendidikan, count(*) as total')
            ->groupBy('pendidikan')
            ->orderByDesc('total')
            ->pluck('total', 'pendidikan');
            
        $mayoritasPendidikan = $eduData->keys()->first() ?? '-';
        
        // Regenerasi Usia (Kelompok Usia)
        $employees = Employee::all();
        $ageGroups = ['18-25' => 0, '26-35' => 0, '36-45' => 0, '46+' => 0];
        
        $totalUsia = 0;
        
        foreach ($employees as $emp) {
            if ($emp->tanggal_lahir) {
                $age = Carbon::parse($emp->tanggal_lahir)->age;
                $totalUsia += $age;
                
                if ($age >= 18 && $age <= 25) $ageGroups['18-25']++;
                elseif ($age >= 26 && $age <= 35) $ageGroups['26-35']++;
                elseif ($age >= 36 && $age <= 45) $ageGroups['36-45']++;
                elseif ($age > 45) $ageGroups['46+']++;
            }
        }
        
        $rataUsia = $totalPegawai > 0 ? round($totalUsia / $totalPegawai) : 0;
        
        // --- SISTEM PENGAMBILAN KEPUTUSAN (Rule-Based Expert System) ---
        // Insight Usia
        $wawasanUsia = "Data pegawai belum mencukupi untuk analisis usia.";
        if ($totalPegawai > 0) {
            $maxAgeGroup = array_keys($ageGroups, max($ageGroups))[0];
            if ($maxAgeGroup == '46+') {
                $wawasanUsia = "Peringatan: Mayoritas pegawai berada pada usia pra-pensiun (46+). Sangat disarankan untuk segera memulai program rekrutmen talenta muda dan mentoring transfer pengetahuan (knowledge transfer).";
            } elseif ($maxAgeGroup == '18-25') {
                $wawasanUsia = "Perusahaan saat ini didominasi oleh talenta muda (Gen-Z). Fokuskan strategi HR pada program pengembangan jenjang karir yang cepat dan retensi agar tingkat keluar-masuk (turnover) tidak tinggi.";
            } elseif ($maxAgeGroup == '26-35') {
                $wawasanUsia = "Kondisi sangat ideal. Mayoritas pegawai berada di usia emas produktif (26-35). Ini adalah saat yang tepat untuk mengeksekusi ekspansi bisnis atau proyek inovasi berskala besar.";
            } else {
                $wawasanUsia = "Demografi usia cukup matang dan stabil. Pegawai memiliki keseimbangan antara energi produktif dan pengalaman manajerial.";
            }
        }

        // Insight Pendidikan
        $wawasanPendidikan = "Data pegawai belum mencukupi untuk analisis pendidikan.";
        if ($totalPegawai > 0) {
            if ($mayoritasPendidikan == 'SMA') {
                $wawasanPendidikan = "Mayoritas pendidikan adalah SMA/Sederajat. Pertimbangkan untuk mengadakan pelatihan sertifikasi vokasi atau program beasiswa pendidikan lanjutan guna meningkatkan daya saing perusahaan.";
            } elseif ($mayoritasPendidikan == 'D3') {
                $wawasanPendidikan = "Kualifikasi didominasi Diploma (D3). Karyawan memiliki kemampuan teknis terapan yang baik. Berikan pelatihan kepemimpinan jika ingin mempromosikan mereka ke level manajerial.";
            } elseif ($mayoritasPendidikan == 'S1') {
                $wawasanPendidikan = "Fondasi pendidikan yang sangat solid (S1). Karyawan siap diberikan otonomi lebih dalam memecahkan masalah analitik dan konseptual.";
            } elseif ($mayoritasPendidikan == 'S2' || $mayoritasPendidikan == 'S3') {
                $wawasanPendidikan = "Perusahaan dipenuhi oleh pakar (S2/S3). Perusahaan siap menjadi pusat riset, inovasi, atau konsultan ahli di industri ini.";
            }
        }

        return view('eksekutif.dashboard', compact(
            'totalPegawai', 'genderData', 'eduData', 'ageGroups', 'mayoritasPendidikan', 'rataUsia',
            'wawasanUsia', 'wawasanPendidikan'
        ));
    }
}

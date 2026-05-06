@extends('layouts.eksekutif')

@section('title', 'Dasbor Keputusan Eksekutif')
@section('header_title', 'Ringkasan Eksekutif')
@section('header_subtitle', 'Wawasan strategis untuk pengambilan keputusan')

@section('content')
<!-- Hero / Welcome Panel -->
<div class="bg-gradient-to-br from-emerald-700 to-teal-900 rounded-2xl p-8 mb-8 shadow-xl text-white flex justify-between items-center relative overflow-hidden">
    <div class="relative z-10 max-w-2xl">
        <h2 class="text-3xl font-bold mb-3">Tinjauan SDM Strategis</h2>
        <p class="text-emerald-100 text-lg leading-relaxed">
            Dasbor ini menyajikan potret komposisi pegawai saat ini. 
            Gunakan data analitik di bawah ini untuk merumuskan kebijakan perekrutan, program pelatihan, dan rencana suksesi kepemimpinan.
        </p>
    </div>
    <!-- Decorative Accents -->
    <div class="absolute top-0 right-0 w-64 h-64 rounded-full bg-white opacity-5 blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-32 w-48 h-48 rounded-full bg-emerald-400 opacity-20 blur-xl"></div>
</div>

<!-- KPI Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card 1: Total -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Total Populasi</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $totalPegawai }} <span class="text-sm font-medium text-slate-400">Pegawai</span></h3>
        </div>
    </div>

    <!-- Card 2: Rata-rata Usia -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Rata-rata Usia</p>
            <h3 class="text-3xl font-bold text-slate-800">{{ $rataUsia }} <span class="text-sm font-medium text-slate-400">Tahun</span></h3>
        </div>
    </div>

    <!-- Card 3: Dominasi Pendidikan -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-medium text-slate-500 mb-1">Pendidikan Mayoritas</p>
            <h3 class="text-2xl font-bold text-slate-800">{{ $mayoritasPendidikan }}</h3>
        </div>
    </div>

    <!-- Card 4: Keseimbangan Gender -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex flex-col justify-center hover:shadow-md transition-shadow relative overflow-hidden">
        <p class="text-sm font-medium text-slate-500 mb-2">Rasio Gender L/P</p>
        <div class="flex items-center gap-2">
            <span class="text-2xl font-bold text-blue-600">{{ $genderData['Laki-laki'] ?? 0 }}</span>
            <span class="text-xl text-slate-300">/</span>
            <span class="text-2xl font-bold text-pink-500">{{ $genderData['Perempuan'] ?? 0 }}</span>
        </div>
        
        <!-- Progress bar visual -->
        @php
            $total = ($genderData['Laki-laki'] ?? 0) + ($genderData['Perempuan'] ?? 0);
            $pctL = $total > 0 ? (($genderData['Laki-laki'] ?? 0) / $total) * 100 : 50;
            $pctP = 100 - $pctL;
        @endphp
        <div class="w-full h-1.5 flex mt-3 rounded-full overflow-hidden">
            <div style="width: {{ $pctL }}%" class="bg-blue-500"></div>
            <div style="width: {{ $pctP }}%" class="bg-pink-400"></div>
        </div>
    </div>
</div>

<!-- Analytical Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    
    <!-- Age Demographic -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800">Demografi Usia & Regenerasi</h3>
            <p class="text-sm text-slate-500 mt-1">Mengukur kesiapan regenerasi berdasarkan penyebaran kelompok usia tenaga kerja saat ini.</p>
        </div>
        <div class="h-72 relative">
            <canvas id="ageChart"></canvas>
        </div>
        <div class="mt-4 p-4 bg-amber-50 rounded-xl text-sm text-amber-800 border border-amber-100">
            <span class="font-bold flex items-center gap-2 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Wawasan Eksekutif
            </span>
            {{ $wawasanUsia }}
        </div>
    </div>

    <!-- Education Qualifications -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800">Kualifikasi Pendidikan</h3>
            <p class="text-sm text-slate-500 mt-1">Distribusi latar belakang pendidikan pegawai untuk merancang program pelatihan lanjutan.</p>
        </div>
        <div class="h-72 relative">
            <canvas id="eduChart"></canvas>
        </div>
        <div class="mt-4 p-4 bg-emerald-50 rounded-xl text-sm text-emerald-800 border border-emerald-100">
            <span class="font-bold flex items-center gap-2 mb-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Wawasan Eksekutif
            </span>
            {{ $wawasanPendidikan }}
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    // Data Preparation
    const ageData = [{{ $ageGroups['18-25'] ?? 0 }}, {{ $ageGroups['26-35'] ?? 0 }}, {{ $ageGroups['36-45'] ?? 0 }}, {{ $ageGroups['46+'] ?? 0 }}];
    const eLabels = {!! json_encode(isset($eduData) ? $eduData->keys() : []) !!};
    const eValues = {!! json_encode(isset($eduData) ? $eduData->values() : []) !!};

    Chart.defaults.font.family = 'Inter';
    Chart.defaults.color = '#64748b';
    Chart.defaults.scale.grid.color = '#f8fafc'; // Sangat soft

    // Age Chart (Line with fill/Area)
    new Chart(document.getElementById('ageChart'), {
        type: 'line',
        data: {
            labels: ['18-25 Tahun', '26-35 Tahun', '36-45 Tahun', '46+ Tahun'],
            datasets: [{
                label: 'Jumlah Karyawan',
                data: ageData,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#f59e0b',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                fill: true,
                tension: 0.4 // Smooth curve
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e293b',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 14 }
                }
            },
            scales: {
                y: { beginAtZero: true, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    // Education Chart (Horizontal Bar for premium look)
    new Chart(document.getElementById('eduChart'), {
        type: 'bar',
        data: {
            labels: eLabels,
            datasets: [{
                label: 'Jumlah',
                data: eValues,
                backgroundColor: '#10b981',
                borderRadius: 4,
                barThickness: 24
            }]
        },
        options: {
            indexAxis: 'y', // Horizontal
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true, border: { display: false } },
                y: { grid: { display: false }, border: { display: false } }
            }
        }
    });
</script>
@endsection

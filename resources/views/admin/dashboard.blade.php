@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard Analitik')
@section('header_subtitle', 'Ringkasan data pegawai saat ini')

@section('content')
<!-- Stats / Welcome -->
<div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 mb-8 shadow-lg text-white flex justify-between items-center relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-3xl font-bold mb-2">Selamat Datang, Admin!</h2>
        <p class="text-indigo-100">Pantau statistik pegawai secara real-time melalui dashboard ini.</p>
    </div>
    <div class="relative z-10 hidden md:block">
        <a href="{{ Route::has('pegawai.index') ? route('pegawai.index') : '#' }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white/30 text-white px-6 py-3 rounded-xl font-medium transition-all shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Kelola Data
        </a>
    </div>
    <!-- Decorative Circles -->
    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white opacity-10 blur-2xl"></div>
    <div class="absolute bottom-0 right-32 -mb-16 w-48 h-48 rounded-full bg-indigo-900 opacity-20 blur-xl"></div>
</div>

<!-- Charts Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Gender Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-bold text-slate-700">Perbandingan Gender</h3>
            <div class="p-2 bg-pink-50 text-pink-500 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
        </div>
        <div class="relative flex-1 flex justify-center items-center h-64">
            <canvas id="genderChart"></canvas>
        </div>
    </div>

    <!-- Education Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-bold text-slate-700">Tingkat Pendidikan</h3>
            <div class="p-2 bg-emerald-50 text-emerald-500 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
            </div>
        </div>
        <div class="relative flex-1 flex justify-center items-center h-64">
            <canvas id="eduChart"></canvas>
        </div>
    </div>

    <!-- Age Chart -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col transition-all hover:shadow-md">
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-bold text-slate-700">Distribusi Usia</h3>
            <div class="p-2 bg-amber-50 text-amber-500 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <div class="relative flex-1 flex justify-center items-center h-64">
            <canvas id="ageChart"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Data dari Laravel Controller
    const gLabels = {!! json_encode(array_keys($genderData ?? [])) !!};
    const gValues = {!! json_encode(array_values($genderData ?? [])) !!};
    
    const eLabels = {!! json_encode(isset($eduData) ? $eduData->keys() : []) !!};
    const eValues = {!! json_encode(isset($eduData) ? $eduData->values() : []) !!};

    // Konfigurasi Umum Chart
    Chart.defaults.font.family = 'Inter';
    Chart.defaults.color = '#64748b';
    Chart.defaults.scale.grid.color = '#f1f5f9';

    // Grafik Gender (Bar sesuai spesifikasi baru)
    new Chart(document.getElementById('genderChart'), {
        type: 'bar',
        data: { 
            labels: gLabels, 
            datasets: [{ 
                label: 'Jumlah Pegawai', 
                data: gValues, 
                backgroundColor: ['#6366f1', '#ec4899'],
                borderRadius: 6,
                barThickness: 30
            }] 
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    // Grafik Pendidikan (Bar)
    new Chart(document.getElementById('eduChart'), {
        type: 'bar',
        data: { 
            labels: eLabels, 
            datasets: [{ 
                label: 'Jumlah Pegawai', 
                data: eValues, 
                backgroundColor: '#10b981',
                borderRadius: 6,
                barThickness: 30
            }] 
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    // Grafik Usia (Bar)
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: { 
            labels: ['18-25', '26-35', '36-45', '46+'], 
            datasets: [{ 
                label: 'Total', 
                data: [{{ $ageGroups['18-25'] ?? 0 }}, {{ $ageGroups['26-35'] ?? 0 }}, {{ $ageGroups['36-45'] ?? 0 }}, {{ $ageGroups['46+'] ?? 0 }}], 
                backgroundColor: '#f59e0b',
                borderRadius: 6,
                barThickness: 30
            }] 
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });
</script>
@endsection
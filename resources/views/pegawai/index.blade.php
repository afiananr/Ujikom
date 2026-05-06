<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Manajemen Pegawai</h1>
            <a href="{{ route('pegawai.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow">Tambah Pegawai</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-4 rounded shadow"><canvas id="genderChart"></canvas></div>
            <div class="bg-white p-4 rounded shadow"><canvas id="eduChart"></canvas></div>
            <div class="bg-white p-4 rounded shadow"><canvas id="ageChart"></canvas></div>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Gender</th>
                        <th class="p-4">Pendidikan</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawai as $p)
                    <tr class="border-b">
                        <td class="p-4">{{ $p->nama }}</td>
                        <td class="p-4">{{ $p->jenis_kelamin }}</td>
                        <td class="p-4">{{ $p->pendidikan }}</td>
                        <td class="p-4 flex gap-2">
                            <a href="{{ route('pegawai.edit', $p->id) }}" class="text-yellow-600">Edit</a>
                            <form action="{{ route('pegawai.destroy', $p->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Script Grafik Gender
        new Chart(document.getElementById('genderChart'), {
            type: 'bar',
            data: { labels: {!! json_encode($genderLabels) !!}, datasets: [{ label: 'Gender', data: {!! json_encode($genderData) !!}, backgroundColor: ['#3b82f6', '#ec4899'] }] }
        });
        // Script Grafik Pendidikan
        new Chart(document.getElementById('eduChart'), {
            type: 'bar',
            data: { labels: {!! json_encode($eduLabels) !!}, datasets: [{ label: 'Pendidikan', data: {!! json_encode($eduData) !!}, backgroundColor: '#10b981' }] }
        });
        // Script Grafik Usia
        new Chart(document.getElementById('ageChart'), {
            type: 'bar',
            data: { labels: ['18-25', '26-35', '36-45', '46+'], datasets: [{ label: 'Kelompok Usia', data: [{{ $ageGroups['18-25'] }}, {{ $ageGroups['26-35'] }}, {{ $ageGroups['36-45'] }}, {{ $ageGroups['46+'] }}], backgroundColor: '#f59e0b' }] }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin - Manajemen Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-gray-800 p-8 rounded-2xl shadow-2xl border border-purple-500/30">
        <h1 class="text-3xl font-bold text-center mb-8 text-purple-400">Portal Admin</h1>
        
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-300">ID Admin</label>
                <input type="text" name="id_pegawai" value="ADM001" class="w-full bg-gray-700 border-none rounded-lg p-3 focus:ring-2 focus:ring-purple-500 outline-none" placeholder="Masukkan ID Admin" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-gray-300">Password</label>
                <input type="password" name="password" class="w-full bg-gray-700 border-none rounded-lg p-3 focus:ring-2 focus:ring-purple-500 outline-none" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 py-3 rounded-lg font-bold transition-all duration-200 transform active:scale-95">
                LOGIN ADMIN
            </button>
        </form>

        <div class="mt-10 pt-6 border-t border-gray-700">
            <p class="text-center text-sm text-gray-400 mb-4">Kembali ke Akses Lain:</p>
            <div class="grid grid-cols-2 gap-4">
                <a href="/" class="bg-blue-600 hover:bg-blue-700 text-center py-2 rounded-lg text-sm font-semibold transition">
                    Login Pegawai
                </a>
                <a href="{{ route('eksekutif.login') }}" class="bg-emerald-600 hover:bg-emerald-700 text-center py-2 rounded-lg text-sm font-semibold transition">
                    Login Eksekutif
                </a>
            </div>
        </div>
    </div>
</body>
</html>
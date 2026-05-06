<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Eksekutif - Manajemen Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-slate-800 p-8 rounded-2xl shadow-2xl border border-emerald-500/30">
        <h1 class="text-3xl font-bold text-center mb-8 text-emerald-400">Portal Eksekutif</h1>
        
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-300">ID Eksekutif</label>
                <input type="text" name="id_pegawai" value="EKS001" class="w-full bg-slate-700 border-none rounded-lg p-3 focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="Masukkan ID Eksekutif" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1 text-slate-300">Password</label>
                <input type="password" name="password" class="w-full bg-slate-700 border-none rounded-lg p-3 focus:ring-2 focus:ring-emerald-500 outline-none" placeholder="••••••••" required>
            </div>
            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 py-3 rounded-lg font-bold transition-all duration-200 transform active:scale-95">
                LOGIN EKSEKUTIF
            </button>
        </form>

        <div class="mt-10 pt-6 border-t border-slate-700">
            <p class="text-center text-sm text-slate-400 mb-4">Kembali ke Akses Lain:</p>
            <div class="grid grid-cols-2 gap-4">
                <a href="/" class="bg-blue-600 hover:bg-blue-700 text-center py-2 rounded-lg text-sm font-semibold transition">
                    Login Pegawai
                </a>
                <a href="/admin/login" class="bg-purple-600 hover:bg-purple-700 text-center py-2 rounded-lg text-sm font-semibold transition">
                    Login Admin
                </a>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Pegawai</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen relative overflow-x-hidden selection:bg-indigo-500 selection:text-white">
    
    <!-- Abstract Background Decor -->
    <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-br from-blue-600 via-indigo-700 to-purple-800 rounded-b-[4rem] shadow-2xl -z-10 overflow-hidden">
        <div class="absolute top-[-10%] right-[-5%] w-[40rem] h-[40rem] bg-white opacity-5 rounded-full blur-3xl mix-blend-overlay"></div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[30rem] h-[30rem] bg-indigo-400 opacity-20 rounded-full blur-3xl mix-blend-overlay"></div>
    </div>

    <!-- Modern Navbar -->
    <nav class="max-w-6xl mx-auto px-6 py-6 flex justify-between items-center text-white z-10 relative">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center font-bold text-xl shadow-inner border border-white/30">
                P
            </div>
            <span class="font-bold text-2xl tracking-wide text-transparent bg-clip-text bg-gradient-to-r from-white to-indigo-200">Portal Pegawai</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="group flex items-center gap-2 bg-white/10 hover:bg-white/20 backdrop-blur-md px-5 py-2.5 rounded-full font-medium transition-all duration-300 border border-white/20 hover:shadow-lg">
                <span>Keluar</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </button>
        </form>
    </nav>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-6 pb-20 pt-8 z-10 relative">
        
        <div class="mb-10 text-white">
            <h1 class="text-4xl font-bold mb-2 tracking-tight">Selamat Datang kembali, {{ explode(' ', trim($user->name))[0] }}!</h1>
            <p class="text-indigo-100 text-lg font-light">Tinjau informasi kepegawaian dan identitas digital Anda di bawah ini.</p>
        </div>

        @if($pegawai)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Side: Main Profile Card (ID Card Style) -->
            <div class="lg:col-span-4">
                <div class="glass-card rounded-3xl p-8 shadow-xl relative overflow-hidden group hover:shadow-2xl transition-all duration-500">
                    <!-- Accent Line -->
                    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-500 to-indigo-600"></div>
                    
                    <div class="flex flex-col items-center text-center mt-4">
                        <!-- Modern Avatar -->
                        <div class="relative mb-6">
                            <div class="w-32 h-32 bg-gradient-to-tr from-indigo-100 to-blue-50 rounded-full flex items-center justify-center shadow-inner border-4 border-white z-10 relative group-hover:scale-105 transition-transform duration-500">
                                <span class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-br from-blue-600 to-indigo-600">
                                    {{ strtoupper(substr($pegawai->nama, 0, 1)) }}
                                </span>
                            </div>
                            <div class="absolute inset-0 bg-indigo-400 opacity-20 blur-xl rounded-full scale-110 -z-10 group-hover:scale-125 transition-transform duration-500"></div>
                        </div>

                        <h2 class="text-2xl font-bold text-slate-800 mb-1">{{ $pegawai->nama }}</h2>
                        <p class="text-indigo-600 font-medium mb-6">Divisi Manajemen</p>

                        <!-- ID Badge -->
                        <div class="bg-slate-100 w-full py-3 px-4 rounded-2xl flex items-center justify-between border border-slate-200">
                            <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">ID Pegawai</span>
                            <span class="text-lg font-bold text-slate-800 font-mono tracking-widest">{{ $pegawai->id_pegawai }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Action Card -->
                <div class="glass-card rounded-3xl p-6 mt-6 shadow-lg border-l-4 border-indigo-500">
                    <h3 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Pusat Bantuan
                    </h3>
                    <p class="text-sm text-slate-500 leading-relaxed mb-4">Jika terdapat kesalahan pada data profil Anda, silakan hubungi Administrator HR untuk melakukan pembaruan data.</p>
                    <a href="mailto:admin@mail.com" class="inline-block bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors duration-300">
                        Hubungi Admin
                    </a>
                </div>
            </div>

            <!-- Right Side: Detailed Information Grid -->
            <div class="lg:col-span-8">
                <div class="glass-card rounded-3xl p-8 shadow-xl h-full">
                    <h3 class="text-xl font-bold text-slate-800 border-b border-slate-100 pb-4 mb-6">Informasi Personal</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Info Box -->
                        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-indigo-200 hover:shadow-md transition-all duration-300">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center shrink-0 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Jenis Kelamin</p>
                                    <p class="text-lg font-bold text-slate-700">{{ $pegawai->jenis_kelamin }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-emerald-200 hover:shadow-md transition-all duration-300">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center shrink-0 group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Pendidikan Terakhir</p>
                                    <p class="text-lg font-bold text-slate-700">{{ $pegawai->pendidikan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-amber-200 hover:shadow-md transition-all duration-300">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Tanggal Lahir</p>
                                    <p class="text-lg font-bold text-slate-700">{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->translatedFormat('d F Y') }}</p>
                                    <p class="text-sm font-medium text-amber-600 bg-amber-50 inline-block px-2 py-0.5 rounded-md mt-1">{{ \Carbon\Carbon::parse($pegawai->tanggal_lahir)->age }} Tahun</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="group p-5 rounded-2xl bg-white border border-slate-100 hover:border-purple-200 hover:shadow-md transition-all duration-300">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-500 flex items-center justify-center shrink-0 group-hover:bg-purple-500 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Email Kredensial</p>
                                    <p class="text-lg font-bold text-slate-700 break-all">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box (Join Date) -->
                        <div class="md:col-span-2 group p-5 rounded-2xl bg-gradient-to-r from-slate-800 to-slate-900 border border-slate-800 hover:shadow-lg transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-white/10 text-slate-200 flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-1">Status Keanggotaan</p>
                                        <p class="text-lg font-bold text-white">Pegawai Aktif Terdaftar</p>
                                    </div>
                                </div>
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm text-slate-400 mb-1">Bergabung Sejak</p>
                                    <p class="text-white font-medium">{{ \Carbon\Carbon::parse($pegawai->created_at)->translatedFormat('F Y') }}</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
        </div>
        @else
        <div class="bg-rose-50 border border-rose-200 text-rose-600 p-8 rounded-2xl flex items-start gap-4 shadow-sm">
            <svg class="w-10 h-10 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="font-bold text-2xl mb-2">Data Profil Tidak Ditemukan</h3>
                <p class="text-lg opacity-90">Data identitas untuk ID Pegawai <strong class="bg-rose-200/50 px-2 py-1 rounded">{{ $user->id_pegawai }}</strong> belum dilengkapi oleh Administrator HR.</p>
                <p class="mt-4 text-sm opacity-80">Silakan hubungi bagian HRD untuk melengkapi data profil Anda.</p>
            </div>
        </div>
        @endif

    </main>
</body>
</html>

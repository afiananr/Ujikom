@extends('layouts.admin')

@section('title', 'Tambah Pegawai Baru')
@section('header_title', 'Tambah Pegawai')
@section('header_subtitle', 'Masukkan data identitas pegawai baru')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('pegawai.index') }}" class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-indigo-600 shadow-sm transition-all">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Form Tambah Pegawai</h2>
        <p class="text-sm text-slate-500 mt-1">Lengkapi kolom di bawah ini untuk mendaftarkan pegawai.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden max-w-3xl">
    <form action="{{ route('pegawai.store') }}" method="POST" class="p-8 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">ID Pegawai</label>
                <input type="text" name="id_pegawai" value="{{ old('id_pegawai') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all @error('id_pegawai') border-rose-500 focus:ring-rose-500 @enderror" placeholder="Contoh: P001" required>
                @error('id_pegawai') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all @error('nama') border-rose-500 focus:ring-rose-500 @enderror" placeholder="Masukkan nama lengkap pegawai" required>
                @error('nama') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all @error('jenis_kelamin') border-rose-500 focus:ring-rose-500 @enderror" required>
                    <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Pendidikan Terakhir</label>
                <select name="pendidikan" class="w-full bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all @error('pendidikan') border-rose-500 focus:ring-rose-500 @enderror" required>
                    <option value="" disabled {{ old('pendidikan') ? '' : 'selected' }}>Pilih Pendidikan</option>
                    <option value="SMA" {{ old('pendidikan') == 'SMA' ? 'selected' : '' }}>SMA / Sederajat</option>
                    <option value="D3" {{ old('pendidikan') == 'D3' ? 'selected' : '' }}>D3 - Diploma III</option>
                    <option value="S1" {{ old('pendidikan') == 'S1' ? 'selected' : '' }}>S1 - Sarjana</option>
                    <option value="S2" {{ old('pendidikan') == 'S2' ? 'selected' : '' }}>S2 - Magister</option>
                    <option value="S3" {{ old('pendidikan') == 'S3' ? 'selected' : '' }}>S3 - Doktoral</option>
                </select>
                @error('pendidikan') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full md:w-1/2 bg-slate-50 border border-slate-200 text-slate-800 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all @error('tanggal_lahir') border-rose-500 focus:ring-rose-500 @enderror" required>
            @error('tanggal_lahir') <p class="text-rose-500 text-xs mt-2">{{ $message }}</p> @enderror
        </div>

        <div class="pt-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="reset" class="px-6 py-3 text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium transition-all">Reset</button>
            <button type="submit" class="px-6 py-3 text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-200 rounded-xl font-medium transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // Jika yang login adalah PEGAWAI
    if ($user->role == 'pegawai') {
        // Cari data pegawai yang namanya sama dengan nama user login
        $pegawai = Employee::where('nama', $user->name)->get();
        return view('pegawai.personal', compact('pegawai'));
    }

    // Jika yang login ADMIN atau EKSEKUTIF (Tampilkan Dashboard Full)
    $pegawai = Employee::all();
    
    // (Gunakan logika grafik yang sudah kita buat sebelumnya di sini)
    // ... data gender, pendidikan, usia ...

    return view('pegawai.index', compact('pegawai', 'genderData', 'eduData', 'ageGroups'));
}

    public function create() { return view('pegawai.create'); }

    public function store(Request $request) {
        $request->validate([
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'tanggal_lahir' => 'required|date',
        ]);
        Employee::create($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data Berhasil Ditambah!');
    }

    public function edit(Employee $pegawai) { return view('pegawai.edit', compact('pegawai')); }

    public function update(Request $request, Employee $pegawai) {
        $pegawai->update($request->all());
        return redirect()->route('pegawai.index')->with('success', 'Data Berhasil Diubah!');
    }

    public function destroy(Employee $pegawai) {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data Berhasil Dihapus!');
    }
}
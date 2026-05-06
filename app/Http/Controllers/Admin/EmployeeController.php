<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $pegawai = Employee::latest()->paginate(10);
        return view('admin.pegawai.index', compact('pegawai'));
    }

    public function create()
    {
        return view('admin.pegawai.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|string|max:50|unique:employees,id_pegawai',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'pendidikan' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
        ]);

        Employee::create($validated);
        
        // Buat akun user untuk pegawai baru
        \App\Models\User::create([
            'name' => $validated['nama'],
            'id_pegawai' => $validated['id_pegawai'],
            'email' => strtolower(str_replace(' ', '', $validated['nama'])) . '@mail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('newpegawai'),
            'role' => 'pegawai',
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    public function edit(Employee $pegawai)
    {
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function update(Request $request, Employee $pegawai)
    {
        $validated = $request->validate([
            'id_pegawai' => 'required|string|max:50|unique:employees,id_pegawai,' . $pegawai->id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'pendidikan' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
        ]);

        $pegawai->update($validated);

        // Update user yang terkait jika id_pegawai atau nama berubah
        $user = \App\Models\User::where('id_pegawai', $pegawai->getOriginal('id_pegawai'))->first();
        if ($user) {
            $user->update([
                'name' => $validated['nama'],
                'id_pegawai' => $validated['id_pegawai'],
            ]);
        }

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroy(Employee $pegawai)
    {
        $pegawai->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus.');
    }
}

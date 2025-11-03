<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
public function index(Request $request)
{
    $search = $request->input('search');

    $query = Mahasiswa::query();

    if ($search) {
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('nim', 'like', "%{$search}%")
              ->orWhere('jurusan', 'like', "%{$search}%");
    }

    // 🔹 Pagination 10 data per halaman
    $mahasiswas = $query->paginate(5);

    // 🔹 Agar tetap membawa keyword search saat pindah halaman
    $mahasiswas->appends(['search' => $search]);

    return view('mahasiswa.index', compact('mahasiswas', 'search'));
}


public function create() {
    return view('mahasiswa.create');
}

public function store(Request $request) {
    $request->validate([
        'nama' => 'required',
        'nim' => 'required|unique:mahasiswas',
        'jurusan' => 'required',
    ]);
    Mahasiswa::create($request->all());
    return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
}

public function edit(Mahasiswa $mahasiswa) {
    return view('mahasiswa.edit', compact('mahasiswa'));
}

public function update(Request $request, Mahasiswa $mahasiswa) {
    $request->validate([
        'nama' => 'required',
        'nim' => 'required|unique:mahasiswas,nim,'.$mahasiswa->id,
        'jurusan' => 'required',
    ]);
    $mahasiswa->update($request->all());
    return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!');
}

public function destroy(Mahasiswa $mahasiswa) {
    $mahasiswa->delete();
    return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
}

}

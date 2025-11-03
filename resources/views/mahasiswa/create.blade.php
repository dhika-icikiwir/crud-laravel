@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-lg font-semibold mb-4 text-indigo-600">Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="nama" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">NIM</label>
            <input type="text" name="nim" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">Kembali</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection

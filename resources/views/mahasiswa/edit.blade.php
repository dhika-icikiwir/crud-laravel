@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-lg font-semibold mb-4 text-indigo-600">Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">Nama</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">NIM</label>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">Kembali</a>
            <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">Update</button>
        </div>
    </form>
</div>
@endsection

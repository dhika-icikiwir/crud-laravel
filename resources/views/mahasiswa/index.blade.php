@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<style>
/* 🎞️ Animasi Fade-In Berurutan */
@keyframes fadeInUp {
    0% {
        opacity: 0;
        transform: translateY(10px);
    }
    100% {
        opacity: 1;
        transform: translateY(0);
    }
}
.fade-in {
    animation: fadeInUp 0.5s ease-out forwards;
}
</style>

<div class="space-y-6 animate-fade-in">

    {{-- 🔍 Search Bar --}}
    <form method="GET" action="{{ route('mahasiswa.index') }}"
        class="flex items-center justify-between bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-2 shadow-sm hover:shadow-md transition-all duration-300">

        <div class="flex items-center space-x-2 w-full">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="h-5 w-5 text-gray-400" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>

            <input type="text" name="search" value="{{ $search ?? '' }}"
                placeholder="Cari nama / NIM / jurusan..."
                class="flex-1 bg-transparent text-gray-700 dark:text-gray-200 focus:outline-none placeholder-gray-400">
        </div>

        <button type="submit"
            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 active:scale-95 transition-all duration-200">
            Cari
        </button>
    </form>

    {{-- 📋 Tabel Mahasiswa --}}
    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden transform transition-all duration-300 hover:shadow-xl">
        <div class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-indigo-500 p-4">
            <h2 class="text-lg font-semibold text-white">Daftar Mahasiswa</h2>
            <a href="{{ route('mahasiswa.create') }}"
               class="bg-white text-indigo-600 font-medium px-4 py-2 rounded-lg shadow hover:shadow-md hover:bg-indigo-50 active:scale-95 transition-all duration-200">
               + Tambah Data
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border-t border-gray-200 dark:border-gray-700">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">ID</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold">NIM</th>
                        <th class="px-6 py-3 text-left font-semibold">Jurusan</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($mahasiswas as $index => $mhs)
                        <tr class="hover:bg-indigo-50 dark:hover:bg-gray-700 transition-all duration-200 fade-in"
                            style="animation-delay: {{ $index * 0.1 }}s">
                            <td class="px-6 py-3 text-gray-800 dark:text-gray-200">{{ $mhs->id }}</td>
                            <td class="px-6 py-3 text-gray-800 dark:text-gray-200">{{ $mhs->nama }}</td>
                            <td class="px-6 py-3 text-gray-800 dark:text-gray-200">{{ $mhs->nim }}</td>
                            <td class="px-6 py-3 text-gray-800 dark:text-gray-200">{{ $mhs->jurusan }}</td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                   class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-md transition-transform duration-200 hover:scale-105">
                                   ✏️ Edit
                                </a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md transition-transform duration-200 hover:scale-105">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-6 text-center text-gray-500 dark:text-gray-400 fade-in">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 📄 Pagination --}}
        <div class="bg-gray-50 dark:bg-gray-900 px-4 py-3 flex justify-between items-center border-t border-gray-200 dark:border-gray-700">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Menampilkan <span class="font-medium">{{ $mahasiswas->firstItem() }}</span> 
                hingga <span class="font-medium">{{ $mahasiswas->lastItem() }}</span> 
                dari <span class="font-medium">{{ $mahasiswas->total() }}</span> data
            </div>
            <div class="space-x-1">
                {{ $mahasiswas->onEachSide(1)->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
</div>
@endsection

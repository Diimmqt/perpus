@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <a href="{{ route('peminjam.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-800 mb-4">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Daftar Peminjam
    </a>
    <h1 class="text-2xl font-bold text-gray-800">Edit Peminjam</h1>
    <p class="text-gray-600">Perbarui informasi peminjam</p>
</div>

<!-- Edit Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">Informasi Peminjam</h2>
    </div>
    <form action="{{ route('peminjam.update', $peminjam->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ $peminjam->nama }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <input type="text" name="kelas" value="{{ $peminjam->kelas }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ $peminjam->alamat }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No HP</label>
                <input type="text" name="no_hp" value="{{ $peminjam->no_hp }}" class="w-full border border-gray-300 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500" required>
            </div>
        </div>
        <div class="p-6 border-t border-gray-100 flex justify-end space-x-3">
            <a href="{{ route('peminjam.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition">Update Peminjam</button>
        </div>
    </form>
</div>
@endsection

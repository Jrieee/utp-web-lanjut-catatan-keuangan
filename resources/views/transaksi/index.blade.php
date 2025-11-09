@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-[#F4EEFF] p-6 rounded-xl shadow-lg border border-[#DCD6F7]">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-semibold text-[#424874]">📋 Daftar Transaksi</h2>
        <a href="{{ route('transaksi.create') }}"
           class="bg-[#424874] text-white px-4 py-2 rounded-lg shadow hover:bg-[#A6B1E1] transition">
           + Tambah Transaksi
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 border border-green-300 rounded-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-800 border border-red-300 rounded-lg shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Form Pencarian dan Filter --}}
    <form method="GET" action="{{ route('transaksi.index') }}" class="mb-6 flex flex-col md:flex-row items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari deskripsi transaksi..."
               class="border border-[#DCD6F7] rounded-lg px-3 py-2 w-full md:w-1/2 focus:ring-[#A6B1E1] focus:outline-none">

        <select name="jenis" class="border border-[#DCD6F7] rounded-lg px-3 py-2 w-full md:w-1/4 focus:ring-[#A6B1E1] focus:outline-none">
            <option value="">Semua Jenis</option>
            <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
            <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
        </select>

        <button type="submit"
                class="bg-[#A6B1E1] text-white px-4 py-2 rounded-lg shadow hover:bg-[#424874] transition">
            🔍 Cari
        </button>
    </form>

    {{-- Tabel Data --}}
    <div class="overflow-x-auto bg-white border border-[#DCD6F7] rounded-xl shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-[#A6B1E1] text-white uppercase tracking-wide">
                <tr>
                    <th class="py-3 px-4 text-left">No</th>
                    <th class="py-3 px-4 text-left">Jenis</th>
                    <th class="py-3 px-4 text-left">Deskripsi</th>
                    <th class="py-3 px-4 text-left">Nominal</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                    <tr class="border-t hover:bg-[#F4EEFF] transition">
                        <td class="py-2 px-4">{{ $loop->iteration }}</td>
                        <td class="py-2 px-4 capitalize font-medium {{ $t->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $t->jenis }}
                        </td>
                        <td class="py-2 px-4">{{ $t->deskripsi }}</td>
                        <td class="py-2 px-4 text-right font-semibold text-[#424874]">
                            Rp {{ number_format($t->nominal, 0, ',', '.') }}
                        </td>
                        <td class="py-2 px-4 text-center">
                            <a href="{{ route('transaksi.edit', $t->id) }}"
                               class="text-blue-600 hover:underline mr-2">Edit</a>
                            <form method="POST"
                                  action="{{ route('transaksi.destroy', $t->id) }}"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

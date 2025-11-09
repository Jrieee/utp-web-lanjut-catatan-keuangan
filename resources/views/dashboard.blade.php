@extends('layouts.app')

@section('content')

@php
use Illuminate\Support\Facades\Crypt;

if (! function_exists('safeDecrypt')) {
    function safeDecrypt($value) {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return $value; 
        }
    }
}
@endphp

<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-2xl p-8">
    <h2 class="text-3xl font-bold text-[#424874] mb-6 flex items-center gap-2">
        Dashboard
    </h2>

    {{-- Kartu ringkasan keuangan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-green-100 hover:shadow-md transition rounded-xl p-5 text-center border border-green-200">
            <h3 class="text-lg font-semibold text-green-700">Pemasukan</h3>
            <p class="text-2xl font-bold mt-2 text-green-800">
                {{ 'Rp ' . number_format($totalPemasukan, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-red-100 hover:shadow-md transition rounded-xl p-5 text-center border border-red-200">
            <h3 class="text-lg font-semibold text-red-700">Pengeluaran</h3>
            <p class="text-2xl font-bold mt-2 text-red-800">
                {{ 'Rp ' . number_format($totalPengeluaran, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-blue-100 hover:shadow-md transition rounded-xl p-5 text-center border border-blue-200">
            <h3 class="text-lg font-semibold text-blue-700">Saldo</h3>
            <p class="text-2xl font-bold mt-2 text-blue-800">
                {{ 'Rp ' . number_format($saldo, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="bg-[#F4EEFF] border border-[#DCD6F7] rounded-xl shadow-sm overflow-hidden">
        <h3 class="text-xl font-semibold text-[#424874] bg-[#DCD6F7] px-5 py-3">
            Transaksi Terbaru
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#A6B1E1] text-white">
                    <tr>
                        <th class="p-3 text-left">Tanggal</th>
                        <th class="p-3 text-left">Jenis</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $t)
                        <tr class="border-b border-[#DCD6F7] hover:bg-[#E8E8FF] transition">
                            <td class="p-3">{{ $t->created_at->format('d/m/Y') }}</td>
                            <td class="p-3 capitalize">{{ $t->jenis }}</td>
                            <td class="p-3">{{ safeDecrypt($t->deskripsi) }}</td>
                            <td class="p-3 text-right font-medium">
                                {{ 'Rp ' . number_format($t->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">
                                Belum ada transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

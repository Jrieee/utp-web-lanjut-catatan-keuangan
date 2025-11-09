@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-2xl shadow-lg">
    <h2 class="text-3xl font-bold text-[#424874] mb-6">Edit Transaksi</h2>

    <form method="POST" action="{{ route('transaksi.update', $transaksi->id) }}" id="form-transaksi">
        @csrf
        @method('PUT')

        {{-- Jenis --}}
        <div class="mb-5">
            <label for="jenis" class="block text-[#424874] font-medium mb-2">Jenis Transaksi</label>
            <select name="jenis" id="jenis" class="border border-[#DCD6F7] p-2.5 w-full rounded-lg focus:ring-2 focus:ring-[#A6B1E1]" required>
                <option value="pemasukan" {{ $transaksi->jenis == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ $transaksi->jenis == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-5">
            <label for="deskripsi" class="block text-[#424874] font-medium mb-2">Deskripsi</label>
            <input type="text" name="deskripsi" id="deskripsi"
                class="border border-[#DCD6F7] p-2.5 w-full rounded-lg focus:ring-2 focus:ring-[#A6B1E1]"
                value="{{ old('deskripsi', $transaksi->deskripsi) }}" required>
        </div>

        {{-- Nominal --}}
        <div class="mb-5">
            <label for="nominal" class="block text-[#424874] font-medium mb-2">Nominal (Rp)</label>
            <input type="text" id="nominal" name="nominal"
                class="border border-[#DCD6F7] p-2.5 w-full rounded-lg focus:ring-2 focus:ring-[#A6B1E1]"
                value="{{ old('nominal', $transaksi->nominal) }}" required autocomplete="off">
        </div>

        {{-- Tombol --}}
        <div class="flex items-center gap-3">
            <button type="submit"
                class="bg-[#A6B1E1] text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-[#424874] transition">
                Update
            </button>
            <a href="{{ route('transaksi.index') }}"
               class="text-[#424874] hover:underline font-medium">
               ← Kembali
            </a>
        </div>
    </form>
</div>

{{-- Script format rupiah sama seperti create --}}
<script>
function formatRupiahInput(inputEl) {
    let angka = inputEl.value.replace(/[^0-9]/g, '');
    if (!angka) { inputEl.value = ''; return; }
    let sisa = angka.length % 3;
    let rupiah = angka.substr(0, sisa);
    let ribuan = angka.substr(sisa).match(/\d{3}/g);
    if (ribuan) {
        let separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }
    inputEl.value = 'Rp ' + rupiah;
}

function cleanNumber(form) {
    const nominalEl = form.querySelector('#nominal');
    if (!nominalEl) return;
    const cleaned = nominalEl.value.replace(/[^0-9]/g, '');
    nominalEl.value = cleaned;
}

document.addEventListener('DOMContentLoaded', function () {
    const nominalInput = document.getElementById('nominal');
    const form = document.getElementById('form-transaksi');

    if (nominalInput) {
        nominalInput.addEventListener('input', e => formatRupiahInput(e.target));
    }
    if (form) {
        form.addEventListener('submit', e => cleanNumber(form));
    }
});
</script>
@endsection

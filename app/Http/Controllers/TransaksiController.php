<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\Transaksi;
use Exception;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi dengan filter dan pencarian
     */
    public function index(Request $request)
    {
        // Ambil transaksi milik user yang sedang login
        $query = Transaksi::where('user_id', auth()->id());

        // Filter berdasarkan jenis transaksi (pemasukan/pengeluaran)
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Ambil data transaksi
        $transaksis = $query->latest()->get();

        // Dekripsi semua deskripsi sebelum dikirim ke view
        foreach ($transaksis as $t) {
            try {
                $t->deskripsi = Crypt::decryptString($t->deskripsi);
            } catch (\Exception $e) {
                
            }
        }

        // Pencarian setelah dekripsi
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $transaksis = $transaksis->filter(function ($t) use ($search) {
                return str_contains(strtolower($t->deskripsi), $search);
            });
        }

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form tambah transaksi
     */
    public function create()
    {
        return view('transaksi.create');
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required',
            'deskripsi' => 'required',
            'nominal' => 'required',
        ]);

        // Bersihkan format nominal (hapus Rp, titik, dll)
        $nominal = str_replace(['Rp', '.', ','], ['', '', '.'], $request->nominal);
        $nominal = floatval(preg_replace('/[^0-9.]/', '', $nominal));

        Transaksi::create([
            'user_id' => auth()->id(),
            'jenis' => $request->jenis,
            'deskripsi' => Crypt::encryptString($request->deskripsi),
            'nominal' => $nominal,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit transaksi
     */
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        try {
            $transaksi->deskripsi = Crypt::decryptString($transaksi->deskripsi);
        } catch (\Exception $e) {
            // Jika gagal dekripsi (data plain text), biarkan
        }

        return view('transaksi.edit', compact('transaksi'));
    }

    /**
     * Memperbarui transaksi
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'jenis' => 'required',
                'deskripsi' => 'required',
                'nominal' => 'required',
            ]);

            $nominal = str_replace(['Rp', '.', ','], ['', '', '.'], $request->nominal);
            $nominal = floatval(preg_replace('/[^0-9.]/', '', $nominal));

            $transaksi = Transaksi::findOrFail($id);
            $transaksi->update([
                'jenis' => $request->jenis,
                'deskripsi' => Crypt::encryptString($request->deskripsi),
                'nominal' => $nominal,
            ]);

            return redirect()->route('transaksi.index')->with('success', 'Data berhasil diperbarui!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memperbarui data!');
        }
    }

    /**
     * Menghapus transaksi
     */
    public function destroy($id)
    {
        try {
            $transaksi = Transaksi::findOrFail($id);
            $transaksi->delete();
            return redirect()->route('transaksi.index')->with('success', 'Data berhasil dihapus!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menghapus data!');
        }
    }
}

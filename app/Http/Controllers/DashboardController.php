<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ✅ Gunakan cast ke numeric agar aman di PostgreSQL
        $totalPemasukan = Transaksi::where('user_id', $user->id)
            ->where('jenis', 'pemasukan')
            ->selectRaw('COALESCE(SUM(nominal::numeric), 0) as total')
            ->value('total');

        $totalPengeluaran = Transaksi::where('user_id', $user->id)
            ->where('jenis', 'pengeluaran')
            ->selectRaw('COALESCE(SUM(nominal::numeric), 0) as total')
            ->value('total');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $transaksi = Transaksi::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('totalPemasukan', 'totalPengeluaran', 'saldo', 'transaksi'));
    }
}
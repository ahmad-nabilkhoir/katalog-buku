<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Tambahkan constructor untuk middleware
    public function __construct()
    {
        $this->middleware('auth'); // ✅ Pastikan hanya dalam constructor
    }

    public function index()
    {
        $bukus = Buku::latest()->take(10)->get(); // Untuk tabel daftar buku terbaru
        $bukuBaru = Buku::latest()->take(5)->get(); // Untuk list ringkas dengan waktu (misalnya 5 buku terbaru)

        $totalBuku = Buku::count();
        $totalKategori = \App\Models\Kategori::count();
        $totalUser = \App\Models\User::count();

        // Ambil semua buku untuk ditampilkan di tabel
        $bukus = Buku::with('kategori')->latest()->get();

        // Ambil 5 buku terbaru untuk daftar bawah
        $bukuBaru = Buku::latest()->take(5)->get();

        return view('dashboard', compact('bukus', 'bukuBaru', 'totalBuku', 'totalKategori', 'totalUser'));
    }
}

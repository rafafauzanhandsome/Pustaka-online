<?php

namespace App\Http\Controllers;

use App\Models\peminjamanbuku;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Kita kirim variabel $bukus supaya sesuai dengan view yang aku berikan
        $bukus = Buku::all();
        return view('peminjam.index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        // Bisa dipanggil dengan query string ?nama_buku=xxx atau via route param
        $nama_buku = $request->query('nama_buku');
        // Jika ingin juga mengirim detail buku (misal lewat id), bisa ubah sesuai kebutuhan
        return view('peminjam.create', compact('nama_buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:255',
            'nama_buku' => 'required|string|max:255',
            'jumlah_buku' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $validated['status_buku'] = 'diproses';

        peminjamanbuku::create($validated);

        // arahkan ke index peminjam (sesuaikan nama route jika beda)
        return redirect()->route('peminjam.index')->with('success', 'Peminjaman berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $buku = \App\Models\Buku::find($id);

    if (!$buku) {
        return redirect()->route('peminjam.index')->with('error', 'Buku tidak ditemukan.');
    }

    return view('peminjam.show', compact('buku'));
    }

    // edit/update/destroy bisa ditambahkan kalau perlu
}

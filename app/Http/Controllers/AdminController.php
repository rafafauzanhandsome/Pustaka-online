<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\peminjamanbuku;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ===========================
    // BUku
    // ===========================
    public function index()
    {
        $buku = Buku::all();
        return view('admin.index', compact('buku'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'nullable',
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'gambar_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'jumlah_buku' => 'required|integer',
            'deskripsi_buku' => 'required|string',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar_buku')) {
            $gambarPath = $request->file('gambar_buku')->store('gambar_buku', 'public');
        }

        Buku::create([
            'nomor' => $request->nomor,
            'nama_buku' => $request->nama_buku,
            'kategori' => $request->kategori,
            'gambar_buku' => $gambarPath,
            'jumlah_buku' => $request->jumlah_buku,
            'deskripsi_buku' => $request->deskripsi_buku,
        ]);

        return redirect()->route('admin.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.edit', compact('buku'));
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'nomor' => 'nullable|string|max:50',
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_buku' => 'required|integer|min:1',
            'deskripsi_buku' => 'required|string',
            'gambar_buku' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('gambar_buku')) {
            $gambarPath = $request->file('gambar_buku')->store('gambar_buku', 'public');
            $buku->gambar_buku = $gambarPath;
        }

        $buku->update([
            'nomor' => $request->nomor,
            'nama_buku' => $request->nama_buku,
            'kategori' => $request->kategori,
            'jumlah_buku' => $request->jumlah_buku,
            'deskripsi_buku' => $request->deskripsi_buku,
        ]);

        return redirect()->route('admin.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('admin.index')->with('success', 'Buku berhasil dihapus!');
    }

    // ===========================
    // PEMINJAMAN
    // ===========================
    public function peminjamanIndex()
    {
        $peminjaman = peminjamanbuku::orderBy('created_at', 'desc')->get();
        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function updateStatusPeminjaman(Request $request, $id)
    {
        $p = peminjamanbuku::findOrFail($id);
        $p->status_buku = $request->status_buku;
        $p->save();

        return redirect()->route('admin.peminjaman.index')->with('success', 'Status berhasil diperbarui!');
    }
}

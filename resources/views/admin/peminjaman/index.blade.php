<x-app-layout>
<div class="min-h-screen bg-gray-900 text-gray-100 py-10 px-6">
    <div class="max-w-6xl mx-auto mb-8">
        <h1 class="text-3xl font-bold mb-2">Daftar Peminjaman Buku</h1>
        <p class="text-gray-400 text-sm">Lihat siapa yang meminjam buku dan kapan dikembalikan</p>
    </div>

    <div class="max-w-6xl mx-auto overflow-hidden rounded-xl shadow-lg border border-gray-700">
        <table class="w-full border-collapse bg-gray-800/70 backdrop-blur-md">
            <thead class="bg-gray-700/80 text-gray-300 text-xs uppercase tracking-wider">
                <tr>
                    <th class="py-3 px-5 text-left">No</th>
                    <th class="py-3 px-5 text-left">Nomor</th>
                    <th class="py-3 px-5 text-left">Nama Peminjam</th>
                    <th class="py-3 px-5 text-left">Nama Buku</th>
                    <th class="py-3 px-5 text-left">Jumlah</th>
                    <th class="py-3 px-5 text-left">Tanggal Pinjam</th>
                    <th class="py-3 px-5 text-left">Tanggal Kembali</th>
                    <th class="py-3 px-5 text-left">Status</th>
                    <th class="py-3 px-5 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr class="border-b border-gray-700 hover:bg-gray-700/60 transition duration-200">
                    <td class="py-4 px-5">{{ $loop->iteration }}</td>
                    <td class="py-4 px-5 font-semibold">{{ $p->nomor }}</td>
                    <td class="py-4 px-5">{{ $p->nama_peminjam }}</td>
                    <td class="py-4 px-5">{{ $p->nama_buku }}</td>
                    <td class="py-4 px-5">{{ $p->jumlah_buku }}</td>
                    <td class="py-4 px-5">{{ $p->tanggal_pinjam }}</td>
                    <td class="py-4 px-5">{{ $p->tanggal_kembali }}</td>
                    <td class="py-4 px-5">{{ ucfirst($p->status_buku) }}</td>
                    <td class="py-4 px-5">
                        <form action="{{ route('admin.peminjaman.updateStatus', $p->id) }}" method="POST">
                            @csrf
                            <select name="status_buku" onchange="this.form.submit()" class="bg-gray-700 text-gray-100 rounded-lg px-2 py-1">
                                <option value="diproses" {{ $p->status_buku=='diproses'?'selected':'' }}>Diproses</option>
                                <option value="dipinjam" {{ $p->status_buku=='dipinjam'?'selected':'' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ $p->status_buku=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-8 text-gray-400">
                        Belum ada peminjaman buku 😢
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

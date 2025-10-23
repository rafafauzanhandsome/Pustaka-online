<x-app-layout>
    <div class="mt-8 p-4 max-w-2xl mx-auto">
        <div class="p-6 bg-white rounded-xl shadow-md border border-gray-200">
            <h1 class="text-2xl font-semibold mb-6 text-gray-800">✏️ Edit Data Buku</h1>

            <form action="{{ route('admin.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-sm">
                @csrf
                @method('PUT')

                <!-- Nomor Buku (opsional) -->
                <div class="flex flex-col"> 
                    <label class="mb-1 font-medium text-gray-700">Nomor Buku</label>
                    <input type="text" name="nomor" value="{{ old('nomor', $buku->nomor) }}"
                        class="rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition">
                </div>

                <!-- Nama Buku -->
                <div class="flex flex-col">
                    <label class="mb-1 font-medium text-gray-700">Nama Buku</label>
                    <input type="text" name="nama_buku" value="{{ old('nama_buku', $buku->nama_buku) }}"
                        class="rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition" required>
                </div>

                <!-- Kategori & Jumlah -->
                <div class="flex space-x-4">
                    <div class="flex flex-col flex-1">
                        <label class="mb-1 font-medium text-gray-700">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori) }}"
                            class="rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition" required>
                    </div>

                    <div class="flex flex-col flex-1">
                        <label class="mb-1 font-medium text-gray-700">Jumlah Buku</label>
                        <input type="number" name="jumlah_buku" value="{{ old('jumlah_buku', $buku->jumlah_buku) }}"
                            class="rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition" required>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="flex flex-col">
                    <label class="mb-1 font-medium text-gray-700">Deskripsi Buku</label>
                    <textarea name="deskripsi_buku" rows="3"
                        class="rounded-lg border border-gray-300 p-2 focus:ring-2 focus:ring-blue-400 focus:outline-none transition"
                        required>{{ old('deskripsi_buku', $buku->deskripsi_buku) }}</textarea>
                </div>

                <!-- Gambar Buku -->
                <div class="flex flex-col">
                    <label class="mb-1 font-medium text-gray-700">Gambar Buku</label>
                    <input type="file" name="gambar_buku" accept="image/*"
                        class="rounded-lg border border-gray-300 p-1 focus:ring-2 focus:ring-blue-400 focus:outline-none transition">
                    @if($buku->gambar_buku)
                        <div class="mt-3">
                            <img src="{{ asset('storage/'.$buku->gambar_buku) }}" alt="Gambar Buku" class="w-28 h-36 object-cover rounded-lg shadow">
                        </div>
                    @endif
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-between mt-6">
                    <a href="{{ route('admin.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-6 rounded-lg transition">Batal</a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-6 rounded-lg shadow transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

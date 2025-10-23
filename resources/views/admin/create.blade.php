<x-app-layout>
    <div class="mt-4 px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-lg border border-gray-200 p-6 ">
            <h1 class="font-bold text-xl mb-6 text-gray-800 flex items-center">
                <span class="mr-2">📚</span> Tambah Buku
            </h1>

            <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-sm">
                @csrf

                <!-- Nomor Buku -->
                <div>
                    <label for="nomor" class="block mb-1 font-medium text-gray-700">Nomor Buku</label>
                    <input type="text" id="nomor" name="nomor"
                        class="w-full rounded-lg border border-gray-300 p-2.5 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                        placeholder="Masukkan nomor unik buku" required>
                </div>

                <!-- Nama Buku -->
                <div>
                    <label for="nama_buku" class="block mb-1 font-medium text-gray-700">Nama Buku</label>
                    <input type="text" id="nama_buku" name="nama_buku"
                        class="w-full rounded-lg border border-gray-300 p-2.5 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                        placeholder="Masukkan nama buku" required>
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori" class="block mb-1 font-medium text-gray-700">Kategori</label>
                    <select id="kategori" name="kategori"
                        class="w-full rounded-lg border border-gray-300 p-2.5 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Novel">Novel</option>
                        <option value="Komik">Komik</option>
                    </select>
                </div>

                <!-- Jumlah Buku -->
                <div>
                    <label for="jumlah_buku" class="block mb-1 font-medium text-gray-700">Jumlah Buku</label>
                    <input type="number" id="jumlah_buku" name="jumlah_buku" min="0"
                        class="w-full rounded-lg border border-gray-300 p-2.5 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                        placeholder="Masukkan jumlah buku" required>
                </div>

                <!-- Deskripsi Buku -->
                <div>
                    <label for="deskripsi_buku" class="block mb-1 font-medium text-gray-700">Deskripsi Buku</label>
                    <textarea id="deskripsi_buku" name="deskripsi_buku" rows="3"
                        class="w-full rounded-lg border border-gray-300 p-2.5 focus:ring-2 focus:ring-blue-400 focus:border-blue-400 outline-none transition"
                        placeholder="Tulis deskripsi buku (opsional)"></textarea>
                </div>

                <!-- Gambar Buku -->
                <div>
                    <label for="gambar_buku" class="block mb-1 font-medium text-gray-700">Gambar Buku</label>
                    <input type="file" id="gambar_buku" name="gambar_buku" accept="image/*"
                        class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                        file:rounded-lg file:border-0 file:text-sm file:font-semibold
                        file:bg-blue-600 file:text-white hover:file:bg-blue-700 transition">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB.</p>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-between items-center pt-4">
                    <a href="{{ route('admin.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-6 rounded-lg shadow-sm transition">
                        Kembali
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-black font-semibold py-2 px-6 rounded-lg shadow-sm transition">
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

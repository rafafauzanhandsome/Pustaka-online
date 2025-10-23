<x-app-layout>
  <div class="py-10 bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <div class="max-w-3xl mx-auto bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
      
      <h2 class="text-3xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
        Form Peminjaman Buku
      </h2>

      <!-- Notifikasi jika ada error -->
      @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 rounded-xl p-4">
          <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('peminjam.store') }}" method="POST" class="space-y-5">
        @csrf

        <!-- Nama Peminjam -->
        <div>
          <label for="nama_peminjam" class="block text-gray-700 font-medium mb-1">Nama Peminjam</label>
          <input type="text" id="nama_peminjam" name="nama_peminjam"
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Masukkan nama kamu" required>
        </div>

        <!-- Nama Buku (readonly) -->
        <div>
          <label for="nama_buku" class="block text-gray-700 font-medium mb-1">Nama Buku</label>
          <input type="text" id="nama_buku" name="nama_buku"
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-100 cursor-not-allowed"
                 value="{{ $nama_buku ?? '' }}" readonly>
        </div>

        <!-- Jumlah Buku -->
        <div>
          <label for="jumlah_buku" class="block text-gray-700 font-medium mb-1">Jumlah Buku</label>
          <input type="number" id="jumlah_buku" name="jumlah_buku" min="1"
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                 placeholder="Masukkan jumlah buku" required>
        </div>

        <!-- Tanggal Pinjam -->
        <div>
          <label for="tanggal_pinjam" class="block text-gray-700 font-medium mb-1">Tanggal Pinjam</label>
          <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                 required>
        </div>

        <!-- Tanggal Kembali -->
        <div>
          <label for="tanggal_kembali" class="block text-gray-700 font-medium mb-1">Tanggal Kembali</label>
          <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                 class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                 required>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-between mt-6">
          <a href="{{ route('peminjam.index') }}"
             class="inline-block bg-gradient-to-r from-gray-400 to-gray-500 text-white font-semibold py-2 px-5 rounded-full shadow-md hover:from-gray-500 hover:to-gray-600 transition-all duration-300">
            ← Kembali
          </a>

          <button type="submit"
                  class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
            Simpan Peminjaman
          </button>
        </div>

      </form>
    </div>
  </div>
</x-app-layout>

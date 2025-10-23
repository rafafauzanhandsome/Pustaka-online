<x-app-layout>
  <div class="py-10 bg-gradient-to-br from-gray-50 to-white min-h-screen">
    <div class="max-w-4xl mx-auto bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
      
      <h2 class="text-3xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
         Detail Buku
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Gambar Buku -->
        <div>
          @if($buku->gambar_buku)
            <img src="{{ asset('storage/' . $buku->gambar_buku) }}" 
                 alt="{{ $buku->nama_buku }}" 
                 class="w-full h-64 object-cover rounded-xl shadow-md">
          @else
            <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500 rounded-xl">
              📦 Tidak ada gambar
            </div>
          @endif
        </div>

        <!-- Detail Buku -->
        <div>
          <h3 class="text-2xl font-semibold text-gray-800 mb-2">{{ $buku->nama_buku }}</h3>
          <p class="text-gray-600 mb-3">Kategori: <span class="font-medium">{{ $buku->kategori }}</span></p>
          <p class="text-gray-500 mb-4">{{ $buku->deskripsi_buku }}</p>
          <p class="text-gray-700 font-semibold mb-4">Jumlah tersedia: {{ $buku->jumlah_buku }}</p>

          <div class="flex gap-3 mt-6">
            <!-- Tombol Kembali -->
            <a href="{{ route('peminjam.index') }}" 
               class="inline-block bg-gradient-to-r from-gray-400 to-gray-500 text-white font-semibold py-2 px-5 rounded-full shadow-md hover:from-gray-500 hover:to-gray-600 transition-all duration-300">
              ← Kembali
            </a>

            <!-- Tombol Pinjam Buku -->
            <a href="{{ route('peminjam.create', ['nama_buku' => $buku->nama_buku]) }}" 
               class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold py-2 px-5 rounded-full shadow-md hover:from-blue-700 hover:to-indigo-700 transition-all duration-300">
              Pinjam Buku
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-app-layout>

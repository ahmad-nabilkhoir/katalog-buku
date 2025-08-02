<x-app-layout>
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow text-black">

        <h2 class="text-xl font-bold mb-4 text-blue-700">Tambah Buku</h2>

        <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- Judul Buku --}}
            <label class="block mb-2 font-semibold">Judul Buku</label>
            <input type="text" name="judul" class="w-full border p-2 rounded mb-4" required>

            {{-- Penulis --}}
            <label class="block mb-2 font-semibold">Penulis</label>
            <input type="text" name="penulis" class="w-full border p-2 rounded mb-4" required>

            {{-- Tahun --}}
            <label class="block mb-2 font-semibold">Tahun Terbit</label>
            <input type="number" name="tahun" class="w-full border p-2 rounded mb-4" required>

            {{-- Kategori --}}
            <label class="block mb-2 font-semibold">Pilih Kategori</label>
            <select name="kategori_id" class="w-full border p-2 rounded mb-2">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach
            </select>

            {{-- Tambah Kategori Baru --}}
            <label class="block mb-2 font-semibold">Atau Tambah Kategori Baru</label>
            <input type="text" name="kategori_baru" class="w-full border p-2 rounded mb-4"
                placeholder="Contoh: Fiksi Anak">

            {{-- Upload Gambar --}}
            <label class="block mb-2 font-semibold">Upload Gambar Buku</label>
            <input type="file" name="gambar" accept="image/*"
                class="w-full bg-gray-700 border border-gray-600 text-white p-2 rounded mb-4">

            {{-- Upload File Dokumen --}}
            <label class="block mb-2 font-semibold">Upload File Buku (PDF/DOCX)</label>
            <input type="file" name="file" accept=".pdf,.doc,.docx"
                class="w-full bg-gray-700 border border-gray-600 text-white p-2 rounded mb-4">


            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded w-full">
                Simpan Buku
            </button>
        </form>
    </div>
</x-app-layout>

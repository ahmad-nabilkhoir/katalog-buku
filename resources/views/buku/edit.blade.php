<x-app-layout>
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Edit Buku</h2>

        <form method="POST" action="{{ route('buku.update', $buku->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label class="block mb-2">Judul Buku</label>
            <input type="text" name="judul" value="{{ $buku->judul }}" class="w-full border p-2 rounded mb-4"
                required>

            <label class="block mb-2">Penulis</label>
            <input type="text" name="penulis" value="{{ $buku->penulis }}" class="w-full border p-2 rounded mb-4"
                required>

            <label class="block mb-2">Tahun</label>
            <input type="number" name="tahun" value="{{ $buku->tahun }}" class="w-full border p-2 rounded mb-4"
                required>

            <label class="block mb-2">Kategori</label>
            <select name="kategori_id" class="w-full border p-2 rounded mb-4" required>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ $kategori->id == $buku->kategori_id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            <label class="block mb-2">Gambar (Kosongkan jika tidak diubah)</label>
            <input type="file" name="gambar" class="w-full border p-2 rounded mb-4">

            @if ($buku->gambar)
                <img src="{{ asset('storage/' . $buku->gambar) }}" class="w-24 h-32 object-cover mb-4"
                    alt="Gambar Buku">
            @endif

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>

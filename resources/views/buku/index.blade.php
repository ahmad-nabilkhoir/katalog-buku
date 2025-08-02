<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Daftar Buku</h2>

        <a href="{{ route('buku.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah
            Buku</a>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        <form method="GET" action="{{ route('buku.index') }}" class="mb-4 flex gap-2">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari judul/penulis..."
                class="border p-2 rounded w-full">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded">Cari</button>
        </form>

        <table class="w-full border-collapse mt-4">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Judul</th>
                    <th class="border p-2">Penulis</th>
                    <th class="border p-2">Tahun</th>
                    <th class="border p-2">Kategori</th>
                    <th class="border p-2">Gambar</th>
                    <th class="border p-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bukus as $buku)
                    <tr>
                        <td class="border p-2">{{ $buku->judul }}</td>
                        <td class="border p-2">{{ $buku->penulis }}</td>
                        <td class="border p-2">{{ $buku->tahun }}</td>
                        <td class="border p-2">{{ $buku->kategori->nama }}</td>
                        <td class="border p-2">
                            @if ($buku->gambar)
                                <img src="{{ asset('storage/' . $buku->gambar) }}" class="w-16 h-20 object-cover">
                            @else
                                -
                            @endif
                        </td>
                        <td class="border p-2">
                            <a href="{{ route('buku.edit', $buku->id) }}" class="text-blue-600 hover:underline">Edit</a>
                            |
                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="inline-block"
                                onsubmit="return confirm('Yakin ingin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>

</x-app-layout>
<div class="max-w-4xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-4">Manajemen Kategori</h2>

    <a href="{{ route('kategori.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">+ Tambah
        Kategori</a>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">No</th>
                <th class="border p-2">Nama Kategori</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategoris as $kategori)
                <tr>
                    <td class="border p-2">{{ $loop->iteration }}</td>
                    <td class="border p-2">{{ $kategori->nama }}</td>
                    <td class="border p-2">
                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="text-blue-600">Edit</a>
                        |
                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                            class="inline-block" onsubmit="return confirm('Hapus kategori?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>

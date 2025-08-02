<x-app-layout>

    <div class="max-w-md mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Edit Kategori</h2>

        <form method="POST" action="{{ route('kategori.update', $kategori->id) }}">
            @csrf
            @method('PUT')
            <label class="block mb-2">Nama Kategori</label>
            <input type="text" name="nama" value="{{ $kategori->nama }}" class="w-full border p-2 rounded mb-4"
                required>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>

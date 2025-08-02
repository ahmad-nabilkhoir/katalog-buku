<x-app-layout>
    <div class="max-w-md mx-auto bg-white p-6 rounded shadow text-black">
        <h2 class="text-2xl font-bold mb-6 text-center text-[#EA5B6F]">Tambah Kategori</h2>

        <form method="POST" action="{{ route('kategori.store') }}">
            @csrf

            <label class="block mb-2 font-semibold">Nama Kategori</label>
            <input type="text" name="nama"
                class="w-full border border-gray-300 p-2 rounded mb-6 focus:outline-none focus:ring-2 focus:ring-[#77BEF0]"
                required>

            <button type="submit"
                class="bg-[#77BEF0] hover:bg-[#FFCB61] text-white font-semibold px-4 py-2 rounded shadow transition duration-300 ease-in-out w-full">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>

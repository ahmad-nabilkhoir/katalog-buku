<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight flex items-center gap-2">
            <i data-lucide="layout-dashboard" class="w-6 h-6 text-white"></i>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Total Buku --}}
                <div
                    class="p-6 bg-gray-800 text-white rounded-2xl shadow-lg border border-gray-700 transition transform hover:scale-105 hover:shadow-2xl duration-300 ease-in-out">
                    <h2 class="text-xl font-bold mb-2 flex items-center gap-2">
                        <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                        Total Buku
                    </h2>
                    <p class="text-3xl font-semibold">{{ $totalBuku }}</p>
                </div>

                {{-- Total Kategori --}}
                <div
                    class="p-6 bg-gray-800 text-white rounded-2xl shadow-lg border border-gray-700 transition transform hover:scale-105 hover:shadow-2xl duration-300 ease-in-out">
                    <h2 class="text-xl font-bold mb-2 flex items-center gap-2">
                        <i data-lucide="layers" class="w-5 h-5 text-white"></i>
                        Total Kategori
                    </h2>
                    <p class="text-3xl font-semibold">{{ $totalKategori }}</p>
                </div>

                {{-- Total User --}}
                <div
                    class="p-6 bg-gray-800 text-white rounded-2xl shadow-lg border border-gray-700 transition transform hover:scale-105 hover:shadow-2xl duration-300 ease-in-out">
                    <h2 class="text-xl font-bold mb-2 flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-white"></i>
                        Total User
                    </h2>
                    <p class="text-3xl font-semibold">{{ $totalUser }}</p>
                </div>
            </div>




            {{-- Sambutan --}}
            <div class="rounded-xl shadow-lg p-8 text-white"
                style="background: linear-gradient(to right, #4300FF, #0065F8, #00CAFF, #00FFDE);">
                <h2 class="text-2xl font-bold mb-2 flex items-center gap-2">
                    <i data-lucide="sparkles" class="h-6 w-6 text-white"></i>
                    Selamat Datang di Aplikasi Katalog Buku!
                </h2>
                <p class="text-sm">Silakan mulai mengelola buku, kategori, atau data lainnya melalui menu di sidebar.
                </p>
            </div>

            {{-- Buku Terbaru --}}
            <div class="bg-gray-800 text-white shadow rounded-xl p-6">
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <i data-lucide="clock" class="h-6 w-6"></i>
                    Daftar Buku Terbaru
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-gray-900 text-white rounded-lg overflow-hidden shadow">
                        <thead>
                            <tr class="bg-[#093FB4] text-white">
                                <th class="px-4 py-2 text-left">Judul</th>
                                <th class="px-4 py-2 text-left">Penulis</th>
                                <th class="px-4 py-2 text-left">Tahun</th>
                                <th class="px-4 py-2 text-left">Gambar</th>
                                <th class="px-4 py-2 text-left">File</th>
                                <th class="px-4 py-2 text-left">Pilih</th>
                                <th class="px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bukus as $buku)
                                <tr class="border-t border-gray-700 hover:bg-gray-700">
                                    <td class="px-4 py-2">{{ $buku->judul }}</td>
                                    <td class="px-4 py-2">{{ $buku->penulis }}</td>
                                    <td class="px-4 py-2">{{ $buku->tahun }}</td>
                                    <td class="px-4 py-2">
                                        @if ($buku->gambar)
                                            <img src="{{ asset('storage/' . $buku->gambar) }}" alt="Gambar Buku"
                                                class="w-16 h-20 object-cover rounded">
                                        @else
                                            <span class="text-gray-400 italic">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-2">
                                        @if ($buku->file)
                                            <a href="{{ asset('storage/' . $buku->file) }}" target="_blank"
                                                class="text-blue-400 underline">Lihat File</a>
                                        @else
                                            <span class="text-gray-400 italic">Tidak ada file</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-2">
                                        <input type="checkbox" class="book-checkbox" name="selected_buku[]"
                                            value="{{ $buku->id }}">
                                    </td>

                                    <td class="px-4 py-2 flex gap-2">

                                        {{-- Tombol Edit --}}
                                        <form method="POST" action="{{ route('buku.store') }}"
                                            enctype="multipart/form-data">
                                            <a href="{{ route('buku.edit', $buku->id) }}"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded flex items-center gap-1 text-sm">
                                                <i data-lucide="edit" class="w-4 h-4"></i> Edit
                                            </a>

                                            {{-- Tombol Hapus --}}
                                            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded flex items-center gap-1 text-sm">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i> Hapus
                                                </button>
                                            </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <ul class="divide-y divide-gray-600 mt-6">
                    @forelse ($bukuBaru as $buku)
                        <li
                            class="py-2 px-2 flex justify-between items-start hover:bg-gray-700 transition duration-200">
                            <div>
                                <p class="font-semibold">{{ $buku->judul }}</p>
                                <p class="text-sm text-gray-300">{{ $buku->penulis }} ({{ $buku->tahun }})</p>
                            </div>
                            <span class="text-sm text-gray-400">{{ $buku->created_at->diffForHumans() }}</span>
                        </li>
                    @empty
                        <li class="text-gray-300">Belum ada buku terbaru.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Ekspor --}}
            <div class="bg-gray-800 text-white shadow rounded-xl p-6">
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <i data-lucide="download" class="h-6 w-6"></i>
                    Ekspor Data Buku
                </h3>
                <form id="exportForm" action="{{ route('export.buku') }}" method="POST"
                    class="flex flex-wrap gap-4 mt-4">
                    @csrf
                    <input type="hidden" name="export_type" id="export_type_input">
                    <div id="selected_books_container"></div>

                    <button type="button" onclick="submitExport('pdf')"
                        class="bg-[#ED3500] hover:bg-[#c22a00] text-white px-4 py-2 rounded shadow flex items-center gap-2">
                        <i data-lucide="file-text" class="h-5 w-5"></i>
                        Export PDF
                    </button>

                    <button type="button" onclick="submitExport('doc')"
                        class="bg-[#093FB4] hover:bg-[#052b88] text-white px-4 py-2 rounded shadow flex items-center gap-2">
                        <i data-lucide="file" class="h-5 w-5"></i>
                        Export DOC
                    </button>
                </form>
            </div>

        </div>
    </div>


    <script>
        function submitExport(type) {
            const form = document.getElementById('exportForm');
            const exportTypeInput = document.getElementById('export_type_input');
            const selectedBooks = document.querySelectorAll('.book-checkbox:checked');
            const container = document.getElementById('selected_books_container');

            container.innerHTML = '';

            if (selectedBooks.length === 0) {
                alert('Pilih minimal satu buku untuk diekspor.');
                return;
            }

            selectedBooks.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'selected_books[]';
                input.value = cb.value;
                container.appendChild(input);
            });

            exportTypeInput.value = type;
            form.submit();
        }

        document.addEventListener("DOMContentLoaded", () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });
    </script>
</x-app-layout>

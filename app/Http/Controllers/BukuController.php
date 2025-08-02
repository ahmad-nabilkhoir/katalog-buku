<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Barryvdh\DomPDF\Facade\Pdf;


class BukuController extends Controller
{
    // Tampilkan semua buku
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $bukus = Buku::with('kategori')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where('judul', 'like', "%$keyword%")
                    ->orWhere('penulis', 'like', "%$keyword%");
            })
            ->latest()
            ->paginate(10);

        return view('buku.index', compact('bukus', 'keyword'));
    }

    // Form tambah buku
    public function create()
    {
        $kategoris = Kategori::all();
        return view('buku.create', compact('kategoris'));
    }

    // Simpan buku baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|digits:4|integer',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:1048',
            'file' => 'nullable|mimes:pdf,doc,docx|max:10240',
        ]);

        // Upload gambar
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
        }

        // Upload file dokumen
        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('file', 'public');
        }

        Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
            'kategori_id' => $request->kategori_id,
            'gambar' => $gambarPath,
            'file' => $filePath,
        ]);

        // Cek kategori
        if ($request->filled('kategori_baru')) {
            $kategori = Kategori::create(['nama' => $request->kategori_baru]);
            $kategoriId = $kategori->id;
        } else {
            $request->validate([
                'kategori_id' => 'required|exists:kategoris,id',
            ]);
            $kategoriId = $request->kategori_id;
        }

        $buku = new Buku();
        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->tahun = $request->tahun;
        $buku->kategori_id = $kategoriId;

        if ($request->hasFile('gambar')) {
            $buku->gambar = $request->file('gambar')->store('gambar', 'public');
        }

        $buku->save();

        return redirect()->route('dashboard')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Form edit buku
    public function edit(Buku $buku)
    {
        $kategoris = Kategori::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    // Simpan perubahan buku
    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun' => 'required|digits:4|integer',
            'gambar' => 'nullable|image|max:2048'
        ]);

        // Cek kategori baru
        if ($request->filled('kategori_baru')) {
            $kategori = Kategori::create(['nama' => $request->kategori_baru]);
            $kategoriId = $kategori->id;
        } else {
            $request->validate([
                'kategori_id' => 'required|exists:kategoris,id',
            ]);
            $kategoriId = $request->kategori_id;
        }

        $buku->judul = $request->judul;
        $buku->penulis = $request->penulis;
        $buku->tahun = $request->tahun;
        $buku->kategori_id = $kategoriId;

        if ($request->hasFile('gambar')) {
            $buku->gambar = $request->file('gambar')->store('gambar', 'public');
        }

        $buku->save();

        return redirect()->route('/dashboard')->with('success', 'Buku berhasil diperbarui!');
    }

    // Hapus buku
    public function destroy(Buku $buku)
    {
        $buku->delete();
        return redirect()->route('/dashboard')->with('success', 'Buku berhasil dihapus!');
    }

    // Detail buku
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    //Eksport pdf dan word
    public function export(Request $request)
    {
        $bookIds = $request->input('selected_books');
        $exportType = $request->input('export_type');

        if (!$bookIds || !is_array($bookIds)) {
            return back()->with('error', 'Pilih minimal satu buku untuk diekspor.');
        }

        $bukus = Buku::whereIn('id', $bookIds)->get();

        if ($exportType === 'pdf') {
            $pdf = PDF::loadView('exports.buku_pdf', ['bukus' => $bukus]);
            return $pdf->download('data_buku.pdf');
        } elseif ($exportType === 'doc') {
            $phpWord = new PhpWord();
            $section = $phpWord->addSection();

            foreach ($bukus as $buku) {
                $section->addText("Judul: {$buku->judul}");
                $section->addText("Penulis: {$buku->penulis}");
                $section->addText("Tahun: {$buku->tahun}");
                $section->addTextBreak();
            }

            $filename = 'data_buku.docx';
            $tempFile = storage_path($filename);
            $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
            $objWriter->save($tempFile);

            return response()->download($tempFile)->deleteFileAfterSend(true);
        }

        return back()->with('error', 'Tipe ekspor tidak dikenali.');
    }
}

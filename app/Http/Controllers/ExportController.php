<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class EksporController extends Controller
{
    public function exportPDF(Request $request)
    {
        $bukus = Buku::whereIn('id', $request->input('buku_ids', []))->get();

        if ($bukus->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada buku yang dipilih.');
        }

        $pdf = pdf::loadView('exports.buku-pdf', compact('bukus'));
        return $pdf->download('buku_terpilih.pdf');

        $bukus = Buku::with('kategori')->get();

        $pdf = Pdf::loadView('export.buku_pdf', compact('bukus'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('daftar-buku.pdf');
    }

    public function exportDocs(Request $request)
    {
        $bukus = Buku::whereIn('id', $request->input('buku_ids', []))->get();

        if ($bukus->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada buku yang dipilih.');
        }

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $section->addText('Daftar Buku Terpilih', ['bold' => true, 'size' => 16]);

        foreach ($bukus as $buku) {
            $section->addText("Judul: " . $buku->judul);
            $section->addText("Penulis: " . $buku->penulis);
            $section->addText("Tahun: " . $buku->tahun);
            $section->addTextBreak(1);
        }

        $filename = 'buku_terpilih.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $filename);
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
}

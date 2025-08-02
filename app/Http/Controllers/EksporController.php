<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $bookIds = $request->input('selected_books');
        $exportType = $request->input('export_type');

        if (!$bookIds || !is_array($bookIds)) {
            return back()->with('error', 'Pilih minimal satu buku untuk diekspor.');
        }

        $bukus = Buku::whereIn('id', $bookIds)->get();

        if ($exportType === 'pdf') {
            $pdf = Pdf::loadView('exports.buku_pdf', ['bukus' => $bukus]);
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

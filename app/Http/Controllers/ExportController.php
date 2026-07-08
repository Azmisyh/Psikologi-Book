<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    public function booksExcel()
    {
        $books = Book::with('category')->get();
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="books.csv"',
        ];

        $callback = function () use ($books) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Judul', 'Penulis', 'Kategori', 'Stok']);
            foreach ($books as $book) {
                fputcsv($file, [$book->title, $book->author, $book->category->name ?? '-', $book->stock]);
            }
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function membersPdf()
    {
        $members = Member::all();
        $html = view('exports.members_pdf', compact('members'))->render();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        return $pdf->download('members.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with(['member', 'book'])->latest()->paginate(8);
        return view('loans.index', compact('loans'));
    }

    public function create(): View
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();
        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($request->book_id);
        if ($book->stock < 1) {
            return back()->withErrors(['book_id' => 'Stok buku habis.']);
        }

        $book->decrement('stock');
        Loan::create([
            'member_id' => $request->member_id,
            'book_id' => $request->book_id,
            'borrow_date' => now()->toDateString(),
            'status' => 'borrowed',
            'fine_amount' => 0,
        ]);

        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function edit(Loan $loan): View
    {
        $members = Member::all();
        $books = Book::all();
        return view('loans.edit', compact('loan', 'members', 'books'));
    }

    public function update(Request $request, Loan $loan): RedirectResponse
    {
        $request->validate([
            'status' => ['required'],
        ]);

        $loan->update([
            'status' => $request->status,
            'return_date' => $request->status === 'returned' ? now()->toDateString() : null,
        ]);

        if ($request->status === 'returned') {
            $loan->book->increment('stock');
        }

        return redirect()->route('loans.index')->with('success', 'Status peminjaman berhasil diperbarui.');
    }

    public function destroy(Loan $loan): RedirectResponse
    {
        $loan->delete();
        return redirect()->route('loans.index')->with('success', 'Peminjaman berhasil dihapus.');
    }
}

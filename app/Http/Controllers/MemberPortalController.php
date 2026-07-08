<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Fine;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MemberPortalController extends Controller
{
    public function dashboard(): View
    {
        $member = Member::firstOrCreate(
            ['email' => auth()->user()->email],
            ['name' => auth()->user()->name]
        );
        $books = Book::where('stock', '>', 0)->paginate(10);
        $loans = Loan::with('book')
            ->where('member_id', $member->id)
            ->where('status', 'borrowed')
            ->latest()
            ->paginate(8);
        $fines = Fine::whereHas('loan', function ($query) use ($member) {
            $query->where('member_id', $member->id);
        })->latest()->paginate(8);

        return view('member.portal', compact('member', 'books', 'loans', 'fines'));
    }

    public function borrow(Request $request): RedirectResponse
    {
        $member = Member::firstOrCreate(
            ['email' => auth()->user()->email],
            ['name' => auth()->user()->name]
        );

        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($request->book_id);
        if ($book->stock < 1) {
            return back()->withErrors(['book_id' => 'Stok buku habis.']);
        }

        $book->decrement('stock');

        Loan::create([
            'member_id' => $member->id,
            'book_id' => $book->id,
            'borrow_date' => now()->toDateString(),
            'status' => 'borrowed',
            'fine_amount' => 0,
        ]);

        return redirect()->route('member.portal')->with('success', 'Buku berhasil dipinjam.');
    }

    public function payFine(Fine $fine): RedirectResponse
    {
        $fine->update(['status' => 'paid']);

        return redirect()->route('member.portal')->with('success', 'Denda berhasil dibayar.');
    }

    public function search(Request $request): View
    {
        $query = $request->input('q');
        $books = Book::where('title', 'like', "%{$query}%")
            ->orWhere('author', 'like', "%{$query}%")
            ->orWhereHas('category', fn($categoryQuery) => $categoryQuery->where('name', 'like', "%{$query}%"))
            ->where('stock', '>', 0)
            ->paginate(10);

        return view('member.search', compact('books', 'query'));
    }
}

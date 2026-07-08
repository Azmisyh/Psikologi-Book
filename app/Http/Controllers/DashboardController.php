<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (auth()->user()->role === 'user') {
            return redirect()->route('member.portal');
        }

        $books = Book::count();
        $categories = Category::count();
        $members = Member::count();
        $loans = Loan::count();
        $fines = Fine::count();
        $returned = Loan::where('status', 'returned')->count();
        $activeLoans = Loan::where('status', 'borrowed')->count();

        return view('dashboard', compact('books', 'categories', 'members', 'loans', 'fines', 'returned', 'activeLoans'));
    }
}

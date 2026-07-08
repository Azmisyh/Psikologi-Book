<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberPortalController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->middleware(RoleMiddleware::class.':admin,petugas');
    Route::resource('books', BookController::class)->middleware(RoleMiddleware::class.':admin,petugas');
    Route::resource('members', MemberController::class)->middleware(RoleMiddleware::class.':admin,petugas');
    Route::resource('loans', LoanController::class)->middleware(RoleMiddleware::class.':admin,petugas');
    Route::resource('fines', FineController::class)->middleware(RoleMiddleware::class.':admin,petugas');

    Route::middleware(RoleMiddleware::class.':user')->group(function () {
        Route::get('/member', [MemberPortalController::class, 'dashboard'])->name('member.portal');
        Route::get('/member/borrow', function () {
            return redirect()->route('member.portal');
        });
        Route::post('/member/borrow', [MemberPortalController::class, 'borrow'])->name('member.borrow');
        Route::post('/member/fines/{fine}/pay', [MemberPortalController::class, 'payFine'])->name('member.fine.pay');
        Route::get('/member/search', [MemberPortalController::class, 'search'])->name('member.search');
    });

    Route::get('/export/books/excel', [ExportController::class, 'booksExcel'])->name('export.books.excel')->middleware(RoleMiddleware::class.':admin,petugas');
    Route::get('/export/members/pdf', [ExportController::class, 'membersPdf'])->name('export.members.pdf')->middleware(RoleMiddleware::class.':admin,petugas');
});

<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FineController extends Controller
{
    public function index(): View
    {
        $fines = Fine::latest()->paginate(8);
        return view('fines.index', compact('fines'));
    }

    public function create(): View
    {
        return view('fines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric'],
            'status' => ['required'],
        ]);
        Fine::create($request->all());
        return redirect()->route('fines.index')->with('success', 'Denda berhasil ditambahkan.');
    }

    public function edit(Fine $fine): View
    {
        return view('fines.edit', compact('fine'));
    }

    public function update(Request $request, Fine $fine): RedirectResponse
    {
        $request->validate([
            'amount' => ['required', 'numeric'],
            'status' => ['required'],
        ]);
        $fine->update($request->all());
        return redirect()->route('fines.index')->with('success', 'Denda berhasil diperbarui.');
    }

    public function destroy(Fine $fine): RedirectResponse
    {
        $fine->delete();
        return redirect()->route('fines.index')->with('success', 'Denda berhasil dihapus.');
    }
}

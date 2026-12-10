<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    // ---------- Welcome homepage (Figure 1.1) ----------
    public function home()
    {
        $items = Item::latest()->take(3)->get();

        return view('home', compact('items'));
    }

    // ---------- Listings + keyword search + filters (Figure 2.1) ----------
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'type' => ['nullable', Rule::in(['lost', 'found'])],
            'category' => ['nullable', Rule::in(Item::CATEGORIES)],
        ]);

        $items = Item::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $word = '%'.$request->q.'%';
                $query->where(function ($w) use ($word) {
                    $w->where('name', 'like', $word)
                        ->orWhere('description', 'like', $word)
                        ->orWhere('location', 'like', $word);
                });
            })
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->latest()
            ->get();

        return view('items.index', compact('items'));
    }

    // ---------- Item details (Figure 2.2) ----------
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    // ---------- Submit item report (Figure 2.3) ----------
    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['lost', 'found'])],
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(Item::CATEGORIES)],
            'description' => ['required', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'contact' => ['required', 'string', 'max:150'],
        ]);

        $request->user()->items()->create($data + ['status' => 'open']);

        return redirect()->route('my-reports')->with('success', 'Your report has been submitted.');
    }
}

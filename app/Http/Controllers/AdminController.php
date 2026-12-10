<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ---------- Admin dashboard (Figure 3.2) ----------
    public function dashboard()
    {
        $stats = [
            'total' => Item::count(),
            'open' => Item::where('status', 'open')->count(),
            'resolved' => Item::where('status', 'resolved')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // ---------- Item management table + search (Figure 3.3) ----------
    public function items(Request $request)
    {
        $request->validate(['q' => ['nullable', 'string', 'max:100']]);

        $items = Item::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $word = '%'.$request->q.'%';
                $query->where(function ($w) use ($word) {
                    $w->where('name', 'like', $word)
                        ->orWhere('location', 'like', $word)
                        ->orWhere('category', 'like', $word)
                        ->orWhere('id', 'like', $word);
                });
            })
            ->orderBy('id')
            ->get();

        return view('admin.items', compact('items'));
    }

    // ---------- Report review (Figure 3.4) ----------
    public function show(Item $item)
    {
        $item->load('user');

        return view('admin.show', compact('item'));
    }

    // ---------- Edit form ----------
    public function edit(Item $item)
    {
        return view('admin.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['lost', 'found'])],
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(Item::CATEGORIES)],
            'description' => ['required', 'string', 'max:1000'],
            'location' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'contact' => ['required', 'string', 'max:150'],
            'status' => ['required', Rule::in(['open', 'resolved'])],
        ]);

        $item->update($data);

        return redirect()->route('admin.items')->with('success', 'Item updated.');
    }

    // ---------- Delete ----------
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('admin.items')->with('success', 'Report deleted.');
    }

    // ---------- Open <-> Resolved ----------
    public function toggleStatus(Item $item)
    {
        $item->update(['status' => $item->status === 'open' ? 'resolved' : 'open']);

        return back()->with('success', 'Status changed to '.ucfirst($item->status).'.');
    }
}

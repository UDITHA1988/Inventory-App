<?php

namespace App\Http\Controllers;

use App\Models\Items;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Items::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $histories = \App\Models\ItemHistory::orderBy('created_at', 'desc')->limit(50)->get();

        return Inertia::render('items/Index', [
            'items' => $items,
            'histories' => $histories,
            'search' => $search,
        ]);
    }

    public function add()
    {
        return Inertia::render('items/Add', []);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'Number of items' => 'required',
            'unit' => 'required|in:Kg,m,cm,Number',
        ]);

        $item = Items::create($data);

        // Record history
        \App\Models\ItemHistory::create([
            'item_id' => $item->id,
            'action' => 'added',
            'name' => $item->name,
            'quantity' => $item->{'Number of items'},
        ]);

        return redirect()->route('items.index')->with('message', 'Item added successfully');
    }

    public function destroy($id)
    {
        $item = Items::find($id);

        if (! $item) {
            return redirect()->route('items.index')->with('error', 'Item not found');
        }

        // Record history before deleting
        \App\Models\ItemHistory::create([
            'item_id' => $item->id,
            'action' => 'removed',
            'name' => $item->name,
            'quantity' => $item->{'Number of items'},
        ]);

        $item->delete();

        return redirect()->route('items.index')->with('message', 'Item removed');
    }
}

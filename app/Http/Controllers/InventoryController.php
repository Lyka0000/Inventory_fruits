<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('product')->paginate(10);

        return Inertia::render('Inventories/Index', [
            'inventories' => $inventories,
        ]);
    }

    public function create()
    {
        $products = Product::all();

        return Inertia::render('Inventories/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
{
    // 1. Remove 'unique' from the validation because we handle it below
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'required|integer|min:0',
        'warehouse_location' => 'required|string',
        'status' => 'required|string',
    ]);

    // 2. Use updateOrCreate to prevent the "Already Taken" error
    Inventory::updateOrCreate(
        ['product_id' => $request->product_id], // Look for this
        [                                       // Update or Create with this
            'quantity' => $request->quantity,
            'warehouse_location' => $request->warehouse_location,
            'last_restocked_at' => $request->last_restocked_at,
            'status' => $request->status,
        ]
    );

    return redirect()->route('inventories.index')->with('success', 'Inventory record processed.');
}

    public function edit(Inventory $inventory)
    {
        $products = Product::all();

        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
            'products' => $products,
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('inventories', 'product_id')->ignore($inventory->id),
            ],
            'quantity' => 'required|integer|min:0',
        ]);

        $inventory->update($request->only(['product_id', 'quantity']));

        return redirect()->route('inventories.index')->with('success', 'Inventory record updated.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventories.index')->with('success', 'Inventory record deleted.');
    }
}

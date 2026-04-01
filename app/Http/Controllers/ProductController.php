<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier', 'inventory')->paginate(10);
        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return Inertia::render('Products/Create', [
            'suppliers' => $suppliers,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity'    => 'required|integer|min:0',
        ]);

        $product = Product::create($request->only('name', 'description', 'price', 'supplier_id'));
        $product->inventory()->create(['quantity' => $request->quantity]);

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $suppliers = Supplier::all();
        $product->load('inventory');
        return Inertia::render('Products/Edit', [
            'product'   => $product,
            'suppliers' => $suppliers,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity'    => 'required|integer|min:0',
        ]);

        $product->update($request->only('name', 'description', 'price', 'supplier_id'));
        $product->inventory()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $request->quantity]
        );

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
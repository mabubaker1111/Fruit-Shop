<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 🟢 Show All Products
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // 🟡 Show Create Form
    public function create()
    {
        return view('admin.products.create');
    }

    // 🟢 Store Product
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sale_price' => 'required|numeric',
            'buy_price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'title' => $request->title,
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'sale_price' => $request->sale_price,
            'buy_price' => $request->buy_price,
            'stock' => $request->stock,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', '✅ Product created successfully!');
    }

    // 🟠 Show Edit Form
    public function edit($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', '❌ Product not found!');
        }

        return view('admin.products.edit', compact('product'));
    }

    // 🟡 Update Product
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', '❌ Product not found!');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'sale_price' => 'required|numeric',
            'buy_price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('title', 'name', 'description', 'sale_price', 'buy_price', 'stock');

        if ($request->hasFile('image')) {
            // 🧼 Purani image delete karo
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', '✅ Product updated successfully!');
    }

    // 🔴 Delete Product
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('admin.products.index')->with('error', '❌ Product not found!');
        }

        // 🧼 Purani image delete karo agar exist karti ho
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', '🗑️ Product deleted successfully!');
    }
}

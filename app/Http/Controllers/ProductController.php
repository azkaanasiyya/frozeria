<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(10);
        $categories = Category::all();

        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $lowStock = Product::where('stock', '<', 20)->where('stock', '>', 0)->count();
        $outOfStock = Product::where('stock', 0)->count();
        $totalStock = Product::sum('stock');

        return view('dashboard', compact(
            'products', 'categories',
            'totalProducts', 'totalCategories',
            'lowStock', 'totalStock', 'outOfStock'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'price'         => 'required|numeric|min:0',
            'buy_price'     => 'nullable|numeric|min:0',
            'unit'          => 'required|string|max:50',
            'weight'        => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'expired_date'  => 'nullable|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name . '-' . time());

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'stock'         => 'required|integer|min:0',
            'min_stock'     => 'nullable|integer|min:0',
            'price'         => 'required|numeric|min:0',
            'buy_price'     => 'nullable|numeric|min:0',
            'unit'          => 'required|string|max:50',
            'weight'        => 'nullable|string|max:100',
            'location'      => 'nullable|string|max:100',
            'description'   => 'nullable|string',
            'expired_date'  => 'nullable|date',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name . '-' . time());

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('dashboard')->with('success', 'Barang berhasil diupdate!');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        return redirect()->route('dashboard')->with('success', 'Barang berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = DB::table('products')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('pages.products.index', compact('products'));
    }

    public function create()
    {
        return view('pages.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|min:3|unique:products,name',
            'price'    => 'required|integer',
            'stock'    => 'required|integer',
            'category' => 'required|in:food,drink,snack',
            'image'    => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // upload file
        $filename = time() . '.' . $request->image->extension();
        $request->file('image')->storeAs('public/products', $filename);

        // save to db
        $product = new Product();
        $product->name = $request->name;
        $product->price = (int) $request->price;
        $product->stock = (int) $request->stock;
        $product->category = $request->category;
        $product->image = $filename;
        $product->save();

        return redirect()->route('product.index')->with('success', 'Product successfully created');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'     => 'required|min:3|unique:products,name,' . $product->id,
            'price'    => 'required|integer',
            'stock'    => 'required|integer',
            'category' => 'required|in:food,drink,snack',
            'image'    => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $product->name = $request->name;
        $product->price = (int) $request->price;
        $product->stock = (int) $request->stock;
        $product->category = $request->category;

        // jika ada upload gambar baru
        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($product->image && Storage::exists('public/products/' . $product->image)) {
                Storage::delete('public/products/' . $product->image);
            }

            // simpan gambar baru
            $filename = time() . '.' . $request->image->extension();
            $request->file('image')->storeAs('public/products', $filename);
            $product->image = $filename;
        }

        $product->save();

        return redirect()->route('product.index')->with('success', 'Product successfully updated');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // hapus file gambar juga
        if ($product->image && Storage::exists('public/products/' . $product->image)) {
            Storage::delete('public/products/' . $product->image);
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Product successfully deleted');
    }
}

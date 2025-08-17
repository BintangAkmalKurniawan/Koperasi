<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProductController extends Controller
{
    // Tampilkan semua produk yang belum dihapus
    public function index()
    {
        $products = Product::with('thumbnail')->get();
        return view('products.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('products.create');
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'id_user' => 'required|exists:users,id_user',
            'images.*' => 'nullable|image',
        ]);

        $product = Product::create($validated);

        // simpan banyak gambar
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                $path = $file->store('products', 'public');
                $img = $product->images()->create(['path' => $path]); // konsisten pakai path

                // set gambar pertama jadi thumbnail
                if ($key === 0) {
                    $product->update(['thumbnail_id' => $img->id]);
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    // Detail produk
    public function show(Product $product)
    {
        $product->load('images', 'thumbnail');
        return view('products.show', compact('product'));
    }

    // Form edit produk
    public function edit(Product $product)
    {
        $product->load('images', 'thumbnail');
        return view('products.edit', compact('product'));
    }

    // Update produk
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'id_user' => 'required|exists:users,id_user',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product->update($validated);

        // upload gambar baru (kalau ada)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');

                $product->images()->create([
                    'path' => $path
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui');
    }


    // Hapus produk (soft delete)
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk dipindahkan ke Trash');
    }

    // Halaman Trash
    public function trash()
    {
        $products = Product::onlyTrashed()->get();
        return view('products.trash', compact('products'));
    }

    // Restore produk dari Trash
    public function restore($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();
        return redirect()->route('products.trash')->with('success', 'Produk berhasil dipulihkan');
    }

    // Hapus permanen produk dari Trash
    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path); // konsisten pakai path
        }

        $product->forceDelete();
        return redirect()->route('products.trash')->with('success', 'Produk dihapus permanen');
    }

    // Hapus otomatis produk yang sudah dihapus > 30 hari
    public function autoDeleteOld()
    {
        $expired = Product::onlyTrashed()
            ->where('deleted_at', '<', Carbon::now()->subMinutes(1))
            ->get();

        foreach ($expired as $product) {
            $product->forceDelete();
        }
    }
}

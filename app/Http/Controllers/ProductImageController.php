<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
public function destroy(Product $product, ProductImage $image)
{
    // Pastikan gambar memang milik produk ini
    if ($image->product_id !== $product->id) {
        abort(403, 'Akses tidak valid');
    }

    // Hapus file fisik jika ada
    if ($image->path && Storage::disk('public')->exists($image->path)) {
        Storage::disk('public')->delete($image->path);
    }

    // Jika gambar ini adalah thumbnail, reset thumbnail_id
    if ($product->thumbnail_id === $image->id) {
        $product->update(['thumbnail_id' => null]);
    }

    // Hapus record dari database
    $image->delete();

    // ✅ jangan redirect, balikin JSON biar bisa dipakai di axios
    return response()->json([
        'success' => true,
        'message' => 'Gambar berhasil dihapus'
    ]);
}


    public function setThumbnail(Product $product, ProductImage $image)
    {
        // Pastikan gambar memang milik produk ini
        if ($image->product_id !== $product->id) {
            abort(403, 'Akses tidak valid');
        }

        // Update produk agar menjadikan gambar ini thumbnails
        $product->update(['thumbnail_id' => $image->id]);

        return back()->with('success', 'Gambar utama berhasil diubah');
    }
}

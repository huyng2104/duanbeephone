<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Support\Facades\Storage;

class ProductMediaController extends Controller
{
    public function upload(Request $request, Product $product)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $request->validate(['file' => 'required|file|max:10240']); // max 10MB
        $file = $request->file('file');
        $path = $file->store('products', 'public');

        $media = ProductMedia::create([
            'product_id' => $product->id,
            'type' => strpos($file->getMimeType(), 'video') === 0 ? 'video' : 'image',
            'path' => $path,
            'ordering' => ProductMedia::where('product_id', $product->id)->count(),
            'is_primary' => false,
        ]);

        return response()->json($media, 201);
    }

    public function destroy(ProductMedia $media)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        if ($media->path && Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }
        $media->delete();
        return response()->json(null, 204);
    }

    public function setPrimary(ProductMedia $media)
    {
        if (! auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        ProductMedia::where('product_id', $media->product_id)->update(['is_primary' => false]);
        $media->is_primary = true;
        $media->save();
        return response()->json($media);
    }

    public function reorder(Request $request, Product $product)
    {
        $order = $request->input('order', []); // array of media ids
        foreach ($order as $index => $id) {
            ProductMedia::where('product_id', $product->id)->where('id', $id)->update(['ordering' => $index]);
        }
        return response()->json(['status' => 'ok']);
    }
}

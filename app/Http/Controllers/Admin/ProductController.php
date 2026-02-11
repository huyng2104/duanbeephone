<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // eager load related data to avoid N+1 and provide full product info
        $products = Product::with(['brand', 'categories', 'attributeValues', 'variants', 'media'])
            ->orderBy('id', 'desc')
            ->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $attributes = ProductAttribute::with('values')->get();
        $brands = \App\Models\Brand::orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.products.create', compact('attributes', 'brands', 'categories'));
    }

    protected function normalizePriceInput($value): ?string
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            $value = trim($value);
            if ($value === '') {
                return null;
            }

            $value = str_replace(' ', '', $value);

            if (str_contains($value, ',')) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            }
        }

        return $value;
    }

    public function store(Request $request)
    {
        $normalizedPrice = $this->normalizePriceInput($request->input('price'));
        if ($normalizedPrice !== null) {
            $request->merge(['price' => $normalizedPrice]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'sku' => 'nullable|string|max:64',
            'stock' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
            'brand_id' => 'nullable|exists:brands,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'is_new' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'is_bestseller' => 'sometimes|boolean',
            'attributes' => 'nullable|array',
        ]);

        $product = Product::create($data);
        if (!empty($data['categories'])) {
            $product->categories()->sync($data['categories']);
        }
        // sync attribute values if provided
        if (!empty($data['attributes']) && is_array($data['attributes'])) {
            $valueIds = [];
            foreach ($data['attributes'] as $vals) {
                if (is_array($vals)) {
                    foreach ($vals as $v) {
                        $valueIds[] = $v;
                    }
                } elseif ($vals) {
                    $valueIds[] = $vals;
                }
            }
            // filter and sync only numeric ids
            $valueIds = array_filter(array_values(array_unique($valueIds)), 'is_numeric');
            if (!empty($valueIds)) {
                $product->attributeValues()->sync($valueIds);
            }
        }
        return redirect('/admin/products')->with('success', 'Product created');
    }

    // Upload media for product
    public function uploadMedia(Request $request, Product $product)
    {
        $request->validate(['file' => 'required|file']);
        $file = $request->file('file');
        // store on the public disk so files are accessible via /storage
        $path = $file->store('products', 'public');

        $isVideo = strpos($file->getMimeType(), 'video') === 0;
        // determine ordering (append to end)
        $ordering = ProductMedia::where('product_id', $product->id)->count();

        $media = ProductMedia::create([
            'product_id' => $product->id,
            'type' => $isVideo ? 'video' : 'image',
            'path' => $path,
            'ordering' => $ordering,
            'is_primary' => false,
        ]);

        // If no primary exists for this product, set the newly uploaded media as primary
        $hasPrimary = ProductMedia::where('product_id', $product->id)->where('is_primary', true)->exists();
        if (! $hasPrimary) {
            $media->is_primary = true;
            $media->save();
        }

        return redirect()->route('products.edit', $product)->with('success', 'Media uploaded');
    }

    public function setPrimary(ProductMedia $media)
    {
        // unset others
        ProductMedia::where('product_id', $media->product_id)->update(['is_primary' => false]);
        $media->is_primary = true;
        $media->save();
        return redirect()->route('products.edit', $media->product_id)->with('success', 'Đã đặt làm ảnh chính');
    }

    public function deleteMedia(ProductMedia $media)
    {
        // remove file
        if ($media->path && Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }
        $media->delete();
        return redirect()->route('products.edit', $media->product_id)->with('success', 'Media đã xóa');
    }

    public function reorderMedia(Request $request, Product $product)
    {
        $order = $request->input('order', []); // array of media ids in order
        foreach ($order as $index => $id) {
            ProductMedia::where('product_id', $product->id)->where('id', $id)->update(['ordering' => $index]);
        }
        return redirect()->back()->with('success', 'Cập nhật thứ tự media');
    }

    public function show(Product $product)
    {
        $product->load([
            'brand',
            'categories',
            'media',
            'variants',
            'attributeValues.attribute',
            'reviews.user',
            'reviews.images',
        ]);
        $soldTotal = \App\Models\OrderItem::where('product_id', $product->id)->sum('quantity');
        return view('admin.products.show', compact('product', 'soldTotal'));
    }

    public function edit(Product $product)
    {
        $brands = \App\Models\Brand::orderBy('name')->get();
        $categories = \App\Models\Category::orderBy('name')->get();
        $attributes = ProductAttribute::with('values')->get();
        $selected = $product->attributeValues->pluck('id')->toArray();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();
        $completedStatuses = ['delivered', 'received'];

        $soldThisMonth = \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) use ($monthStart, $monthEnd, $completedStatuses) {
                $query->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->whereIn('status', $completedStatuses);
            })
            ->sum('quantity');

        $orderCountThisMonth = \App\Models\OrderItem::where('product_id', $product->id)
            ->whereHas('order', function ($query) use ($monthStart, $monthEnd, $completedStatuses) {
                $query->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->whereIn('status', $completedStatuses);
            })
            ->distinct('order_id')
            ->count('order_id');

        return view('admin.products.edit', compact(
            'product',
            'brands',
            'categories',
            'attributes',
            'selected',
            'soldThisMonth',
            'orderCountThisMonth'
        ));
    }

    public function variants(Product $product)
    {
        $product->load('variants');
        return view('admin.variants.index', compact('product'));
    }

    public function variantsCreate(Product $product)
    {
        $product->load('variants');
        return view('admin.variants.create', compact('product'));
    }

    public function variantsEdit(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            return redirect()->route('products.variants.index', $product)->with('error', 'Biến thể không hợp lệ');
        }
        return view('admin.variants.edit', compact('product', 'variant'));
    }

    public function variantsDelete(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            return redirect()->route('products.variants.index', $product)->with('error', 'Biến thể không hợp lệ');
        }
        return view('admin.variants.delete', compact('product', 'variant'));
    }

    // Variants feature removed — management moved elsewhere or deprecated.
    protected function parseVariantAttributes(?string $raw): ?array
    {
        if (! $raw) {
            return null;
        }

        $raw = trim($raw);
        if ($raw === '') {
            return null;
        }

        if (str_starts_with($raw, '{') || str_starts_with($raw, '[')) {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        $pairs = preg_split('/[;,\n]+/', $raw);
        $result = [];
        foreach ($pairs as $pair) {
            $pair = trim($pair);
            if ($pair === '') {
                continue;
            }
            $parts = preg_split('/[:=]/', $pair, 2);
            if (count($parts) !== 2) {
                continue;
            }
            $key = trim($parts[0]);
            $val = trim($parts[1]);
            if ($key !== '') {
                $result[$key] = $val;
            }
        }

        return $result ?: null;
    }

    public function storeVariant(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|max:64',
            'price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'attributes' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products/variants', 'public');
        }

        $product->variants()->create([
            'sku' => $validated['sku'] ?? null,
            'price' => $validated['price'] ?? null,
            'stock' => $validated['stock'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'attributes' => $this->parseVariantAttributes($validated['attributes'] ?? null),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('products.variants.index', $product)->with('success', 'Đã thêm biến thể');
    }

    public function updateVariant(Request $request, Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            return redirect()->back()->with('error', 'Biến thể không hợp lệ');
        }

        $validated = $request->validate([
            'sku' => 'nullable|string|max:64',
            'price' => 'nullable|numeric',
            'stock' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'attributes' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($variant->image_path && Storage::disk('public')->exists($variant->image_path)) {
                Storage::disk('public')->delete($variant->image_path);
            }
            $variant->image_path = $request->file('image')->store('products/variants', 'public');
        }

        $variant->update([
            'sku' => $validated['sku'] ?? null,
            'price' => $validated['price'] ?? null,
            'stock' => $validated['stock'] ?? 0,
            'is_active' => (bool) ($validated['is_active'] ?? false),
            'attributes' => $this->parseVariantAttributes($validated['attributes'] ?? null),
            'image_path' => $variant->image_path,
        ]);

        return redirect()->route('products.variants.index', $product)->with('success', 'Đã cập nhật biến thể');
    }

    public function destroyVariant(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            return redirect()->back()->with('error', 'Biến thể không hợp lệ');
        }

        if ($variant->image_path && Storage::disk('public')->exists($variant->image_path)) {
            Storage::disk('public')->delete($variant->image_path);
        }

        $variant->delete();

        return redirect()->route('products.variants.index', $product)->with('success', 'Đã xóa biến thể');
    }

    public function update(Request $request, Product $product)
    {
        $normalizedPrice = $this->normalizePriceInput($request->input('price'));
        if ($normalizedPrice !== null) {
            $request->merge(['price' => $normalizedPrice]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'sku' => 'nullable|string|max:64',
            'stock' => 'nullable|integer',
            'is_active' => 'sometimes|boolean',
            'is_new' => 'sometimes|boolean',
            'is_featured' => 'sometimes|boolean',
            'is_bestseller' => 'sometimes|boolean',
            'brand_id' => 'nullable|exists:brands,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'attributes' => 'nullable|array',
        ]);

        $product->update($data);
        if (!empty($data['categories'])) {
            $product->categories()->sync($data['categories']);
        } else {
            $product->categories()->sync([]);
        }
        // sync attribute values
        if (!empty($data['attributes']) && is_array($data['attributes'])) {
            $valueIds = [];
            foreach ($data['attributes'] as $vals) {
                if (is_array($vals)) {
                    foreach ($vals as $v) {
                        $valueIds[] = $v;
                    }
                } elseif ($vals) {
                    $valueIds[] = $vals;
                }
            }
            $valueIds = array_filter(array_values(array_unique($valueIds)), 'is_numeric');
            $product->attributeValues()->sync($valueIds);
        } else {
            $product->attributeValues()->sync([]);
        }
        return redirect('/admin/products')->with('success', 'Product updated');
    }

    public function toggleActive(Request $request, Product $product)
    {
        $data = $request->validate([
            'is_active' => 'required|boolean',
        ]);

        $product->is_active = (bool) $data['is_active'];
        $product->save();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'is_active' => $product->is_active]);
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái sản phẩm');
    }

    // Variant methods removed.

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect('/admin/products')->with('success', 'Product deleted');
    }
}

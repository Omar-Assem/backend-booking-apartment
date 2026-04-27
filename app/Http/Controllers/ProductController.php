<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $page = $request->get('page', 1);
        $cacheKey = "products_page_" . $page;

        $products = Cache::remember($cacheKey, 60, function () {
            return Products::paginate(10);
        });

        return response()->json([
            'status' => 'success',
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $dataValidate = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'location' => 'required|string',
            'host' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'comments' => 'nullable|string',

                   ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $dataValidate['image'] = $imagePath;
        }

        // Add authenticated user ID if not present in request
        $dataValidate['user_id'] = Auth::id();

        $product = Products::create($dataValidate);

        $this->clearProductsCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Product created successfully',
            'product' => $product,
        ], 201);
    }

    public function show(string $id)
    {
        $product = Cache::remember("product_{$id}", 60, function () use ($id) {
            return Products::find($id);
        });

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'product' => $product,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $product = Products::findOrFail($id);

        $dataValidate = $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'sometimes|required|string',
            'price' => 'sometimes|required|numeric',
            'image' => 'sometimes|required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'location' => 'sometimes|required|string',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $dataValidate['image'] = $imagePath;
        }

        $product->update($dataValidate);

        $this->clearProductsCache();
        Cache::forget("product_{$id}");

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
            'product' => $product,
        ]);
    }

    public function destroy(string $id)
    {
        $product = Products::findOrFail($id);

        // Delete image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        $this->clearProductsCache();
        Cache::forget("product_{$id}");

        return response()->json([
            'status' => 'success',
            'message' => 'Product deleted successfully',
        ]);
    }

    private function clearProductsCache()
    {
        // This is a simple implementation. In a real app, you might use cache tags
        // or a more sophisticated way to clear paginated cache.
        for ($i = 1; $i <= 50; $i++) {
            Cache::forget("products_page_{$i}");
        }
    }
}

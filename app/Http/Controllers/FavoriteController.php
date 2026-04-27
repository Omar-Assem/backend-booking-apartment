<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $favorites = Favorite::where('user_id', Auth::id())->get();
        return response()->json([
            'favorites' => $favorites,
            'message' => 'Favorites retrieved successfully',
            'success' => true,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        // Check if already favorited
        $existing = Favorite::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Product is already in favorites',
                'success' => false,
            ], 400);
        }

        $favorite = Favorite::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
        ]);

        return response()->json([
            'favorite' => $favorite,
            'message' => 'Favorite added successfully',
            'success' => true,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $favorite = Favorite::where('user_id', Auth::id())->find($id);

        if (!$favorite) {
            return response()->json([
                'message' => 'Favorite not found',
                'success' => false,
            ], 404);
        }

        return response()->json([
            'favorite' => $favorite,
            'success' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return response()->json([
            'message' => 'Update not supported for favorites',
            'success' => false,
        ], 405);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $favorite = Favorite::where('user_id', Auth::id())->find($id);

        if (!$favorite) {
            return response()->json([
                'message' => 'Favorite not found',
                'success' => false,
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'message' => 'Favorite deleted successfully',
            'success' => true,
        ]);
    }
}

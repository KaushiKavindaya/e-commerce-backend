<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Product::all();
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return $product;
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    // In app/Http/Controllers/Api/ProductController.php

    // Add this new method inside the ProductController class
    public function search(Request $request)
    {
        // Get the search term from the query string, e.g., /api/search?q=shirt
        $query = $request->input('q');

        // Basic validation: if the query is too short, return nothing.
        if (!$query || strlen($query) < 3) {
            return response()->json([]);
        }

        // Perform the search on multiple columns using 'LIKE'
        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->orWhere('product_code', 'LIKE', "%{$query}%")
            ->take(10) // Limit results to avoid a huge response
            ->get();

        return response()->json($products);
    }
}

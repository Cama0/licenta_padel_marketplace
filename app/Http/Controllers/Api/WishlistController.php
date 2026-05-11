<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Lista produselor din wishlist-ul user-ului curent.
     * Include reviews stats pentru afisare consistenta cu /products.
     */
    public function index(Request $request)
    {
        $products = $request->user()
            ->wishlistProducts()
            ->with(['brand', 'category'])
            ->withReviewStats()
            ->orderByDesc('wishlists.created_at')
            ->get();

        return response()->json($products);
    }

    /**
     * Adauga un produs in wishlist.
     * Idempotent - daca exista deja, returnam OK fara eroare.
     */
    public function store(Request $request, Product $product)
    {
        Wishlist::firstOrCreate([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'message' => 'Produsul a fost adaugat in wishlist.',
            'in_wishlist' => true,
        ]);
    }

    /**
     * Sterge un produs din wishlist.
     */
    public function destroy(Request $request, Product $product)
    {
        Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->delete();

        return response()->json([
            'message' => 'Produsul a fost scos din wishlist.',
            'in_wishlist' => false,
        ]);
    }

    /**
     * Toggle - adauga daca nu exista, sterge daca exista.
     * Conveniens pentru frontend - un singur endpoint pentru ambele actiuni.
     */
    public function toggle(Request $request, Product $product)
    {
        $existing = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'message' => 'Produsul a fost scos din wishlist.',
                'in_wishlist' => false,
            ]);
        }

        Wishlist::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'message' => 'Produsul a fost adaugat in wishlist.',
            'in_wishlist' => true,
        ]);
    }

    /**
     * Returneaza array de IDs ale produselor din wishlist.
     * Folosit la login pentru a popula contextul React rapid.
     */
    public function ids(Request $request)
    {
        $ids = Wishlist::where('user_id', $request->user()->id)
            ->pluck('product_id');

        return response()->json($ids);
    }
}

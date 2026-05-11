<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Lista recenziilor pentru un produs (public, doar cele aprobate)
     */
    public function index(Product $product)
    {
        $reviews = $product->reviews()
            ->approved()
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->get();

        // Distributia ratings (cate recenzii pentru fiecare nota 1-5)
        $distribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $distribution[$i] = $product->reviews()->approved()->where('rating', $i)->count();
        }

        return response()->json([
            'reviews' => $reviews,
            'average' => round((float) $product->reviews()->approved()->avg('rating'), 1),
            'total' => $product->reviews()->approved()->count(),
            'distribution' => $distribution,
        ]);
    }

    /**
     * Creeaza o recenzie noua pentru un produs.
     * Verifica automat daca user-ul a cumparat produsul (delivered) -> verified_purchase
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:10|max:2000',
        ]);

        $userId = $request->user()->id;

        // Un user poate scrie o singura recenzie per produs
        if (Review::where('user_id', $userId)->where('product_id', $product->id)->exists()) {
            return response()->json([
                'message' => 'Ai scris deja o recenzie pentru acest produs. O poti edita.',
            ], 422);
        }

        // Verificam daca user-ul a cumparat efectiv produsul (verified purchase)
        $hasPurchased = Order::where('user_id', $userId)
            ->where('status', 'delivered')
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->exists();

        $review = Review::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
            'is_verified_purchase' => $hasPurchased,
            'is_approved' => true,
        ]);

        return response()->json([
            'message' => 'Multumim pentru recenzie!',
            'review' => $review->load('user:id,name'),
        ], 201);
    }

    /**
     * Editeaza o recenzie proprie
     */
    public function update(Request $request, Review $review)
    {
        if ($review->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Nu ai dreptul sa editezi aceasta recenzie.'], 403);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:10|max:2000',
        ]);

        $review->update($validated);

        return response()->json([
            'message' => 'Recenzia a fost actualizata.',
            'review' => $review->fresh()->load('user:id,name'),
        ]);
    }

    /**
     * Sterge o recenzie proprie
     */
    public function destroy(Request $request, Review $review)
    {
        if ($review->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Nu ai dreptul sa stergi aceasta recenzie.'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Recenzia a fost stearsa.']);
    }

    /**
     * Verifica daca user-ul curent are deja o recenzie pentru un produs
     * (folosit de frontend pentru a afisa formular vs editare)
     */
    public function myReviewForProduct(Request $request, Product $product)
    {
        $review = Review::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        return response()->json([
            'has_review' => (bool) $review,
            'review' => $review,
        ]);
    }

    /* ============= ADMIN ============= */

    /**
     * Lista toate recenziile (pentru moderare)
     */
    public function adminIndex(Request $request)
    {
        $query = Review::with(['user:id,name,email', 'product:id,name,slug'])
            ->orderByDesc('created_at');

        if ($request->status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->status === 'approved') {
            $query->where('is_approved', true);
        }

        return response()->json($query->paginate(20));
    }

    /**
     * Admin: aproba/dezaproba o recenzie
     */
    public function adminUpdate(Request $request, Review $review)
    {
        $validated = $request->validate([
            'is_approved' => 'required|boolean',
        ]);

        $review->update($validated);

        return response()->json([
            'message' => $validated['is_approved'] ? 'Recenzia a fost aprobata.' : 'Recenzia a fost ascunsa.',
            'review' => $review->fresh()->load(['user:id,name,email', 'product:id,name,slug']),
        ]);
    }

    /**
     * Admin: sterge orice recenzie
     */
    public function adminDestroy(Review $review)
    {
        $review->delete();
        return response()->json(['message' => 'Recenzia a fost stearsa.']);
    }
}

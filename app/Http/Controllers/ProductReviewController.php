<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'name'   => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email', 'max:100'],
            'title'  => ['nullable', 'string', 'max:150'],
            'body'   => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // One review per email per product
        $exists = ProductReview::where('product_id', $product->id)
            ->where('email', $validated['email'])
            ->exists();

        if ($exists) {
            return back()->with('review_error', 'You have already submitted a review for this product.');
        }

        ProductReview::create([
            'product_id'  => $product->id,
            'user_id'     => auth()->id(),
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'rating'      => $validated['rating'],
            'title'       => $validated['title'] ?? null,
            'body'        => $validated['body'],
            'is_approved' => false,
        ]);

        return back()->with('review_success', 'Thank you! Your review is pending approval and will appear shortly.');
    }
}

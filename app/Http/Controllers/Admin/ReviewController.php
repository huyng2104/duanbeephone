<?php

namespace App\Http\Controllers\Admin;

use App\Models\Review;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $status = request('status');
        $reviews = Review::with('product', 'user')
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $lowRated = Review::selectRaw('product_id, AVG(rating) as avg_rating, COUNT(*) as total')
            ->groupBy('product_id')
            ->havingRaw('AVG(rating) <= 2.5')
            ->orderBy('avg_rating')
            ->with('product')
            ->get();

        return view('admin.reviews.index', compact('reviews', 'lowRated'));
    }

    public function show(Review $review)
    {
        $review->load('product', 'user');
        return view('admin.reviews.show', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', Review::STATUSES),
            'admin_reply' => 'nullable|string',
        ]);

        $validated['reviewed_at'] = now();
        $review->update($validated);

        return redirect()->back()->with('success', 'Cập nhật đánh giá thành công');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect('/admin/reviews')->with('success', 'Xóa đánh giá thành công');
    }
}

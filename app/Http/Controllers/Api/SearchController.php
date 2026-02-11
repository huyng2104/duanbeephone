<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SearchLog;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'query' => 'required|string|max:191',
            'results_count' => 'nullable|integer|min:0',
        ]);

        $query = trim($data['query']);
        if ($query === '') {
            return response()->json(['message' => 'Từ khóa không hợp lệ.'], 422);
        }

        SearchLog::create([
            'user_id' => $request->user()?->id,
            'query' => $query,
            'results_count' => $data['results_count'] ?? 0,
        ]);

        return response()->json(['message' => 'Đã lưu lịch sử tìm kiếm.'], 201);
    }

    public function recent(Request $request)
    {
        $user = $request->user();
        $logs = SearchLog::where('user_id', $user->id)
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $unique = $logs->unique('query')->values()->take(8)->map(function ($log) {
            return [
                'query' => $log->query,
                'last_at' => $log->created_at,
            ];
        });

        return response()->json(['items' => $unique]);
    }

    public function recommendations(Request $request)
    {
        $limit = (int) $request->input('limit', 8);
        $limit = max(1, min($limit, 20));

        $keywords = [];
        if ($request->filled('keyword')) {
            $keywords[] = trim((string) $request->input('keyword'));
        }

        $categoryIds = [];
        if ($request->filled('category_ids')) {
            $raw = $request->input('category_ids');
            $categoryIds = is_array($raw) ? $raw : array_filter(explode(',', (string) $raw));
        }

        $user = $request->user();
        if ($user) {
            $recentLogs = SearchLog::where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(10)
                ->get();

            foreach ($recentLogs as $log) {
                $keywords[] = $log->query;
            }

            $orders = Order::with('items.product.categories')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->limit(5)
                ->get();

            foreach ($orders as $order) {
                foreach ($order->items as $item) {
                    foreach (($item->product?->categories ?? []) as $cat) {
                        $categoryIds[] = $cat->id;
                    }
                }
            }
        }

        $keywords = collect($keywords)
            ->map(fn($kw) => trim((string) $kw))
            ->filter(fn($kw) => $kw !== '')
            ->flatMap(fn($kw) => preg_split('/\s+/', $kw))
            ->filter(fn($kw) => mb_strlen($kw) >= 2)
            ->unique()
            ->values()
            ->all();

        $categoryIds = collect($categoryIds)
            ->filter()
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        $query = Product::query()->with(['brand', 'categories', 'media', 'promotions'])
            ->withAvg('reviews', 'rating');

        if (!empty($keywords) || !empty($categoryIds)) {
            $query->where(function ($q) use ($keywords, $categoryIds) {
                foreach ($keywords as $kw) {
                    $q->orWhere('name', 'like', "%{$kw}%")
                        ->orWhere('description', 'like', "%{$kw}%");
                }

                if (!empty($categoryIds)) {
                    $q->orWhereHas('categories', function ($sub) use ($categoryIds) {
                        $sub->whereIn('categories.id', $categoryIds);
                    });
                }
            });
        }

        $query->orderByDesc('is_bestseller')->orderByDesc('created_at');

        return response()->json($query->limit($limit)->get());
    }
}

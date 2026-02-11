<?php

namespace App\Http\Controllers\Admin;

use App\Models\SearchLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchLogController extends Controller
{
    public function index()
    {
        $searchLogs = SearchLog::with('user')->orderByDesc('id')->paginate(15);
        $topKeywords = SearchLog::selectRaw('query, COUNT(*) as total')
            ->groupBy('query')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        return view('admin.search-logs.index', compact('searchLogs', 'topKeywords'));
    }

    public function show(SearchLog $searchLog)
    {
        $searchLog->load('user');
        return view('admin.search-logs.show', compact('searchLog'));
    }

    public function destroy(SearchLog $searchLog)
    {
        $searchLog->delete();
        return redirect('/admin/search-logs')->with('success', 'Xóa lịch sử tìm kiếm thành công');
    }
}

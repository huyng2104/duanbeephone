<?php

namespace App\Http\Controllers\Admin;

use App\Models\ArticleCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArticleCategoryController extends Controller
{
    public function index()
    {
        $categories = ArticleCategory::orderBy('name')->paginate(15);
        return view('admin.article-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.article-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'required|string|unique:article_categories',
            'description' => 'nullable|string',
        ]);

        ArticleCategory::create($validated);
        return redirect('/admin/article-categories')->with('success', 'Tạo danh mục bài viết thành công');
    }

    public function edit(ArticleCategory $articleCategory)
    {
        return view('admin.article-categories.edit', ['category' => $articleCategory]);
    }

    public function update(Request $request, ArticleCategory $articleCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'slug' => 'required|string|unique:article_categories,slug,' . $articleCategory->id,
            'description' => 'nullable|string',
        ]);

        $articleCategory->update($validated);
        return redirect('/admin/article-categories')->with('success', 'Cập nhật danh mục bài viết thành công');
    }

    public function destroy(ArticleCategory $articleCategory)
    {
        $articleCategory->delete();
        return redirect('/admin/article-categories')->with('success', 'Xóa danh mục bài viết thành công');
    }
}

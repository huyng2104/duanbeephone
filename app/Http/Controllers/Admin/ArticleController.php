<?php

namespace App\Http\Controllers\Admin;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with(['author', 'category'])->orderByDesc('id')->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        $categories = ArticleCategory::orderBy('name')->get();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'slug' => 'required|string|unique:articles',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'category_id' => 'nullable|exists:article_categories,id',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:4096',
        ]);

        $validated['author_id'] = session('admin_id');
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        Article::create($validated);
        return redirect('/admin/articles')->with('success', 'Tạo bài viết thành công');
    }

    public function edit(Article $article)
    {
        $categories = ArticleCategory::orderBy('name')->get();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'slug' => 'required|string|unique:articles,slug,' . $article->id,
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'category_id' => 'nullable|exists:article_categories,id',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:4096',
        ]);

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        if ($request->hasFile('image')) {
            if (!empty($article->image)) {
                $oldPath = ltrim(str_replace('/storage/', '', $article->image), '/');
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('articles', 'public');
            $validated['image'] = '/storage/' . $path;
        }

        $article->update($validated);
        return redirect('/admin/articles')->with('success', 'Cập nhật bài viết thành công');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return redirect('/admin/articles')->with('success', 'Xóa bài viết thành công');
    }
}

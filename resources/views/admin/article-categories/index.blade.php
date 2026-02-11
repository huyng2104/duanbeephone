@extends('admin.layout')

@section('title', 'Danh mục blog')
@section('subtitle', 'Quản lý danh mục bài viết')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Danh sách danh mục blog</h5>
    <a href="/admin/article-categories/create" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-lg"></i> Thêm mới
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Slug</th>
                <th>Mô tả</th>
                <th class="text-end">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>#{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td><code>{{ $category->slug }}</code></td>
                <td>{{ Str::limit($category->description, 60) }}</td>
                <td class="text-end">
                    <a href="/admin/article-categories/{{ $category->id }}/edit" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="/admin/article-categories/{{ $category->id }}" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Chắc chắn xóa?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $categories->links() }}
@endsection
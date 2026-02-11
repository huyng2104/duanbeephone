@extends('admin.layout')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<div class="mb-4">
    <a href="/admin/articles" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card-ghost">
            <form method="POST" action="/admin/articles/{{ $article->id }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ $article->title }}" required>
                    @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" class="form-control @error('slug') is-invalid @enderror" name="slug" value="{{ $article->slug }}" required>
                    @error('slug') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Danh mục blog</label>
                    <select class="form-control @error('category_id') is-invalid @enderror" name="category_id">
                        <option value="">-- Không chọn --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nội dung</label>
                    <textarea class="form-control @error('content') is-invalid @enderror" name="content" rows="10">{{ $article->content }}</textarea>
                    @error('content') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh đại diện</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                    @error('image') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    @if(!empty($article->image))
                    <div class="mt-2">
                        <img src="{{ $article->image }}" alt="{{ $article->title }}" style="max-height: 180px; border-radius: 12px;">
                    </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                        <option value="draft" {{ $article->status === 'draft' ? 'selected' : '' }}>Nháp</option>
                        <option value="published" {{ $article->status === 'published' ? 'selected' : '' }}>Xuất bản</option>
                        <option value="archived" {{ $article->status === 'archived' ? 'selected' : '' }}>Lưu trữ</option>
                    </select>
                    @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3 form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ old('is_active', $article->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label">Bật hiển thị</label>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
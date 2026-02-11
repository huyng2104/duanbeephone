@extends('admin.layout')

@section('title', 'Chỉnh sửa banner')

@section('content')
<div class="mb-4">
    <a href="/admin/banners" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/banners/{{ $banner->id }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ $banner->title }}" required>
                    @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh banner</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*" id="bannerImageInput">
                    @error('image') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    @if(!empty($banner->image_url))
                    <div class="mt-2">
                        <img id="bannerImagePreview" src="{{ $banner->image_url }}" data-original="{{ $banner->image_url }}" alt="{{ $banner->title }}" style="max-height: 180px; border-radius: 12px;">
                    </div>
                    @else
                    <div class="mt-2 d-none" id="bannerImagePreviewWrap">
                        <img id="bannerImagePreview" alt="Preview" style="max-height: 180px; border-radius: 12px;">
                    </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Liên kết (Link)</label>
                    <input type="url" class="form-control @error('link') is-invalid @enderror" name="link" value="{{ $banner->link }}">
                    @error('link') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Vị trí</label>
                    <select class="form-control @error('position') is-invalid @enderror" name="position" required>
                        <option value="home" {{ $banner->position === 'home' ? 'selected' : '' }}>Trang chủ</option>
                        <option value="category" {{ $banner->position === 'category' ? 'selected' : '' }}>Danh mục</option>
                        <option value="product" {{ $banner->position === 'product' ? 'selected' : '' }}>Sản phẩm</option>
                    </select>
                    @error('position') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="active" value="1" id="active" {{ $banner->active ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">
                            Kích hoạt
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const input = document.getElementById('bannerImageInput')
        const img = document.getElementById('bannerImagePreview')
        if (!input || !img) return
        const wrap = document.getElementById('bannerImagePreviewWrap')
        input.addEventListener('change', function(event) {
            const file = event.target.files && event.target.files[0]
            if (!file) {
                if (wrap) {
                    wrap.classList.add('d-none')
                }
                img.src = img.dataset.original || img.src || ''
                return
            }
            img.src = URL.createObjectURL(file)
            if (wrap) {
                wrap.classList.remove('d-none')
            }
        })
    })()
</script>
@endpush
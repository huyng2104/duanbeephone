@extends('admin.layout')

@section('title', 'Thêm banner')

@section('content')
<div class="mb-4">
    <a href="/admin/banners" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/banners" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" required>
                    @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ảnh banner</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*" required id="bannerImageInput">
                    @error('image') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    <div class="mt-2 d-none" id="bannerImagePreviewWrap">
                        <img id="bannerImagePreview" alt="Preview" style="max-height: 180px; border-radius: 12px;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Liên kết (Link)</label>
                    <input type="url" class="form-control @error('link') is-invalid @enderror" name="link" value="{{ old('link') }}">
                    @error('link') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Vị trí</label>
                    <select class="form-control @error('position') is-invalid @enderror" name="position" required>
                        <option value="home">Trang chủ</option>
                        <option value="category">Danh mục</option>
                        <option value="product">Sản phẩm</option>
                    </select>
                    @error('position') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="active" value="1" id="active" checked>
                        <label class="form-check-label" for="active">
                            Kích hoạt
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Tạo banner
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
        const wrap = document.getElementById('bannerImagePreviewWrap')
        const img = document.getElementById('bannerImagePreview')
        if (!input || !wrap || !img) return
        input.addEventListener('change', function(event) {
            const file = event.target.files && event.target.files[0]
            if (!file) {
                wrap.classList.add('d-none')
                img.src = ''
                return
            }
            img.src = URL.createObjectURL(file)
            wrap.classList.remove('d-none')
        })
    })()
</script>
@endpush
@extends('admin.layout')

@section('title', 'Tạo thuộc tính')

@section('content')
<div class="mb-4">
    <a href="/admin/product-attributes" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-left"></i> Quay lại</a>
</div>

<div class="card-ghost">
    <form method="POST" action="/admin/product-attributes">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tên thuộc tính</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug (tùy chọn)</label>
            <input type="text" name="slug" class="form-control">
        </div>
        <button class="btn btn-primary">Tạo</button>
    </form>
</div>
@endsection
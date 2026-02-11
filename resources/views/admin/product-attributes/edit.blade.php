@extends('admin.layout')

@section('title', 'Chỉnh sửa thuộc tính')

@section('content')
<div class="mb-4">
    <a href="/admin/product-attributes" class="btn btn-sm btn-outline-secondary"><i class="bi bi-chevron-left"></i> Quay lại</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/product-attributes/{{ $attribute->id }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Tên thuộc tính</label>
                    <input type="text" name="name" class="form-control" value="{{ $attribute->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" name="slug" class="form-control" value="{{ $attribute->slug }}">
                </div>
                <button class="btn btn-primary">Lưu</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-ghost">
            <h6>Giá trị</h6>
            <form method="POST" action="/admin/product-attributes/{{ $attribute->id }}/values">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Thêm giá trị</label>
                    <input type="text" name="value" class="form-control" placeholder="Ví dụ: Đỏ, M, Vải cotton" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta (JSON hoặc mô tả)</label>
                    <input type="text" name="meta" class="form-control">
                </div>
                <button class="btn btn-sm btn-primary">Thêm giá trị</button>
            </form>

            <hr>
            <div class="mt-3">
                @forelse($attribute->values as $v)
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <strong>{{ $v->value }}</strong>
                        <div class="small text-muted">{{ $v->meta }}</div>
                    </div>
                    <div>
                        <form method="POST" action="/admin/product-attributes/{{ $attribute->id }}/values/{{ $v->id }}" style="display:inline">
                            @csrf
                            @method('PUT')
                            <input type="text" name="value" value="{{ $v->value }}" class="form-control form-control-sm d-inline-block" style="width:180px">
                            <input type="text" name="meta" value="{{ $v->meta }}" class="form-control form-control-sm d-inline-block" style="width:160px">
                            <button class="btn btn-sm btn-outline-success">Lưu</button>
                        </form>
                        <form method="POST" action="/admin/product-attributes/{{ $attribute->id }}/values/{{ $v->id }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa giá trị?')">Xóa</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-muted">Chưa có giá trị</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
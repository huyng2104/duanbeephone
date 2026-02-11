@extends('admin.layout')

@section('title', 'Thuộc tính sản phẩm')
@section('subtitle', 'Danh sách thuộc tính (màu, size, chất liệu...)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0">Thuộc tính</h5>
    <a href="/admin/product-attributes/create" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg"></i> Thêm thuộc tính</a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Số giá trị</th>
                <th class="text-end">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attributes as $attr)
            <tr>
                <td>#{{ $attr->id }}</td>
                <td>{{ $attr->name }}</td>
                <td>{{ $attr->values_count }}</td>
                <td class="text-end">
                    <a href="/admin/product-attributes/{{ $attr->id }}/edit" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <form method="POST" action="/admin/product-attributes/{{ $attr->id }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Chắc chắn xóa thuộc tính này?')"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">Chưa có thuộc tính</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $attributes->links() }}
@endsection
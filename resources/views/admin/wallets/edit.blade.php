@extends('admin.layout')

@section('title', 'Cập nhật ví tiền')

@section('content')
<div class="mb-4">
    <a href="/admin/wallets" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/wallets/{{ $wallet->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Khách hàng</label>
                    <input type="text" class="form-control" value="{{ $wallet->user->name }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số dư (đ)</label>
                    <input type="number" class="form-control @error('balance') is-invalid @enderror" name="balance" value="{{ $wallet->balance }}" step="0.01" required>
                    @error('balance') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
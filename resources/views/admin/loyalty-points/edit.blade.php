@extends('admin.layout')

@section('title', 'Chỉnh sửa điểm thưởng')

@section('content')
<div class="mb-4">
    <a href="/admin/loyalty-points" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/loyalty-points/{{ $loyaltyPoint->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Số điểm</label>
                    <input type="number" class="form-control @error('points') is-invalid @enderror" name="points" value="{{ $loyaltyPoint->points }}" min="1" required>
                    @error('points') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lý do</label>
                    <textarea class="form-control @error('reason') is-invalid @enderror" name="reason" rows="3">{{ $loyaltyPoint->reason }}</textarea>
                    @error('reason') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
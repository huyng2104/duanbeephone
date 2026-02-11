@extends('admin.layout')

@section('title', 'Chỉnh sửa yêu cầu hỗ trợ')

@section('content')
<div class="mb-4">
    <a href="/admin/tickets" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card-ghost">
            <form method="POST" action="/admin/tickets/{{ $ticket->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Trạng thái</label>
                    <select class="form-control @error('status') is-invalid @enderror" name="status" required>
                        @foreach($statuses as $status)
                        <option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                        @endforeach
                    </select>
                    @error('status') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ưu tiên</label>
                    <select class="form-control @error('priority') is-invalid @enderror" name="priority" required>
                        @foreach($priorities as $priority)
                        <option value="{{ $priority }}" {{ $ticket->priority === $priority ? 'selected' : '' }}>
                            {{ ucfirst($priority) }}
                        </option>
                        @endforeach
                    </select>
                    @error('priority') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phản hồi khách hàng</label>
                    <textarea class="form-control @error('admin_reply') is-invalid @enderror" name="admin_reply" rows="4">{{ old('admin_reply', $ticket->admin_reply) }}</textarea>
                    @error('admin_reply') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Chuyển tiếp cho CSKH</label>
                    <input type="text" class="form-control @error('forwarded_to') is-invalid @enderror" name="forwarded_to" value="{{ old('forwarded_to', $ticket->forwarded_to) }}" placeholder="Email hoặc tên nhân viên">
                    @error('forwarded_to') <span class="invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
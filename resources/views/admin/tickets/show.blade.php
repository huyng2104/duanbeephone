@extends('admin.layout')

@section('title', 'Chi tiết yêu cầu hỗ trợ')

@section('content')
<div class="mb-4">
    <a href="/admin/tickets" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-chevron-left"></i> Quay lại
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card-ghost mb-3">
            <h6 class="mb-3">Thông tin yêu cầu</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>ID</strong></td>
                    <td>#{{ $ticket->id }}</td>
                </tr>
                <tr>
                    <td><strong>Khách hàng</strong></td>
                    <td>{{ $ticket->user->name }} ({{ $ticket->user->email }})</td>
                </tr>
                <tr>
                    <td><strong>Chủ đề</strong></td>
                    <td>{{ $ticket->subject }}</td>
                </tr>
                <tr>
                    <td><strong>Ưu tiên</strong></td>
                    <td>
                        @if($ticket->priority === 'urgent')
                        <span class="badge bg-danger">Khẩn cấp</span>
                        @elseif($ticket->priority === 'high')
                        <span class="badge bg-warning">Cao</span>
                        @else
                        <span class="badge bg-secondary">Bình thường</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td><strong>Trạng thái</strong></td>
                    <td><span class="badge bg-info">{{ $ticket->status }}</span></td>
                </tr>
                <tr>
                    <td><strong>Phản hồi</strong></td>
                    <td>{{ $ticket->admin_reply ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Chuyển tiếp</strong></td>
                    <td>{{ $ticket->forwarded_to ?? '-' }}</td>
                </tr>
                <tr>
                    <td><strong>Hài lòng</strong></td>
                    <td>{{ $ticket->satisfaction_rating ? ($ticket->satisfaction_rating . '/5') : '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="card-ghost">
            <h6 class="mb-3">Nội dung</h6>
            <p>{{ $ticket->message }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-ghost">
            <a href="/admin/tickets/{{ $ticket->id }}/edit" class="btn btn-primary w-100 mb-2">
                <i class="bi bi-pencil"></i> Chỉnh sửa
            </a>
            <form method="POST" action="/admin/tickets/{{ $ticket->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Chắc chắn xóa?')">
                    <i class="bi bi-trash"></i> Xóa
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
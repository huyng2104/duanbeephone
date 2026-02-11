@if(isset($product) && $product->media->count())
<div class="mt-3">
    @foreach($product->media as $media)
    <div class="d-flex align-items-center mb-2">
        <div style="width:64px;height:48px;overflow:hidden;margin-right:8px">
            <img src="{{ asset('storage/' . $media->path) }}" style="width:100%;height:100%;object-fit:cover">
        </div>
        <div class="flex-grow-1">
            <small>{{ $media->type }}</small>
            @if(!empty($media->is_primary)) <span class="badge bg-success">Ảnh chính</span> @endif
        </div>
        <div>
            <form action="/admin/products/media/{{ $media->id }}/set-primary" method="POST" style="display:inline">
                @csrf
                <button class="btn btn-sm btn-outline-secondary">Đặt làm chính</button>
            </form>
            <form action="/admin/products/media/{{ $media->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Xóa</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-muted">Chưa có media</div>
@endif
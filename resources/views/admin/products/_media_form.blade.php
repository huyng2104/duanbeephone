<form method="POST" action="/admin/products/{{ $product->id }}/media" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">Tải ảnh / video</label>
        <input type="file" name="file" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-sm btn-primary">Tải lên</button>
</form>
@extends('layouts.master')

@section('title', 'Thêm Sản Phẩm')

@section('content')
<div class="d-flex align-items-center mb-4 gap-3">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2"></i>Thêm Sản Phẩm Mới</h4>
</div>

<div class="card p-4" style="max-width: 700px;">
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Tên Sản Phẩm <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}" placeholder="Nhập tên sản phẩm..." required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Giá (đ) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                       value="{{ old('price') }}" placeholder="0" min="0" step="1000" required>
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Số Lượng <span class="text-danger">*</span></label>
                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', 0) }}" min="0" required>
                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Danh Mục <span class="text-danger">*</span></label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">-- Chọn danh mục --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Ảnh Sản Phẩm</label>
            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                   accept="image/*" id="imageInput">
            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="mt-2">
                <img id="imagePreview" src="#" class="rounded d-none" width="120" height="120" style="object-fit:cover;">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Mô Tả</label>
            <textarea name="description" rows="3" class="form-control"
                      placeholder="Mô tả sản phẩm...">{{ old('description') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-circle me-1"></i>Lưu Sản Phẩm
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Hủy</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Preview ảnh trước khi upload
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const file = e.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush
@endsection

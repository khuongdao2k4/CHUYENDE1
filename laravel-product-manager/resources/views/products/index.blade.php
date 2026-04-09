@extends('layouts.master')

@section('title', 'Danh Sách Sản Phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-box me-2"></i>Danh Sách Sản Phẩm</h4>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Thêm Sản Phẩm
    </a>
</div>

{{-- Tìm kiếm & Sắp xếp --}}
<div class="card p-3 mb-4">
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label text-muted small">Tìm kiếm theo tên</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control"
                       placeholder="Nhập tên sản phẩm..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3">
            <label class="form-label text-muted small">Sắp xếp theo giá</label>
            <select name="sort" class="form-select">
                <option value="">-- Mặc định --</option>
                <option value="price_asc"  {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>Giá tăng dần</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-funnel me-1"></i>Lọc
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                <i class="bi bi-x-circle me-1"></i>Xóa
            </a>
        </div>
    </form>
</div>

{{-- Bảng sản phẩm --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="60">STT</th>
                    <th width="70">Ảnh</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Danh Mục</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th width="150">Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="text-muted">{{ $products->firstItem() + $loop->index }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 width="55" height="55" class="rounded object-fit-cover" alt="{{ $product->name }}">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="width:55px;height:55px">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $product->name }}</td>
                    <td>
                        {{-- Hiển thị tên danh mục qua quan hệ: $product->category->name --}}
                        <span class="badge bg-secondary">{{ $product->category->name }}</span>
                    </td>
                    <td>
                        <span class="badge-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                    </td>
                    <td>
                        <span class="{{ $product->quantity > 0 ? 'text-success' : 'text-danger' }} fw-semibold">
                            {{ $product->quantity }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        {{-- Xác nhận trước khi xóa --}}
                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Không tìm thấy sản phẩm nào
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="d-flex justify-content-between align-items-center p-3 border-top">
        <div class="text-muted small">
            Hiển thị {{ $products->firstItem() }}–{{ $products->lastItem() }} / {{ $products->total() }} sản phẩm
        </div>
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection

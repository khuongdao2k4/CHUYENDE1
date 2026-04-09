@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<h4 class="mb-4 fw-bold"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>

{{-- Thống kê --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="display-4 fw-bold text-primary">{{ $totalProducts }}</div>
            <div class="text-muted mt-1"><i class="bi bi-box me-1"></i>Tổng Sản Phẩm</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="display-4 fw-bold text-success">{{ $totalCategories }}</div>
            <div class="text-muted mt-1"><i class="bi bi-tags me-1"></i>Tổng Danh Mục</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-4">
            <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg mt-2">
                <i class="bi bi-plus-circle me-2"></i>Thêm Sản Phẩm
            </a>
        </div>
    </div>
</div>

{{-- 5 sản phẩm mới nhất --}}
<div class="card p-4">
    <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2"></i>5 Sản Phẩm Mới Nhất</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên Sản Phẩm</th>
                    <th>Danh Mục</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Ngày Thêm</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestProducts as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 width="50" height="50" class="rounded object-fit-cover" alt="{{ $product->name }}">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width:50px;height:50px">
                                <i class="bi bi-image text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $product->name }}</td>
                    <td>
                        <span class="badge bg-secondary">{{ $product->category->name }}</span>
                    </td>
                    <td>
                        <span class="badge-price">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                    </td>
                    <td>{{ $product->quantity }}</td>
                    <td class="text-muted small">{{ $product->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Chưa có sản phẩm nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

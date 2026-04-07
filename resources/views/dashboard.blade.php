@extends('layouts.master')

@section('title', 'Bảng Điều Khiển')
@section('eyebrow', 'Tổng quan')
@section('page_title', 'Bảng điều khiển quản lý')

@section('page_actions')
    <a href="{{ route('employees.create') }}" class="btn btn-brand">+ Thêm nhân viên</a>
@endsection

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-4">
            <div class="metric-card">
                <p class="metric-label">Tổng nhân viên</p>
                <h3 class="metric-value">{{ $totalEmp }}</h3>
                <p class="text-muted mb-0">Tổng nhân sự hiện có trong hệ thống.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="metric-card">
                <p class="metric-label">Tổng phòng ban</p>
                <h3 class="metric-value">{{ $totalDep }}</h3>
                <p class="text-muted mb-0">Số phòng ban đã được khai báo.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="metric-card">
                <p class="metric-label">Nhân viên / Phòng ban</p>
                <h3 class="metric-value">
                    {{ $totalDep > 0 ? number_format($totalEmp / $totalDep, 1) : '0.0' }}
                </h3>
                <p class="text-muted mb-0">Mật độ nhân sự trung bình theo phòng ban.</p>
            </div>
        </div>
    </div>

    <div class="surface-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h3 class="h5 mb-0">5 nhân viên mới nhất</h3>
            <a href="{{ route('employees.index') }}" class="btn btn-sm btn-light-border">Mở danh sách đầy đủ</a>
        </div>

        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                <tr>
                    <th style="width: 80px;">#</th>
                    <th>Nhân viên</th>
                    <th>Email</th>
                    <th>Chức vụ</th>
                    <th>Phòng ban</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($newEmp as $index => $e)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $e->name }}</td>
                        <td>{{ $e->email }}</td>
                        <td>{{ $e->position }}</td>
                        <td>{{ $e->department->name ?? 'Chưa có' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Không có dữ liệu</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

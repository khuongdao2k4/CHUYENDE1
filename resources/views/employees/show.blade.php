@extends('layouts.master')

@section('title', 'Chi Tiết Nhân Viên')
@section('eyebrow', 'Nhân viên')
@section('page_title', 'Thông tin nhân viên')

@section('page_actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-brand">Chỉnh sửa</a>
    <a href="{{ route('employees.index') }}" class="btn btn-light-border">Danh sách</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="surface-card p-4 p-md-5">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h3 class="h4 fw-bold mb-1">{{ $employee->name }}</h3>
                        <p class="mb-0 text-muted">Hồ sơ nhân viên #{{ $employee->id }}</p>
                    </div>
                    <span class="badge-soft">{{ $employee->position }}</span>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="surface-card p-3 h-100">
                            <p class="metric-label">Email</p>
                            <p class="mb-0 fw-semibold">{{ $employee->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="surface-card p-3 h-100">
                            <p class="metric-label">Phòng ban</p>
                            <p class="mb-0 fw-semibold">{{ $employee->department->name ?? 'Chưa có' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="surface-card p-3 h-100">
                            <p class="metric-label">Ngày tạo</p>
                            <p class="mb-0 fw-semibold">{{ $employee->created_at?->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="surface-card p-3 h-100">
                            <p class="metric-label">Cập nhật lần cuối</p>
                            <p class="mb-0 fw-semibold">{{ $employee->updated_at?->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

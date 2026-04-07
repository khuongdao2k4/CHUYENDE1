@extends('layouts.master')

@section('title', 'Danh Sách Nhân Viên')
@section('eyebrow', 'Nhân viên')
@section('page_title', 'Danh sách nhân viên')

@section('page_actions')
    <a href="{{ route('employees.create') }}" class="btn btn-brand">+ Tạo nhân viên</a>
@endsection

@section('content')
    <div class="surface-card p-3 p-md-4 mb-3">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 g-md-3 align-items-end">
            <div class="col-md-9">
                <label for="q" class="form-label small text-muted fw-semibold mb-1">Tìm kiếm</label>
                <input
                    id="q"
                    type="text"
                    name="q"
                    value="{{ $keyword }}"
                    class="form-control"
                    placeholder="Tên, email, chức vụ, phòng ban..."
                >
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-light-border">Lọc dữ liệu</button>
            </div>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge-soft">Tổng: {{ $employees->total() }}</span>
        <span class="badge-soft">Trang: {{ $employees->currentPage() }}/{{ $employees->lastPage() }}</span>
        @if ($keyword !== '')
            <span class="badge-soft">Từ khóa: "{{ $keyword }}"</span>
        @endif
    </div>

    <div class="surface-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                <tr>
                    <th style="width: 80px;">STT</th>
                    <th style="min-width: 220px;">Nhân viên</th>
                    <th style="min-width: 210px;">Email</th>
                    <th style="min-width: 140px;">Chức vụ</th>
                    <th style="min-width: 180px;">Phòng ban</th>
                    <th style="min-width: 180px;">Thao tác</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($employees as $emp)
                    <tr>
                        <td>{{ ($employees->firstItem() ?? 0) + $loop->index }}</td>
                        <td class="fw-semibold">{{ $emp->name }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->position }}</td>
                        <td>{{ $emp->department->name ?? 'Chưa có' }}</td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-light-border">Xem</a>
                                <a href="{{ route('employees.edit', $emp) }}" class="btn btn-sm btn-light-border">Sửa</a>
                                <form action="{{ route('employees.destroy', $emp) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa nhân viên này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Không có dữ liệu</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3 border-top">
            {{ $employees->links() }}
        </div>
    </div>
@endsection

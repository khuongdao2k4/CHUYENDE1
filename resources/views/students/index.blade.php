@extends('layouts.app')

@section('title', 'Danh sách nhân viên')

@section('header_actions')
    <a class="btn btn-light" href="{{ route('students.create') }}">Thêm nhân viên</a>
@endsection

@section('content')
    <section class="shell-card p-3 p-md-4 mb-4">
        <form action="{{ route('students.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label for="q" class="form-label fw-semibold">Tìm kiếm theo tên hoặc phòng ban</label>
                <input
                    id="q"
                    type="text"
                    name="q"
                    class="form-control form-control-lg"
                    placeholder="Ví dụ: Nguyễn, Kế toán, Nhân sự"
                    value="{{ $keyword }}"
                >
            </div>
            <div class="col-md-4 d-grid d-md-flex justify-content-md-end gap-2">
                <button type="submit" class="btn btn-brand px-4">Tìm kiếm</button>
                <a href="{{ route('students.index') }}" class="btn btn-light border px-4">Xóa lọc</a>
            </div>
        </form>
    </section>

    <section class="shell-card overflow-hidden">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 px-3 px-md-4 py-3 border-bottom bg-white">
            <div class="fw-semibold">
                Tổng: {{ $students->total() }} nhân viên
            </div>
            @if ($keyword !== '')
                <small class="text-secondary">Đang lọc với từ khóa: "{{ $keyword }}"</small>
            @endif
        </div>

        <div class="table-responsive">
            <table class="employee-table table table-hover align-middle mb-0">
                <colgroup>
                    <col style="width: 80px;">
                    <col>
                    <col style="width: 220px;">
                    <col style="width: 190px;">
                    <col style="width: 180px;">
                </colgroup>
                <thead class="table-light">
                <tr>
                    <th class="text-center">STT</th>
                    <th>Họ và tên</th>
                    <th>Phòng ban</th>
                    <th class="text-center">Ngày tạo</th>
                    <th class="text-center">Hành động</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td class="text-center">{{ ($students->firstItem() ?? 0) + $loop->index }}</td>
                        <td class="fw-semibold">{{ $student->name }}</td>
                        <td>{{ $student->major }}</td>
                        <td class="text-center text-nowrap">{{ $student->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center flex-nowrap gap-2">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('students.edit', $student) }}">Sửa</a>
                                <form class="m-0" action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa nhân viên này?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary">Không có nhân viên phù hợp.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="p-3 border-top bg-white d-flex justify-content-center">
                {{ $students->links() }}
            </div>
        @endif
    </section>
@endsection

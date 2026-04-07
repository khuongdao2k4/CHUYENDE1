@extends('layouts.app')

@section('title', 'Danh sách lịch hẹn')

@section('content')
    @php
        $statusBadge = [
            'booked' => 'bg-success',
            'canceled' => 'bg-secondary',
        ];
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Danh sách lịch hẹn</h1>
        <a href="{{ route('appointments.create') }}" class="btn btn-info text-white">Đặt lịch</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('appointments.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Lọc theo ngày</label>
                    <input type="date" name="date" value="{{ $date }}" class="form-control">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-info">Lọc</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Khách hàng</th>
                    <th>Ngày</th>
                    <th>Giờ</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($appointments as $appointment)
                    <tr>
                        <td>{{ ($appointments->firstItem() ?? 0) + $loop->index }}</td>
                        <td>{{ $appointment->customer->name }}</td>
                        <td>{{ $appointment->appointment_date?->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }}</td>
                        <td>
                            <span class="badge {{ $statusBadge[$appointment->status] ?? 'bg-dark' }}">
                                {{ strtoupper($appointment->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($appointment->status === 'booked')
                                <form action="{{ route('appointments.cancel', $appointment) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn hủy lịch này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-danger">Hủy lịch</button>
                                </form>
                            @else
                                <span class="text-muted">Đã hủy</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">Chưa có lịch hẹn nào.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($appointments->hasPages())
            <div class="card-footer">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
@endsection

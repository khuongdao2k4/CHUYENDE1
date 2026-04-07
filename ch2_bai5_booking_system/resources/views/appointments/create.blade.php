@extends('layouts.app')

@section('title', 'Đặt lịch mới')

@section('content')
    <div class="card">
        <div class="card-header">Đặt lịch hẹn</div>
        <div class="card-body">
            <form action="{{ route('appointments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tên khách hàng</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control @error('customer_name') is-invalid @enderror" placeholder="Ví dụ: Nguyễn Văn A">
                    @error('customer_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ngày đặt</label>
                        <input type="date" name="appointment_date" value="{{ old('appointment_date') }}" class="form-control @error('appointment_date') is-invalid @enderror">
                        @error('appointment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Giờ đặt</label>
                        <input type="time" name="appointment_time" value="{{ old('appointment_time') }}" class="form-control @error('appointment_time') is-invalid @enderror">
                        @error('appointment_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="alert alert-info">
                    Lưu ý: hệ thống không cho đặt trùng giờ và không cho đặt lịch trong quá khứ.
                </div>

                <button class="btn btn-info text-white" type="submit">Xác nhận đặt lịch</button>
                <a class="btn btn-secondary" href="{{ route('appointments.index') }}">Quay lại</a>
            </form>
        </div>
    </div>
@endsection

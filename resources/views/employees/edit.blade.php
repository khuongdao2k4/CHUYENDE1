@extends('layouts.master')

@section('title', 'Cập Nhật Nhân Viên')
@section('eyebrow', 'Nhân viên')
@section('page_title', 'Cập nhật nhân viên')

@section('page_actions')
    <a href="{{ route('employees.show', $employee) }}" class="btn btn-light-border">Chi tiết</a>
    <a href="{{ route('employees.index') }}" class="btn btn-light-border">Danh sách</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="surface-card p-4 p-md-5">
                <h3 class="h5 fw-bold mb-2">Nhân viên #{{ $employee->id }}</h3>
                <p class="text-muted mb-4">Điều chỉnh thông tin nhân viên, sau đó bấm cập nhật.</p>

                <form method="POST" action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')
                    @include('employees._form', [
                        'employee' => $employee,
                        'submitLabel' => 'Cập nhật',
                    ])
                </form>
            </div>
        </div>
    </div>
@endsection

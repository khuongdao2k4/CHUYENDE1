@extends('layouts.master')

@section('title', 'Tạo Nhân Viên')
@section('eyebrow', 'Nhân viên')
@section('page_title', 'Tạo nhân viên mới')

@section('page_actions')
    <a href="{{ route('employees.index') }}" class="btn btn-light-border">Danh sách</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="surface-card p-4 p-md-5">
                <h3 class="h5 fw-bold mb-2">Thông tin nhân viên</h3>
                <p class="text-muted mb-4">Nhập đầy đủ thông tin để tạo hồ sơ nhân viên.</p>

                <form method="POST" action="{{ route('employees.store') }}">
                    @csrf
                    @include('employees._form', ['submitLabel' => 'Tạo nhân viên'])
                </form>
            </div>
        </div>
    </div>
@endsection

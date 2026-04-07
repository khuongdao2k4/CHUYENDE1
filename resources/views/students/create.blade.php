@extends('layouts.app')

@section('title', 'Thêm nhân viên')

@section('header_actions')
    <a class="btn btn-light" href="{{ route('students.index') }}">Danh sách nhân viên</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-7">
            <section class="shell-card p-4 p-md-5">
                <h2 class="h4 mb-2">Thêm nhân viên mới</h2>
                <p class="text-secondary mb-4">Nhập đầy đủ thông tin để lưu vào hệ thống.</p>

                <form action="{{ route('students.store') }}" method="POST">
                    @csrf
                    @include('students._form', ['submitLabel' => 'Lưu nhân viên'])
                </form>
            </section>
        </div>
    </div>
@endsection

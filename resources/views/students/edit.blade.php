@extends('layouts.app')

@section('title', 'Sửa nhân viên')

@section('header_actions')
    <a class="btn btn-light" href="{{ route('students.index') }}">Danh sách nhân viên</a>
    <a class="btn btn-outline-light" href="{{ route('students.create') }}">Thêm mới</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-7">
            <section class="shell-card p-4 p-md-5">
                <h2 class="h4 mb-2">Cập nhật nhân viên #{{ $student->id }}</h2>
                <p class="text-secondary mb-4">Chỉnh sửa thông tin rồi bấm cập nhật.</p>

                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('students._form', [
                        'student' => $student,
                        'submitLabel' => 'Cập nhật',
                    ])
                </form>
            </section>
        </div>
    </div>
@endsection

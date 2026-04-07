<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Họ và tên nhân viên</label>
    <input
        type="text"
        id="name"
        name="name"
        required
        maxlength="120"
        class="form-control form-control-lg @error('name') is-invalid @enderror"
        value="{{ old('name', $student->name ?? '') }}"
        placeholder="Ví dụ: Nguyễn Văn A"
    >
    <div class="form-text">Tối thiểu 2 ký tự, chỉ dùng chữ cái và khoảng trắng.</div>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="major" class="form-label fw-semibold">Phòng ban</label>
    <input
        type="text"
        id="major"
        name="major"
        required
        maxlength="120"
        class="form-control form-control-lg @error('major') is-invalid @enderror"
        value="{{ old('major', $student->major ?? '') }}"
        placeholder="Ví dụ: Kế toán, Nhân sự, Kỹ thuật"
    >
    <div class="form-text">Tối thiểu 2 ký tự, có thể dùng chữ, số và ký tự (& - ()).</div>
    @error('major')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2">
    <button class="btn btn-brand px-4" type="submit">{{ $submitLabel ?? 'Lưu' }}</button>
    <a class="btn btn-light border px-4" href="{{ route('students.index') }}">Quay lại</a>
</div>

<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Họ tên</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $employee->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        placeholder="Nguyễn Văn A"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-semibold">Email</label>
    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email', $employee->email ?? '') }}"
        class="form-control @error('email') is-invalid @enderror"
        placeholder="name@company.com"
        required
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="position" class="form-label fw-semibold">Chức vụ</label>
    <input
        type="text"
        id="position"
        name="position"
        value="{{ old('position', $employee->position ?? '') }}"
        class="form-control @error('position') is-invalid @enderror"
        placeholder="Dev, QA, Product Owner..."
        required
    >
    @error('position')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="department_id" class="form-label fw-semibold">Phòng ban</label>
    <select
        id="department_id"
        name="department_id"
        class="form-select @error('department_id') is-invalid @enderror"
    >
        <option value="">-- Chọn phòng ban --</option>
        @foreach ($departments as $department)
            <option
                value="{{ $department->id }}"
                @selected((string) old('department_id', $employee->department_id ?? '') === (string) $department->id)
            >
                {{ $department->name }}
            </option>
        @endforeach
    </select>
    @error('department_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex flex-wrap gap-2">
    <button type="submit" class="btn btn-brand">{{ $submitLabel ?? 'Lưu' }}</button>
    <a href="{{ route('employees.index') }}" class="btn btn-light-border">Quay lại</a>
</div>

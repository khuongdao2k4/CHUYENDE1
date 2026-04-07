<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $students = Student::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('major', 'like', "%{$keyword}%");
                });
            })
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateEmployee($request);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Thêm nhân viên thành công.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $this->validateEmployee($request);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Cập nhật nhân viên thành công.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Xóa nhân viên thành công.');
    }

    private function validateEmployee(Request $request): array
    {
        return $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'min:2',
                    'max:120',
                    'regex:/^[\pL\s\.\'-]+$/u',
                ],
                'major' => [
                    'required',
                    'string',
                    'min:2',
                    'max:120',
                    'regex:/^[\pL\pN\s&\-\(\)]+$/u',
                ],
            ],
            [
                'name.required' => 'Vui lòng nhập họ và tên nhân viên.',
                'name.min' => 'Họ và tên phải có ít nhất :min ký tự.',
                'name.max' => 'Họ và tên không được vượt quá :max ký tự.',
                'name.regex' => 'Họ và tên chỉ được chứa chữ cái, khoảng trắng và dấu câu cơ bản.',
                'major.required' => 'Vui lòng nhập phòng ban.',
                'major.min' => 'Phòng ban phải có ít nhất :min ký tự.',
                'major.max' => 'Phòng ban không được vượt quá :max ký tự.',
                'major.regex' => 'Phòng ban chỉ được chứa chữ, số và ký tự (& - ()).',
            ],
            [
                'name' => 'họ và tên',
                'major' => 'phòng ban',
            ]
        );
    }
}

<?php

declare(strict_types=1);

class StudentController
{
    private Student $studentModel;
    private int $perPage = 5;

    public function __construct(Student $studentModel)
    {
        $this->studentModel = $studentModel;
    }

    public function index(array $extraData = []): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $filtered = $this->studentModel->all($keyword);
        $totalStudents = count($filtered);
        $totalPages = max(1, (int) ceil($totalStudents / $this->perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $this->perPage;
        $students = array_slice($filtered, $offset, $this->perPage);

        $data = array_merge(
            [
                'students' => $students,
                'keyword' => $keyword,
                'page' => $page,
                'totalPages' => $totalPages,
                'totalStudents' => $totalStudents,
                'currentAction' => 'list',
                'errors' => [],
                'old' => ['name' => '', 'major' => ''],
                'editingStudent' => null,
                'message' => $this->pullFlash('message'),
                'messageType' => $this->pullFlash('message_type') ?? 'success',
            ],
            $extraData
        );

        $this->render('student_list', $data);
    }

    public function create(): void
    {
        $this->index([
            'currentAction' => 'add',
            'message' => null,
            'messageType' => 'success',
        ]);
    }

    public function store(): void
    {
        $name = $this->normalizeText((string) ($_POST['name'] ?? ''));
        $major = $this->normalizeText((string) ($_POST['major'] ?? ''));
        $errors = $this->validate($name, $major);

        if ($errors !== []) {
            $this->index([
                'currentAction' => 'add',
                'errors' => $errors,
                'old' => ['name' => $name, 'major' => $major],
                'message' => null,
                'messageType' => 'error',
            ]);
            return;
        }

        $this->studentModel->create($name, $major);
        $this->flash('message', 'Them sinh vien thanh cong.');
        $this->flash('message_type', 'success');
        $this->redirectToList();
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $student = $this->studentModel->find($id);

        if ($student === null) {
            $this->flash('message', 'Khong tim thay sinh vien can sua.');
            $this->flash('message_type', 'error');
            $this->redirectToList();
            return;
        }

        $this->index([
            'currentAction' => 'edit',
            'editingStudent' => $student,
            'old' => ['name' => (string) $student['name'], 'major' => (string) $student['major']],
            'errors' => [],
            'message' => null,
            'messageType' => 'success',
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $student = $this->studentModel->find($id);

        if ($student === null) {
            $this->flash('message', 'Khong tim thay sinh vien can cap nhat.');
            $this->flash('message_type', 'error');
            $this->redirectToList();
            return;
        }

        $name = $this->normalizeText((string) ($_POST['name'] ?? ''));
        $major = $this->normalizeText((string) ($_POST['major'] ?? ''));
        $errors = $this->validate($name, $major);

        if ($errors !== []) {
            $this->index([
                'currentAction' => 'edit',
                'editingStudent' => $student,
                'errors' => $errors,
                'old' => ['name' => $name, 'major' => $major],
                'message' => null,
                'messageType' => 'error',
            ]);
            return;
        }

        $this->studentModel->update($id, $name, $major);
        $this->flash('message', 'Cap nhat sinh vien thanh cong.');
        $this->flash('message_type', 'success');
        $this->redirectToList();
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $deleted = $this->studentModel->delete($id);

        if ($deleted) {
            $this->flash('message', 'Xoa sinh vien thanh cong.');
            $this->flash('message_type', 'success');
        } else {
            $this->flash('message', 'Khong tim thay sinh vien can xoa.');
            $this->flash('message_type', 'error');
        }

        $this->redirectToList();
    }

    private function validate(string $name, string $major): array
    {
        $errors = [];
        $nameLength = $this->length($name);
        $majorLength = $this->length($major);

        if ($name === '') {
            $errors['name'] = 'Ho ten khong duoc de trong.';
        } elseif ($nameLength < 3) {
            $errors['name'] = 'Ho ten phai co it nhat 3 ky tu.';
        } elseif ($nameLength > 80) {
            $errors['name'] = 'Ho ten khong duoc vuot qua 80 ky tu.';
        } elseif (!preg_match('/^[\p{L}\s\'.-]+$/u', $name)) {
            $errors['name'] = 'Ho ten chi duoc chua chu cai va khoang trang.';
        }

        if ($major === '') {
            $errors['major'] = 'Nganh hoc khong duoc de trong.';
        } elseif ($majorLength < 2) {
            $errors['major'] = 'Nganh hoc phai co it nhat 2 ky tu.';
        } elseif ($majorLength > 80) {
            $errors['major'] = 'Nganh hoc khong duoc vuot qua 80 ky tu.';
        } elseif (!preg_match('/^[\p{L}\p{N}\s&().,\'\/-]+$/u', $major)) {
            $errors['major'] = 'Nganh hoc co ky tu khong hop le.';
        }

        return $errors;
    }

    private function normalizeText(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }

        $normalized = preg_replace('/\s+/u', ' ', $value);
        return $normalized === null ? $value : $normalized;
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    }

    private function render(string $viewName, array $data): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../view/' . $viewName . '.php';
    }

    private function redirectToList(): void
    {
        $params = ['action' => 'list'];
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $page = (int) ($_GET['page'] ?? 1);

        if ($keyword !== '') {
            $params['q'] = $keyword;
        }

        if ($page > 1) {
            $params['page'] = (string) $page;
        }

        header('Location: index.php?' . http_build_query($params));
        exit;
    }

    private function flash(string $key, string $value): void
    {
        $_SESSION[$key] = $value;
    }

    private function pullFlash(string $key): ?string
    {
        if (!isset($_SESSION[$key])) {
            return null;
        }

        $value = (string) $_SESSION[$key];
        unset($_SESSION[$key]);
        return $value;
    }
}

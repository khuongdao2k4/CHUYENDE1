<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$formTitle = $currentAction === 'edit' ? 'Sua sinh vien' : 'Them sinh vien';
$formAction = 'index.php?action=add';
if ($currentAction === 'edit' && $editingStudent !== null) {
    $formAction = 'index.php?action=edit&id=' . (int) $editingStudent['id'];
}

$formAction .= '&q=' . urlencode((string) $keyword) . '&page=' . (int) $page;

function buildUrl(string $action, array $params = []): string
{
    $query = array_merge(['action' => $action], $params);
    return 'index.php?' . http_build_query($query);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quan ly sinh vien MVC</title>
    <style>
        :root {
            --bg-soft: #f4f8ff;
            --bg-warm: #fff7ec;
            --panel: rgba(255, 255, 255, 0.92);
            --border: #d8e3f5;
            --text: #11213b;
            --muted: #4f607f;
            --primary: #0a6cff;
            --primary-dark: #0553c2;
            --danger: #c2372f;
            --danger-dark: #9f251d;
            --ok-bg: #ecfcf2;
            --ok-text: #0b6842;
            --ok-border: #8de0b2;
            --err-bg: #fff3f2;
            --err-text: #a42a22;
            --err-border: #efb6b3;
            --shadow: 0 18px 40px rgba(26, 63, 123, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Be Vietnam Pro", "Nunito Sans", "Trebuchet MS", sans-serif;
            color: var(--text);
            background: radial-gradient(circle at 12% 10%, #d9ecff 0%, transparent 34%),
                        radial-gradient(circle at 88% 78%, #ffe5ba 0%, transparent 32%),
                        linear-gradient(145deg, var(--bg-soft) 0%, var(--bg-warm) 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            width: 260px;
            height: 260px;
            border-radius: 38% 62% 58% 42% / 45% 49% 51% 55%;
            opacity: 0.28;
            pointer-events: none;
            z-index: 0;
            animation: floatBlob 9s ease-in-out infinite;
        }

        body::before {
            background: #74b0ff;
            top: -80px;
            left: -60px;
        }

        body::after {
            background: #ffd07c;
            right: -80px;
            bottom: -100px;
            animation-delay: 2s;
        }

        .page-shell {
            width: min(1060px, 92%);
            margin: 28px auto 40px;
            position: relative;
            z-index: 1;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
            margin-bottom: 14px;
            animation: riseIn 0.5s ease-out both;
        }

        .eyebrow {
            margin: 0;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 700;
        }

        h1 {
            margin: 4px 0 6px;
            font-size: clamp(1.55rem, 3.1vw, 2.1rem);
            line-height: 1.15;
        }

        .subtitle {
            margin: 0;
            color: var(--muted);
            max-width: 60ch;
        }

        .hero-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
            align-items: flex-start;
        }

        .pill {
            background: rgba(255, 255, 255, 0.76);
            border: 1px solid #d9e7ff;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 13px;
            color: #24446f;
            font-weight: 700;
            backdrop-filter: blur(3px);
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 18px;
            margin-bottom: 16px;
            animation: riseIn 0.45s ease-out both;
        }

        .card:nth-of-type(2) {
            animation-delay: 0.06s;
        }

        .card:nth-of-type(3) {
            animation-delay: 0.12s;
        }

        .flash {
            border-radius: 12px;
            padding: 11px 13px;
            margin-bottom: 14px;
            font-weight: 700;
            animation: riseIn 0.35s ease-out both;
        }

        .flash.success {
            background: var(--ok-bg);
            color: var(--ok-text);
            border: 1px solid var(--ok-border);
        }

        .flash.error {
            background: var(--err-bg);
            color: var(--err-text);
            border: 1px solid var(--err-border);
        }

        .toolbar {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: end;
        }

        form.inline {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 8px;
            align-items: center;
        }

        input[type="text"] {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 12px;
            outline: none;
            color: var(--text);
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.12s;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(10, 108, 255, 0.15);
            transform: translateY(-1px);
        }

        input[type="text"].is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(194, 55, 47, 0.13);
        }

        .field-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .field {
            margin-bottom: 8px;
        }

        .field label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .helper {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: var(--muted);
        }

        .error {
            margin-top: 6px;
            color: var(--danger);
            font-size: 13px;
            min-height: 18px;
            font-weight: 600;
        }

        .error.is-hidden {
            visibility: hidden;
        }

        .btn-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .btn {
            background: var(--primary);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 10px 14px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s, box-shadow 0.2s, background 0.2s;
            box-shadow: 0 8px 16px rgba(8, 88, 201, 0.22);
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn.secondary {
            background: #4c5d78;
            box-shadow: 0 8px 16px rgba(40, 58, 89, 0.24);
        }

        .btn.secondary:hover {
            background: #3c4b64;
        }

        .btn.link-danger {
            background: var(--danger);
            box-shadow: 0 8px 16px rgba(159, 37, 29, 0.22);
        }

        .btn.link-danger:hover {
            background: var(--danger-dark);
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th,
        td {
            border-bottom: 1px solid #e7edf8;
            padding: 11px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f2f7ff;
            font-size: 13px;
            letter-spacing: 0.02em;
        }

        tbody tr:nth-child(even) {
            background: #fbfdff;
        }

        tbody tr:hover {
            background: #f3f8ff;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .muted {
            color: var(--muted);
            margin-top: 10px;
            margin-bottom: 0;
        }

        .pagination {
            margin-top: 14px;
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .page {
            min-width: 36px;
            padding: 7px 10px;
            border-radius: 10px;
            border: 1px solid var(--border);
            text-decoration: none;
            color: var(--text);
            text-align: center;
            font-weight: 600;
            background: #fff;
        }

        .page.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        @keyframes riseIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatBlob {
            0%,
            100% {
                transform: translate(0, 0) rotate(0);
            }
            50% {
                transform: translate(0, 14px) rotate(8deg);
            }
        }

        @media (max-width: 860px) {
            .toolbar {
                grid-template-columns: 1fr;
            }

            form.inline {
                grid-template-columns: 1fr;
            }

            .hero {
                flex-direction: column;
            }

            .hero-pills {
                justify-content: flex-start;
            }
        }

        @media (max-width: 640px) {
            .field-grid {
                grid-template-columns: 1fr;
            }

            table,
            thead,
            tbody,
            tr,
            td,
            th {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                border-bottom: 1px solid #dbe7fb;
            }

            td {
                border: none;
                border-bottom: 1px dashed #e3ebfa;
                padding: 10px;
            }

            td:last-child {
                border-bottom: none;
            }

            td[data-label]::before {
                content: attr(data-label) ": ";
                font-weight: 800;
                color: #294a77;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <header class="hero">
        <div>
            <p class="eyebrow">PHP MVC Practice</p>
            <h1>Quản lý sinh viên</h1>
            
        </div>
        <div class="hero-pills">
            <span class="pill">Tổng: <?= (int) $totalStudents ?> SV</span>
            <span class="pill">Trang: <?= (int) $page ?>/<?= (int) $totalPages ?></span>
        </div>
    </header>

    <?php if (!empty($message)): ?>
        <div class="flash <?= $messageType === 'error' ? 'error' : 'success' ?>">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="toolbar">
            <form method="GET" class="inline">
                <input type="hidden" name="action" value="list">
                <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Tim theo ten sinh vien...">
                <button type="submit" class="btn">Tìm Kiếm</button>
                <?php if ($keyword !== ''): ?>
                    <a class="btn secondary" href="<?= e(buildUrl('list')) ?>">Xóa lọc</a>
                <?php endif; ?>
            </form>
            <a class="btn" href="<?= e(buildUrl('add', ['q' => $keyword, 'page' => $page])) ?>">Thêm sinh viên</a>
        </div>
    </div>

    <?php if ($currentAction === 'add' || $currentAction === 'edit'): ?>
        <div class="card">
            <h2><?= e($formTitle) ?></h2>
            <form method="POST" action="<?= e($formAction) ?>" data-student-form novalidate>
                <div class="field-grid">
                    <div class="field">
                        <label for="name">Họ tên</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="<?= e((string) ($old['name'] ?? '')) ?>"
                            minlength="3"
                            maxlength="80"
                            pattern="^[A-Za-zÀ-Ỵà-ỹ '.-]+$"
                            required
                        >
                        <small class="helper">3-80 ký tự, chỉ nhận chữ cái và khoảng trống <i class="fa fa-transgender" aria-hidden="true"></i>.</small>
                        <div class="error <?= empty($errors['name']) ? 'is-hidden' : '' ?>" data-error-for="name">
                            <?= !empty($errors['name']) ? e((string) $errors['name']) : '' ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="major">Ngành học</label>
                        <input
                            id="major"
                            type="text"
                            name="major"
                            value="<?= e((string) ($old['major'] ?? '')) ?>"
                            minlength="2"
                            maxlength="80"
                            pattern="^[A-Za-z0-9À-Ỵà-ỹ &().,/'-]+$"
                            required
                        >
                        <small class="helper">2-80 ký tự, cho phép chữ cái, số và ký tự &amp; ( ) . , / -</small>
                        <div class="error <?= empty($errors['major']) ? 'is-hidden' : '' ?>" data-error-for="major">
                            <?= !empty($errors['major']) ? e((string) $errors['major']) : '' ?>
                        </div>
                    </div>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn">
                        <?= $currentAction === 'edit' ? 'Cập nhật' : 'Lưu sinh viên' ?>
                    </button>
                    <a class="btn secondary" href="<?= e(buildUrl('list', ['q' => $keyword, 'page' => $page])) ?>">Hủy</a>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>Danh sách sinh viên</h2>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th style="width: 90px;">ID</th>
                    <th>Họ tên</th>
                    <th>Ngành học</th>
                    <th style="width: 220px;">Thao tác</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($students === []): ?>
                    <tr>
                        <td colspan="4">Chưa có dữ liệu phù hợp</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td data-label="ID"><?= (int) $student['id'] ?></td>
                            <td data-label="Ho ten"><?= e((string) $student['name']) ?></td>
                            <td data-label="Nganh hoc"><?= e((string) $student['major']) ?></td>
                            <td data-label="Thao tac">
                                <div class="actions">
                                    <a class="btn secondary" href="<?= e(buildUrl('edit', ['id' => (int) $student['id'], 'q' => $keyword, 'page' => $page])) ?>">
                                        Edit
                                    </a>
                                    <a
                                        class="btn link-danger"
                                        onclick="return confirm('Ban chac chan muon xoa sinh vien nay?');"
                                        href="<?= e(buildUrl('delete', ['id' => (int) $student['id'], 'q' => $keyword, 'page' => $page])) ?>"
                                    >
                                        Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="muted">Tổng kết quả: <?= (int) $totalStudents ?> sinh viên</p>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a class="page <?= $i === $page ? 'active' : '' ?>" href="<?= e(buildUrl('list', ['page' => $i, 'q' => $keyword])) ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
(() => {
    const form = document.querySelector('[data-student-form]');
    if (!form) {
        return;
    }

    const nameInput = form.querySelector('#name');
    const majorInput = form.querySelector('#major');
    const nameError = form.querySelector('[data-error-for="name"]');
    const majorError = form.querySelector('[data-error-for="major"]');

    const nameRegex = /^[A-Za-zÀ-Ỵà-ỹ\s'.-]+$/;
    const majorRegex = /^[A-Za-z0-9À-Ỵà-ỹ\s&().,/'-]+$/;

    const setError = (input, errorElement, message) => {
        if (message) {
            input.classList.add('is-invalid');
            errorElement.textContent = message;
            errorElement.classList.remove('is-hidden');
            return;
        }

        input.classList.remove('is-invalid');
        errorElement.textContent = '';
        errorElement.classList.add('is-hidden');
    };

    const validateName = () => {
        const value = nameInput.value.trim();

        if (value.length === 0) {
            setError(nameInput, nameError, 'Ho ten khong duoc de trong.');
            return false;
        }

        if (value.length < 3) {
            setError(nameInput, nameError, 'Ho ten phai co it nhat 3 ky tu.');
            return false;
        }

        if (value.length > 80) {
            setError(nameInput, nameError, 'Ho ten khong duoc vuot qua 80 ky tu.');
            return false;
        }

        if (!nameRegex.test(value)) {
            setError(nameInput, nameError, 'Ho ten chi duoc chua chu cai va khoang trang.');
            return false;
        }

        setError(nameInput, nameError, '');
        return true;
    };

    const validateMajor = () => {
        const value = majorInput.value.trim();

        if (value.length === 0) {
            setError(majorInput, majorError, 'Nganh hoc khong duoc de trong.');
            return false;
        }

        if (value.length < 2) {
            setError(majorInput, majorError, 'Nganh hoc phai co it nhat 2 ky tu.');
            return false;
        }

        if (value.length > 80) {
            setError(majorInput, majorError, 'Nganh hoc khong duoc vuot qua 80 ky tu.');
            return false;
        }

        if (!majorRegex.test(value)) {
            setError(majorInput, majorError, 'Nganh hoc co ky tu khong hop le.');
            return false;
        }

        setError(majorInput, majorError, '');
        return true;
    };

    const validateForm = () => {
        const validName = validateName();
        const validMajor = validateMajor();
        return validName && validMajor;
    };

    nameInput.addEventListener('input', validateName);
    nameInput.addEventListener('blur', validateName);
    majorInput.addEventListener('input', validateMajor);
    majorInput.addEventListener('blur', validateMajor);

    form.addEventListener('submit', (event) => {
        if (validateForm()) {
            return;
        }

        event.preventDefault();
        const invalidInput = form.querySelector('.is-invalid');
        if (invalidInput) {
            invalidInput.focus();
        }
    });
})();
</script>
</body>
</html>

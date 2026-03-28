<?php

declare(strict_types=1);

class Student
{
    private const SESSION_KEY = 'students';
    private const SESSION_ID_KEY = 'students_next_id';

    public function __construct()
    {
        if (!isset($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }

        if (!isset($_SESSION[self::SESSION_ID_KEY]) || !is_int($_SESSION[self::SESSION_ID_KEY])) {
            $_SESSION[self::SESSION_ID_KEY] = 1;
        }
    }

    public function all(?string $keyword = null): array
    {
        $students = array_values($_SESSION[self::SESSION_KEY]);
        if ($keyword === null || $keyword === '') {
            return $students;
        }

        $keyword = mb_strtolower($keyword, 'UTF-8');
        return array_values(array_filter($students, static function (array $student) use ($keyword): bool {
            $name = mb_strtolower((string) ($student['name'] ?? ''), 'UTF-8');
            return mb_strpos($name, $keyword, 0, 'UTF-8') !== false;
        }));
    }

    public function find(int $id): ?array
    {
        foreach ($_SESSION[self::SESSION_KEY] as $student) {
            if ((int) ($student['id'] ?? 0) === $id) {
                return $student;
            }
        }

        return null;
    }

    public function create(string $name, string $major): array
    {
        $student = [
            'id' => $_SESSION[self::SESSION_ID_KEY],
            'name' => $name,
            'major' => $major,
        ];

        $_SESSION[self::SESSION_KEY][] = $student;
        $_SESSION[self::SESSION_ID_KEY]++;

        return $student;
    }

    public function update(int $id, string $name, string $major): bool
    {
        foreach ($_SESSION[self::SESSION_KEY] as $index => $student) {
            if ((int) ($student['id'] ?? 0) === $id) {
                $_SESSION[self::SESSION_KEY][$index]['name'] = $name;
                $_SESSION[self::SESSION_KEY][$index]['major'] = $major;
                return true;
            }
        }

        return false;
    }

    public function delete(int $id): bool
    {
        foreach ($_SESSION[self::SESSION_KEY] as $index => $student) {
            if ((int) ($student['id'] ?? 0) === $id) {
                unset($_SESSION[self::SESSION_KEY][$index]);
                $_SESSION[self::SESSION_KEY] = array_values($_SESSION[self::SESSION_KEY]);
                return true;
            }
        }

        return false;
    }
}

<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/model/Student.php';
require_once __DIR__ . '/controller/StudentController.php';

$controller = new StudentController(new Student());
$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $controller->index();
        break;
    case 'add':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
            break;
        }
        $controller->create();
        break;
    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update();
            break;
        }
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}

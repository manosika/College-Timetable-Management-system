<?php

namespace App\Controllers;

class DepartmentController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        $stmt = $this->pdo->query('SELECT * FROM departments ORDER BY name');
        $departments = $stmt->fetchAll();
        require_once __DIR__ . '/../views/departments/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $code = $_POST['code'] ?? '';

            if (empty($name) || empty($code)) {
                $_SESSION['error'] = 'Please fill in all fields';
                header('Location: /departments/create');
                exit;
            }

            try {
                $stmt = $this->pdo->prepare('INSERT INTO departments (name, code) VALUES (?, ?)');
                $stmt->execute([$name, $code]);
                $_SESSION['success'] = 'Department created successfully';
                header('Location: /departments');
                exit;
            } catch (\PDOException $e) {
                $_SESSION['error'] = 'Error creating department: ' . $e->getMessage();
                header('Location: /departments/create');
                exit;
            }
        }

        require_once __DIR__ . '/../views/departments/create.php';
    }

    public function edit($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM departments WHERE id = ?');
        $stmt->execute([$id]);
        $department = $stmt->fetch();

        if (!$department) {
            $_SESSION['error'] = 'Department not found';
            header('Location: /departments');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $code = $_POST['code'] ?? '';

            if (empty($name) || empty($code)) {
                $_SESSION['error'] = 'Please fill in all fields';
                header('Location: /departments/edit/' . $id);
                exit;
            }

            try {
                $stmt = $this->pdo->prepare('UPDATE departments SET name = ?, code = ? WHERE id = ?');
                $stmt->execute([$name, $code, $id]);
                $_SESSION['success'] = 'Department updated successfully';
                header('Location: /departments');
                exit;
            } catch (\PDOException $e) {
                $_SESSION['error'] = 'Error updating department: ' . $e->getMessage();
                header('Location: /departments/edit/' . $id);
                exit;
            }
        }

        require_once __DIR__ . '/../views/departments/edit.php';
    }

    public function delete($id) {
        try {
            // Check if department has any courses
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM courses WHERE department_id = ?');
            $stmt->execute([$id]);
            if ($stmt->fetchColumn() > 0) {
                $_SESSION['error'] = 'Cannot delete department with existing courses';
                header('Location: /departments');
                exit;
            }

            $stmt = $this->pdo->prepare('DELETE FROM departments WHERE id = ?');
            $stmt->execute([$id]);
            $_SESSION['success'] = 'Department deleted successfully';
        } catch (\PDOException $e) {
            $_SESSION['error'] = 'Error deleting department: ' . $e->getMessage();
        }
        header('Location: /departments');
        exit;
    }

    public function view($id) {
        $stmt = $this->pdo->prepare('
            SELECT d.*, 
                   COUNT(DISTINCT c.id) as course_count,
                   COUNT(DISTINCT f.id) as faculty_count,
                   COUNT(DISTINCT s.id) as student_count
            FROM departments d
            LEFT JOIN courses c ON d.id = c.department_id
            LEFT JOIN faculty f ON d.id = f.department_id
            LEFT JOIN students s ON d.id = s.department_id
            WHERE d.id = ?
            GROUP BY d.id
        ');
        $stmt->execute([$id]);
        $department = $stmt->fetch();

        if (!$department) {
            $_SESSION['error'] = 'Department not found';
            header('Location: /departments');
            exit;
        }

        // Get department courses
        $stmt = $this->pdo->prepare('
            SELECT c.*, COUNT(DISTINCT s.id) as student_count
            FROM courses c
            LEFT JOIN students s ON c.department_id = s.department_id
            WHERE c.department_id = ?
            GROUP BY c.id
        ');
        $stmt->execute([$id]);
        $courses = $stmt->fetchAll();

        // Get department faculty
        $stmt = $this->pdo->prepare('
            SELECT f.*, u.username, u.email
            FROM faculty f
            JOIN users u ON f.user_id = u.id
            WHERE f.department_id = ?
        ');
        $stmt->execute([$id]);
        $faculty = $stmt->fetchAll();

        require_once __DIR__ . '/../views/departments/view.php';
    }
} 
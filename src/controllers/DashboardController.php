<?php

namespace App\Controllers;

class DashboardController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    public function index() {
        $userRole = $_SESSION['role'];
        $userId = $_SESSION['user_id'];

        // Get user-specific data based on role
        switch ($userRole) {
            case 'admin':
                $data = $this->getAdminDashboardData();
                break;
            case 'faculty':
                $data = $this->getFacultyDashboardData($userId);
                break;
            case 'student':
                $data = $this->getStudentDashboardData($userId);
                break;
            default:
                $data = [];
        }

        require_once __DIR__ . '/../views/dashboard/index.php';
    }

    private function getAdminDashboardData() {
        // Get counts for admin dashboard
        $stmt = $this->pdo->query('SELECT COUNT(*) FROM users WHERE role = "faculty"');
        $facultyCount = $stmt->fetchColumn();

        $stmt = $this->pdo->query('SELECT COUNT(*) FROM users WHERE role = "student"');
        $studentCount = $stmt->fetchColumn();

        $stmt = $this->pdo->query('SELECT COUNT(*) FROM courses');
        $courseCount = $stmt->fetchColumn();

        $stmt = $this->pdo->query('SELECT COUNT(*) FROM departments');
        $departmentCount = $stmt->fetchColumn();

        return [
            'facultyCount' => $facultyCount,
            'studentCount' => $studentCount,
            'courseCount' => $courseCount,
            'departmentCount' => $departmentCount
        ];
    }

    private function getFacultyDashboardData($userId) {
        // Get faculty's courses and schedule
        $stmt = $this->pdo->prepare('
            SELECT c.*, t.time_slot_id, r.room_number
            FROM courses c
            JOIN timetable_entries t ON c.id = t.course_id
            JOIN rooms r ON t.room_id = r.id
            JOIN faculty f ON t.faculty_id = f.id
            WHERE f.user_id = ?
        ');
        $stmt->execute([$userId]);
        return ['schedule' => $stmt->fetchAll()];
    }

    private function getStudentDashboardData($userId) {
        // Get student's courses and schedule
        $stmt = $this->pdo->prepare('
            SELECT c.*, t.time_slot_id, r.room_number
            FROM courses c
            JOIN timetable_entries t ON c.id = t.course_id
            JOIN rooms r ON t.room_id = r.id
            JOIN students s ON t.department_id = s.department_id
            WHERE s.user_id = ?
        ');
        $stmt->execute([$userId]);
        return ['schedule' => $stmt->fetchAll()];
    }
} 
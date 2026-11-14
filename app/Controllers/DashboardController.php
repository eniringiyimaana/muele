<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;

/**
 * DashboardController
 *
 * Renders a personalized dashboard for each user role.
 */
class DashboardController extends Controller
{
    /**
     * Show the role-based dashboard.
     */
    public function index(): void
    {
        $this->requireAuth();

        $auth = Auth::instance();
        $role = $auth->role();
        $user = $auth->user();
        $schoolId = $auth->schoolId();

        // Common data
        $data = [
            'title' => 'Dashboard - ' . config('APP_NAME'),
            'user' => $user,
            'role' => $role,
        ];

        // Get role-specific stats
        switch ($role) {
            case 'super_admin':
                $data = array_merge($data, $this->superAdminStats());
                break;
            case 'school_admin':
                $data = array_merge($data, $this->schoolAdminStats($schoolId));
                break;
            case 'teacher':
                $data = array_merge($data, $this->teacherStats($auth->id(), $schoolId));
                break;
            case 'student':
                $data = array_merge($data, $this->studentStats($auth->id(), $schoolId));
                break;
            case 'parent':
                $data = array_merge($data, $this->parentStats($auth->id(), $schoolId));
                break;
            case 'librarian':
                $data = array_merge($data, $this->librarianStats($schoolId));
                break;
            case 'accountant':
                $data = array_merge($data, $this->accountantStats($schoolId));
                break;
            case 'exam_officer':
                $data = array_merge($data, $this->examOfficerStats($schoolId));
                break;
        }

        // Get announcements for all roles
        $data['announcements'] = $this->getAnnouncements($schoolId);

        // Get upcoming events
        $data['events'] = $this->getUpcomingEvents($schoolId);

        // Get unread notifications count
        $data['unreadNotifications'] = $this->getUnreadNotifications($auth->id());

        $this->view('dashboard/index', $data);
    }

    /**
     * Super admin statistics.
     */
    private function superAdminStats(): array
    {
        $totalSchools = (int)Database::fetchColumn("SELECT COUNT(*) FROM schools");
        $activeSchools = (int)Database::fetchColumn("SELECT COUNT(*) FROM schools WHERE status = 'active'");
        $totalUsers = (int)Database::fetchColumn("SELECT COUNT(*) FROM users");
        $totalStudents = (int)Database::fetchColumn("SELECT COUNT(*) FROM students");

        $recentSchools = Database::fetchAll(
            "SELECT * FROM schools ORDER BY created_at DESC LIMIT 5"
        );

        return [
            'stats' => [
                'total_schools' => $totalSchools,
                'active_schools' => $activeSchools,
                'total_users' => $totalUsers,
                'total_students' => $totalStudents,
            ],
            'recent_schools' => $recentSchools,
        ];
    }

    /**
     * School admin statistics.
     */
    private function schoolAdminStats(?int $schoolId): array
    {
        if ($schoolId === null) {
            return ['stats' => []];
        }

        $totalStudents = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM students WHERE school_id = :sid",
            [':sid' => $schoolId]
        );
        $totalTeachers = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM teachers WHERE school_id = :sid",
            [':sid' => $schoolId]
        );
        $totalClasses = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM classes WHERE school_id = :sid",
            [':sid' => $schoolId]
        );
        $totalSubjects = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM subjects WHERE school_id = :sid",
            [':sid' => $schoolId]
        );

        $feeBalance = (float)Database::fetchColumn(
            "SELECT COALESCE(SUM(balance), 0) FROM invoices WHERE school_id = :sid AND status != 'cancelled'",
            [':sid' => $schoolId]
        );
        $feeCollected = (float)Database::fetchColumn(
            "SELECT COALESCE(SUM(paid_amount), 0) FROM invoices WHERE school_id = :sid",
            [':sid' => $schoolId]
        );

        return [
            'stats' => [
                'total_students' => $totalStudents,
                'total_teachers' => $totalTeachers,
                'total_classes' => $totalClasses,
                'total_subjects' => $totalSubjects,
                'fee_balance' => $feeBalance,
                'fee_collected' => $feeCollected,
            ],
        ];
    }

    /**
     * Teacher statistics.
     */
    private function teacherStats(int $userId, ?int $schoolId): array
    {
        $teacher = Database::fetch(
            "SELECT * FROM teachers WHERE user_id = :uid LIMIT 1",
            [':uid' => $userId]
        );

        $teacherId = $teacher['id'] ?? 0;

        $totalLessons = 0;
        $totalAssignments = 0;
        $totalQuizzes = 0;
        $pendingSubmissions = 0;

        if ($teacherId > 0) {
            $totalLessons = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM lessons WHERE teacher_id = :tid",
                [':tid' => $teacherId]
            );
            $totalAssignments = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM assignments WHERE teacher_id = :tid",
                [':tid' => $teacherId]
            );
            $totalQuizzes = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM quizzes WHERE teacher_id = :tid",
                [':tid' => $teacherId]
            );
            $pendingSubmissions = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM assignment_submissions s 
                 INNER JOIN assignments a ON s.assignment_id = a.id 
                 WHERE a.teacher_id = :tid AND s.status = 'submitted'",
                [':tid' => $teacherId]
            );
        }

        return [
            'stats' => [
                'total_lessons' => $totalLessons,
                'total_assignments' => $totalAssignments,
                'total_quizzes' => $totalQuizzes,
                'pending_submissions' => $pendingSubmissions,
            ],
            'teacher' => $teacher,
        ];
    }

    /**
     * Student statistics.
     */
    private function studentStats(int $userId, ?int $schoolId): array
    {
        $student = Database::fetch(
            "SELECT s.*, c.name as class_name FROM students s 
             LEFT JOIN classes c ON s.class_id = c.id 
             WHERE s.user_id = :uid LIMIT 1",
            [':uid' => $userId]
        );

        $studentId = $student['id'] ?? 0;
        $totalAssignments = 0;
        $pendingAssignments = 0;
        $attendanceRate = 0;
        $averageScore = 0;

        if ($studentId > 0) {
            $totalAssignments = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM assignments WHERE class_id = :cid AND status = 'published'",
                [':cid' => $student['class_id'] ?? 0]
            );
            $pendingAssignments = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM assignments a 
                 WHERE a.class_id = :cid AND a.status = 'published'
                 AND NOT EXISTS (
                     SELECT 1 FROM assignment_submissions s 
                     WHERE s.assignment_id = a.id AND s.student_id = :sid
                 )",
                [':cid' => $student['class_id'] ?? 0, ':sid' => $studentId]
            );

            $totalDays = (int)Database::fetchColumn(
                "SELECT COUNT(DISTINCT date) FROM attendance WHERE student_id = :sid",
                [':sid' => $studentId]
            );
            $presentDays = (int)Database::fetchColumn(
                "SELECT COUNT(*) FROM attendance WHERE student_id = :sid AND status = 'present'",
                [':sid' => $studentId]
            );
            $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 1) : 0;

            $averageScore = (float)Database::fetchColumn(
                "SELECT COALESCE(AVG(marks), 0) FROM results WHERE student_id = :sid",
                [':sid' => $studentId]
            );
        }

        return [
            'stats' => [
                'total_assignments' => $totalAssignments,
                'pending_assignments' => $pendingAssignments,
                'attendance_rate' => $attendanceRate,
                'average_score' => round($averageScore, 1),
            ],
            'student' => $student,
        ];
    }

    /**
     * Parent statistics.
     */
    private function parentStats(int $userId, ?int $schoolId): array
    {
        $children = Database::fetchAll(
            "SELECT s.*, u.first_name, u.last_name, c.name as class_name 
             FROM student_parents sp
             INNER JOIN students s ON sp.student_id = s.id
             INNER JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON s.class_id = c.id
             INNER JOIN parents p ON sp.parent_id = p.id
             WHERE p.user_id = :uid",
            [':uid' => $userId]
        );

        return [
            'stats' => [
                'total_children' => count($children),
            ],
            'children' => $children,
        ];
    }

    /**
     * Librarian statistics.
     */
    private function librarianStats(?int $schoolId): array
    {
        $totalItems = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM library_items WHERE school_id = :sid",
            [':sid' => $schoolId]
        );

        return [
            'stats' => [
                'total_items' => $totalItems,
            ],
        ];
    }

    /**
     * Accountant statistics.
     */
    private function accountantStats(?int $schoolId): array
    {
        $totalCollected = (float)Database::fetchColumn(
            "SELECT COALESCE(SUM(paid_amount), 0) FROM invoices WHERE school_id = :sid",
            [':sid' => $schoolId]
        );
        $totalOutstanding = (float)Database::fetchColumn(
            "SELECT COALESCE(SUM(balance), 0) FROM invoices WHERE school_id = :sid AND status != 'cancelled'",
            [':sid' => $schoolId]
        );
        $totalInvoices = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM invoices WHERE school_id = :sid",
            [':sid' => $schoolId]
        );

        return [
            'stats' => [
                'total_collected' => $totalCollected,
                'total_outstanding' => $totalOutstanding,
                'total_invoices' => $totalInvoices,
            ],
        ];
    }

    /**
     * Exam officer statistics.
     */
    private function examOfficerStats(?int $schoolId): array
    {
        $totalExams = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM exams WHERE school_id = :sid",
            [':sid' => $schoolId]
        );
        $totalResults = (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM results r INNER JOIN students s ON r.student_id = s.id WHERE s.school_id = :sid",
            [':sid' => $schoolId]
        );

        return [
            'stats' => [
                'total_exams' => $totalExams,
                'total_results' => $totalResults,
            ],
        ];
    }

    /**
     * Get recent announcements.
     */
    private function getAnnouncements(?int $schoolId): array
    {
        if ($schoolId === null) {
            return [];
        }

        return Database::fetchAll(
            "SELECT a.*, u.first_name, u.last_name 
             FROM announcements a 
             INNER JOIN users u ON a.user_id = u.id 
             WHERE a.school_id = :sid AND a.status = 'published' 
             ORDER BY a.is_pinned DESC, a.published_at DESC 
             LIMIT 5",
            [':sid' => $schoolId]
        );
    }

    /**
     * Get upcoming events.
     */
    private function getUpcomingEvents(?int $schoolId): array
    {
        if ($schoolId === null) {
            return [];
        }

        return Database::fetchAll(
            "SELECT * FROM calendar_events 
             WHERE school_id = :sid AND start_date >= CURDATE() 
             ORDER BY start_date ASC 
             LIMIT 5",
            [':sid' => $schoolId]
        );
    }

    /**
     * Get unread notifications count.
     */
    private function getUnreadNotifications(int $userId): int
    {
        return (int)Database::fetchColumn(
            "SELECT COUNT(*) FROM notifications WHERE user_id = :uid AND is_read = 0",
            [':uid' => $userId]
        );
    }
}
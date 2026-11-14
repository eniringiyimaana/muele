<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\SchoolController;
use App\Controllers\StudentController;
use App\Controllers\TeacherController;
use App\Controllers\SubjectController;
use App\Controllers\LessonController;
use App\Controllers\AssignmentController;
use App\Controllers\QuizController;
use App\Controllers\AttendanceController;
use App\Controllers\TimetableController;
use App\Controllers\ResultController;
use App\Controllers\LibraryController;
use App\Controllers\AnnouncementController;
use App\Controllers\MessageController;
use App\Controllers\CalendarController;
use App\Controllers\FeeController;
use App\Controllers\ReportController;
use App\Controllers\ProfileController;
use App\Controllers\ClassController;
use App\Middleware\AuthMiddleware;
use App\Middleware\CSRFMiddleware;

/** @var \App\Core\Router $router */

// Global CSRF protection on all POST/PUT/PATCH/DELETE
$router->middleware(CSRFMiddleware::class);

// ============================================================
// Auth Routes (public)
// ============================================================
$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/auth/login', [AuthController::class, 'showLogin']);
$router->post('/auth/login', [AuthController::class, 'login']);
$router->get('/auth/logout', [AuthController::class, 'logout']);
$router->get('/auth/forgot-password', [AuthController::class, 'showForgotPassword']);
$router->post('/auth/forgot-password', [AuthController::class, 'sendResetLink']);
$router->get('/auth/reset-password', [AuthController::class, 'showResetPassword']);
$router->post('/auth/reset-password', [AuthController::class, 'resetPassword']);
$router->get('/auth/verify-email', [AuthController::class, 'verifyEmail']);

// ============================================================
// Authenticated Routes
// ============================================================
$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

// Profile
$router->get('/profile', [ProfileController::class, 'show'], [AuthMiddleware::class]);
$router->post('/profile/update', [ProfileController::class, 'update'], [AuthMiddleware::class]);
$router->post('/profile/password', [ProfileController::class, 'changePassword'], [AuthMiddleware::class]);

// ============================================================
// School Management (Super Admin)
// ============================================================
$router->get('/schools', [SchoolController::class, 'index'], [AuthMiddleware::class]);
$router->get('/schools/create', [SchoolController::class, 'create'], [AuthMiddleware::class]);
$router->post('/schools/store', [SchoolController::class, 'store'], [AuthMiddleware::class]);
$router->get('/schools/{id}', [SchoolController::class, 'show'], [AuthMiddleware::class]);
$router->get('/schools/{id}/edit', [SchoolController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/schools/{id}/update', [SchoolController::class, 'update'], [AuthMiddleware::class]);
$router->post('/schools/{id}/toggle-status', [SchoolController::class, 'toggleStatus'], [AuthMiddleware::class]);

// ============================================================
// Students
// ============================================================
$router->get('/students', [StudentController::class, 'index'], [AuthMiddleware::class]);
$router->get('/students/create', [StudentController::class, 'create'], [AuthMiddleware::class]);
$router->post('/students/store', [StudentController::class, 'store'], [AuthMiddleware::class]);
$router->get('/students/{id}', [StudentController::class, 'show'], [AuthMiddleware::class]);
$router->get('/students/{id}/edit', [StudentController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/students/{id}/update', [StudentController::class, 'update'], [AuthMiddleware::class]);
$router->post('/students/{id}/delete', [StudentController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Teachers
// ============================================================
$router->get('/teachers', [TeacherController::class, 'index'], [AuthMiddleware::class]);
$router->get('/teachers/create', [TeacherController::class, 'create'], [AuthMiddleware::class]);
$router->post('/teachers/store', [TeacherController::class, 'store'], [AuthMiddleware::class]);
$router->get('/teachers/{id}', [TeacherController::class, 'show'], [AuthMiddleware::class]);
$router->get('/teachers/{id}/edit', [TeacherController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/teachers/{id}/update', [TeacherController::class, 'update'], [AuthMiddleware::class]);
$router->post('/teachers/{id}/delete', [TeacherController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Classes
// ============================================================
$router->get('/classes', [ClassController::class, 'index'], [AuthMiddleware::class]);
$router->get('/classes/create', [ClassController::class, 'create'], [AuthMiddleware::class]);
$router->post('/classes/store', [ClassController::class, 'store'], [AuthMiddleware::class]);
$router->get('/classes/{id}', [ClassController::class, 'show'], [AuthMiddleware::class]);
$router->post('/classes/{id}/update', [ClassController::class, 'update'], [AuthMiddleware::class]);
$router->post('/classes/{id}/delete', [ClassController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Subjects
// ============================================================
$router->get('/subjects', [SubjectController::class, 'index'], [AuthMiddleware::class]);
$router->get('/subjects/create', [SubjectController::class, 'create'], [AuthMiddleware::class]);
$router->post('/subjects/store', [SubjectController::class, 'store'], [AuthMiddleware::class]);
$router->get('/subjects/{id}', [SubjectController::class, 'show'], [AuthMiddleware::class]);
$router->post('/subjects/{id}/update', [SubjectController::class, 'update'], [AuthMiddleware::class]);
$router->post('/subjects/{id}/delete', [SubjectController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Lessons
// ============================================================
$router->get('/lessons', [LessonController::class, 'index'], [AuthMiddleware::class]);
$router->get('/lessons/create', [LessonController::class, 'create'], [AuthMiddleware::class]);
$router->post('/lessons/store', [LessonController::class, 'store'], [AuthMiddleware::class]);
$router->get('/lessons/{id}', [LessonController::class, 'show'], [AuthMiddleware::class]);
$router->get('/lessons/{id}/edit', [LessonController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/lessons/{id}/update', [LessonController::class, 'update'], [AuthMiddleware::class]);
$router->post('/lessons/{id}/delete', [LessonController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Assignments
// ============================================================
$router->get('/assignments', [AssignmentController::class, 'index'], [AuthMiddleware::class]);
$router->get('/assignments/create', [AssignmentController::class, 'create'], [AuthMiddleware::class]);
$router->post('/assignments/store', [AssignmentController::class, 'store'], [AuthMiddleware::class]);
$router->get('/assignments/{id}', [AssignmentController::class, 'show'], [AuthMiddleware::class]);
$router->post('/assignments/{id}/submit', [AssignmentController::class, 'submit'], [AuthMiddleware::class]);
$router->post('/assignments/{id}/grade', [AssignmentController::class, 'grade'], [AuthMiddleware::class]);

// ============================================================
// Quizzes
// ============================================================
$router->get('/quizzes', [QuizController::class, 'index'], [AuthMiddleware::class]);
$router->get('/quizzes/create', [QuizController::class, 'create'], [AuthMiddleware::class]);
$router->post('/quizzes/store', [QuizController::class, 'store'], [AuthMiddleware::class]);
$router->get('/quizzes/{id}', [QuizController::class, 'show'], [AuthMiddleware::class]);
$router->get('/quizzes/{id}/take', [QuizController::class, 'take'], [AuthMiddleware::class]);
$router->post('/quizzes/{id}/submit', [QuizController::class, 'submit'], [AuthMiddleware::class]);

// ============================================================
// Attendance
// ============================================================
$router->get('/attendance', [AttendanceController::class, 'index'], [AuthMiddleware::class]);
$router->post('/attendance/store', [AttendanceController::class, 'store'], [AuthMiddleware::class]);
$router->get('/attendance/report', [AttendanceController::class, 'report'], [AuthMiddleware::class]);

// ============================================================
// Timetable
// ============================================================
$router->get('/timetable', [TimetableController::class, 'index'], [AuthMiddleware::class]);
$router->post('/timetable/store', [TimetableController::class, 'store'], [AuthMiddleware::class]);
$router->post('/timetable/{id}/delete', [TimetableController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Results
// ============================================================
$router->get('/results', [ResultController::class, 'index'], [AuthMiddleware::class]);
$router->post('/results/store', [ResultController::class, 'store'], [AuthMiddleware::class]);
$router->get('/results/report-card/{studentId}', [ResultController::class, 'reportCard'], [AuthMiddleware::class]);

// ============================================================
// Library
// ============================================================
$router->get('/library', [LibraryController::class, 'index'], [AuthMiddleware::class]);
$router->get('/library/create', [LibraryController::class, 'create'], [AuthMiddleware::class]);
$router->post('/library/store', [LibraryController::class, 'store'], [AuthMiddleware::class]);
$router->get('/library/{id}', [LibraryController::class, 'show'], [AuthMiddleware::class]);
$router->post('/library/{id}/delete', [LibraryController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Announcements
// ============================================================
$router->get('/announcements', [AnnouncementController::class, 'index'], [AuthMiddleware::class]);
$router->get('/announcements/create', [AnnouncementController::class, 'create'], [AuthMiddleware::class]);
$router->post('/announcements/store', [AnnouncementController::class, 'store'], [AuthMiddleware::class]);
$router->get('/announcements/{id}', [AnnouncementController::class, 'show'], [AuthMiddleware::class]);
$router->post('/announcements/{id}/delete', [AnnouncementController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Messages
// ============================================================
$router->get('/messages', [MessageController::class, 'index'], [AuthMiddleware::class]);
$router->get('/messages/compose', [MessageController::class, 'compose'], [AuthMiddleware::class]);
$router->post('/messages/send', [MessageController::class, 'send'], [AuthMiddleware::class]);
$router->get('/messages/{id}', [MessageController::class, 'show'], [AuthMiddleware::class]);

// ============================================================
// Calendar
// ============================================================
$router->get('/calendar', [CalendarController::class, 'index'], [AuthMiddleware::class]);
$router->get('/calendar/create', [CalendarController::class, 'create'], [AuthMiddleware::class]);
$router->post('/calendar/store', [CalendarController::class, 'store'], [AuthMiddleware::class]);
$router->post('/calendar/{id}/delete', [CalendarController::class, 'delete'], [AuthMiddleware::class]);

// ============================================================
// Fees
// ============================================================
$router->get('/fees', [FeeController::class, 'index'], [AuthMiddleware::class]);
$router->get('/fees/structures', [FeeController::class, 'structures'], [AuthMiddleware::class]);
$router->post('/fees/structures/store', [FeeController::class, 'storeStructure'], [AuthMiddleware::class]);
$router->get('/fees/invoices', [FeeController::class, 'invoices'], [AuthMiddleware::class]);
$router->post('/fees/invoices/store', [FeeController::class, 'storeInvoice'], [AuthMiddleware::class]);
$router->get('/fees/invoices/{id}', [FeeController::class, 'showInvoice'], [AuthMiddleware::class]);
$router->post('/fees/payments/store', [FeeController::class, 'storePayment'], [AuthMiddleware::class]);
$router->get('/fees/payments', [FeeController::class, 'payments'], [AuthMiddleware::class]);

// ============================================================
// Reports
// ============================================================
$router->get('/reports', [ReportController::class, 'index'], [AuthMiddleware::class]);
$router->get('/reports/attendance', [ReportController::class, 'attendance'], [AuthMiddleware::class]);
$router->get('/reports/performance', [ReportController::class, 'performance'], [AuthMiddleware::class]);
$router->get('/reports/fees', [ReportController::class, 'fees'], [AuthMiddleware::class]);
$router->get('/reports/enrollment', [ReportController::class, 'enrollment'], [AuthMiddleware::class]);
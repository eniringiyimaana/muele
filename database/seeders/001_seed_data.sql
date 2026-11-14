-- ============================================================
-- Muele LMS - Seed Data
-- ============================================================

USE `muele_lms`;

SET FOREIGN_KEY_CHECKS = 0;

-- Clear existing data
TRUNCATE TABLE `student_documents`;
TRUNCATE TABLE `payments`;
TRUNCATE TABLE `invoices`;
TRUNCATE TABLE `fee_structures`;
TRUNCATE TABLE `calendar_events`;
TRUNCATE TABLE `discussion_replies`;
TRUNCATE TABLE `discussions`;
TRUNCATE TABLE `messages`;
TRUNCATE TABLE `notifications`;
TRUNCATE TABLE `announcements`;
TRUNCATE TABLE `library_items`;
TRUNCATE TABLE `report_cards`;
TRUNCATE TABLE `results`;
TRUNCATE TABLE `exam_subjects`;
TRUNCATE TABLE `exams`;
TRUNCATE TABLE `timetable_slots`;
TRUNCATE TABLE `attendance`;
TRUNCATE TABLE `quiz_attempts`;
TRUNCATE TABLE `questions`;
TRUNCATE TABLE `quizzes`;
TRUNCATE TABLE `assignment_submissions`;
TRUNCATE TABLE `assignments`;
TRUNCATE TABLE `lesson_resources`;
TRUNCATE TABLE `lessons`;
TRUNCATE TABLE `topics`;
TRUNCATE TABLE `teacher_subjects`;
TRUNCATE TABLE `teachers`;
TRUNCATE TABLE `student_parents`;
TRUNCATE TABLE `parents`;
TRUNCATE TABLE `students`;
TRUNCATE TABLE `class_subjects`;
TRUNCATE TABLE `sections`;
TRUNCATE TABLE `classes`;
TRUNCATE TABLE `subjects`;
TRUNCATE TABLE `terms`;
TRUNCATE TABLE `academic_years`;
TRUNCATE TABLE `activity_logs`;
TRUNCATE TABLE `login_logs`;
TRUNCATE TABLE `remember_tokens`;
TRUNCATE TABLE `users`;
TRUNCATE TABLE `schools`;

SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- Default Super Admin (no school - system-wide)
-- Email: admin@muele.com  Password: Admin@123
-- ============================================================
INSERT INTO `schools` (`id`, `name`, `code`, `address`, `city`, `country`, `phone`, `email`, `motto`, `theme_color`, `academic_year`, `status`, `subscription_plan`, `max_students`, `max_teachers`) VALUES
(1, 'Muele Demo School', 'MDS001', 'Plot 123, Education Road', 'Kampala', 'Uganda', '+256700000000', 'info@mueleschool.com', 'Education for Excellence', '#4f46e5', '2026', 'active', 'premium', 1000, 100);

-- Super Admin (no school_id - system-wide)
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(1, NULL, 'super_admin', 'System', 'Administrator', 'admin@muele.com', '+256700000001', 'superadmin', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- School Admin
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(2, 1, 'school_admin', 'John', 'Mukasa', 'admin@mueleschool.com', '+256700000002', 'schooladmin', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Teacher
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(3, 1, 'teacher', 'Sarah', 'Nakato', 'teacher@mueleschool.com', '+256700000003', 'teacher', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Student
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(4, 1, 'student', 'David', 'Ssempebwa', 'student@mueleschool.com', '+256700000004', 'student', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Parent
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(5, 1, 'parent', 'Robert', 'Ssempebwa', 'parent@mueleschool.com', '+256700000005', 'parent', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Librarian
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(6, 1, 'librarian', 'Mary', 'Achieng', 'librarian@mueleschool.com', '+256700000006', 'librarian', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Accountant
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(7, 1, 'accountant', 'Peter', 'Okello', 'accountant@mueleschool.com', '+256700000007', 'accountant', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- Exam Officer
INSERT INTO `users` (`id`, `school_id`, `role`, `first_name`, `last_name`, `email`, `phone`, `username`, `password`, `status`, `email_verified_at`) VALUES
(8, 1, 'exam_officer', 'Grace', 'Atim', 'exam@mueleschool.com', '+256700000008', 'examofficer', '$2y$12$YExXID5QNwTi1.6pqMIxF.6xbKHzoK5A1.rPVe734t4EwjrWSGav2', 'active', NOW());

-- ============================================================
-- Academic Year & Terms
-- ============================================================
INSERT INTO `academic_years` (`id`, `school_id`, `name`, `start_date`, `end_date`, `is_current`, `status`) VALUES
(1, 1, '2026 Academic Year', '2026-02-02', '2026-11-27', 1, 'active');

INSERT INTO `terms` (`id`, `academic_year_id`, `name`, `start_date`, `end_date`, `is_current`) VALUES
(1, 1, 'Term 1', '2026-02-02', '2026-05-01', 1),
(2, 1, 'Term 2', '2026-05-18', '2026-08-21', 0),
(3, 1, 'Term 3', '2026-09-04', '2026-11-27', 0);

-- ============================================================
-- Classes
-- ============================================================
INSERT INTO `classes` (`id`, `school_id`, `name`, `level`, `grade_level`, `class_teacher_id`, `room`, `capacity`, `status`) VALUES
(1, 1, 'Primary 1', 'primary', 1, 3, 'P1', 40, 'active'),
(2, 1, 'Primary 2', 'primary', 2, NULL, 'P2', 40, 'active'),
(3, 1, 'Primary 3', 'primary', 3, NULL, 'P3', 40, 'active'),
(4, 1, 'Primary 4', 'primary', 4, NULL, 'P4', 40, 'active'),
(5, 1, 'Primary 5', 'primary', 5, NULL, 'P5', 40, 'active'),
(6, 1, 'Primary 6', 'primary', 6, NULL, 'P6', 40, 'active'),
(7, 1, 'Primary 7', 'primary', 7, NULL, 'P7', 40, 'active');

-- ============================================================
-- Sections
-- ============================================================
INSERT INTO `sections` (`id`, `class_id`, `name`, `teacher_id`, `capacity`) VALUES
(1, 1, 'A', 3, 40),
(2, 1, 'B', NULL, 40);

-- ============================================================
-- Subjects
-- ============================================================
INSERT INTO `subjects` (`id`, `school_id`, `name`, `code`, `description`, `is_core`, `pass_mark`, `status`) VALUES
(1, 1, 'Mathematics', 'MATH', 'Numbers, operations, and problem solving', 1, 50.00, 'active'),
(2, 1, 'English', 'ENG', 'Reading, writing, and grammar', 1, 50.00, 'active'),
(3, 1, 'Science', 'SCI', 'General science and environment', 1, 50.00, 'active'),
(4, 1, 'Social Studies', 'SST', 'Geography, history, and civics', 1, 50.00, 'active'),
(5, 1, 'Religious Education', 'RE', 'Christian and Islamic religious education', 0, 50.00, 'active'),
(6, 1, 'Kiswahili', 'KIS', 'Kiswahili language', 0, 50.00, 'active');

-- ============================================================
-- Class-Subject Mapping
-- ============================================================
INSERT INTO `class_subjects` (`class_id`, `subject_id`, `teacher_id`) VALUES
(1, 1, 3), (1, 2, 3), (1, 3, 3), (1, 4, 3), (1, 5, 3), (1, 6, 3);

-- ============================================================
-- Teacher Profile
-- ============================================================
INSERT INTO `teachers` (`id`, `user_id`, `school_id`, `employee_number`, `qualifications`, `specialization`, `experience_years`, `join_date`, `status`) VALUES
(1, 3, 1, 'EMP001', 'Bachelor of Education, Diploma in Primary Education', 'Mathematics & Science', 8, '2018-01-15', 'active');

-- Teacher Subjects
INSERT INTO `teacher_subjects` (`teacher_id`, `subject_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6);

-- ============================================================
-- Student Profile
-- ============================================================
INSERT INTO `students` (`id`, `user_id`, `school_id`, `admission_number`, `class_id`, `section_id`, `roll_number`, `date_of_birth`, `gender`, `nationality`, `admission_date`, `status`) VALUES
(1, 4, 1, 'ADM2026001', 1, 1, '001', '2019-05-15', 'male', 'Ugandan', '2026-02-03', 'active');

-- ============================================================
-- Parent Profile
-- ============================================================
INSERT INTO `parents` (`id`, `user_id`, `school_id`, `occupation`, `relationship`, `work_address`) VALUES
(1, 5, 1, 'Businessman', 'father', 'Kampala Road, Plot 45');

-- Student-Parent relationship
INSERT INTO `student_parents` (`student_id`, `parent_id`, `is_primary`) VALUES
(1, 1, 1);

-- ============================================================
-- Topics
-- ============================================================
INSERT INTO `topics` (`id`, `subject_id`, `class_id`, `title`, `description`, `order`, `status`) VALUES
(1, 1, 1, 'Numbers 1-100', 'Counting and recognizing numbers up to 100', 1, 'active'),
(2, 1, 1, 'Addition and Subtraction', 'Basic addition and subtraction within 20', 2, 'active'),
(3, 2, 1, 'Phonics and Reading', 'Letter sounds and simple words', 1, 'active');

-- ============================================================
-- Lessons
-- ============================================================
INSERT INTO `lessons` (`id`, `topic_id`, `subject_id`, `class_id`, `teacher_id`, `title`, `content`, `summary`, `order`, `status`, `published_at`) VALUES
(1, 1, 1, 1, 1, 'Counting 1 to 10', '<h2>Counting 1 to 10</h2><p>Today we will learn to count from 1 to 10. Counting is the foundation of all mathematics.</p><p>Let us start: 1, 2, 3, 4, 5, 6, 7, 8, 9, 10.</p>', 'Learn to count from 1 to 10', 1, 'published', NOW()),
(2, 1, 1, 1, 1, 'Counting 11 to 20', '<h2>Counting 11 to 20</h2><p>Now let us continue counting from 11 to 20.</p><p>11, 12, 13, 14, 15, 16, 17, 18, 19, 20.</p>', 'Learn to count from 11 to 20', 2, 'published', NOW());

-- ============================================================
-- Sample Assignment
-- ============================================================
INSERT INTO `assignments` (`id`, `teacher_id`, `subject_id`, `class_id`, `title`, `description`, `instructions`, `max_marks`, `deadline`, `allow_resubmissions`, `max_submissions`, `submission_type`, `status`) VALUES
(1, 1, 1, 1, 'Counting Practice', 'Practice counting objects and writing numbers 1-20', 'Count 5 objects in your home and write their numbers. Submit your work as a file or text.', 20.00, '2026-12-31 23:59:00', 1, 2, 'both', 'published');

-- ============================================================
-- Sample Quiz
-- ============================================================
INSERT INTO `quizzes` (`id`, `teacher_id`, `subject_id`, `class_id`, `title`, `description`, `total_marks`, `pass_mark`, `duration_minutes`, `max_attempts`, `auto_mark`, `show_results`, `status`) VALUES
(1, 1, 1, 1, 'Numbers Quiz', 'Test your knowledge of numbers 1-20', 10.00, 50.00, 15, 2, 1, 1, 'published');

-- Questions for the quiz
INSERT INTO `questions` (`id`, `quiz_id`, `subject_id`, `teacher_id`, `type`, `question`, `options`, `correct_answer`, `marks`, `difficulty`, `order`) VALUES
(1, 1, 1, 1, 'multiple_choice', 'What number comes after 5?', '["4","6","7","8"]', '6', 2.00, 'easy', 1),
(2, 1, 1, 1, 'multiple_choice', 'What number comes before 10?', '["8","9","11","12"]', '9', 2.00, 'easy', 2),
(3, 1, 1, 1, 'true_false', 'The number 15 comes after 14.', '[]', 'true', 2.00, 'easy', 3),
(4, 1, 1, 1, 'short_answer', 'Write the number that is double 5.', '[]', '10', 2.00, 'medium', 4),
(5, 1, 1, 1, 'fill_blank', 'Complete: 1, 2, 3, ___, 5', '[]', '4', 2.00, 'easy', 5);

-- ============================================================
-- Sample Library Items
-- ============================================================
INSERT INTO `library_items` (`id`, `school_id`, `title`, `author`, `type`, `category`, `subject_id`, `class_id`, `description`, `status`) VALUES
(1, 1, 'Primary Mathematics Textbook', 'Ministry of Education', 'book', 'Textbook', 1, 1, 'Official primary mathematics textbook for P1', 'available'),
(2, 1, 'English Reading Book 1', 'Pearson', 'book', 'Reader', 2, 1, 'Simple English reading book for beginners', 'available'),
(3, 1, 'Science Past Papers 2025', 'Muele School', 'past_paper', 'Past Papers', 3, 1, 'Science past examination papers from 2025', 'available');

-- ============================================================
-- Sample Announcements
-- ============================================================
INSERT INTO `announcements` (`id`, `school_id`, `user_id`, `title`, `content`, `audience`, `is_pinned`, `status`, `published_at`) VALUES
(1, 1, 2, 'Welcome to Muele LMS!', 'Welcome to our new E-Learning Management System. We are excited to have you on board. This platform will help you with your learning journey.', 'all', 1, 'published', NOW()),
(2, 1, 2, 'Term 1 Begins', 'Term 1 begins on 2nd February 2026. All students should report by 8:00 AM.', 'all', 0, 'published', NOW());

-- ============================================================
-- Sample Calendar Events
-- ============================================================
INSERT INTO `calendar_events` (`id`, `school_id`, `title`, `description`, `type`, `start_date`, `end_date`, `audience`, `created_by`) VALUES
(1, 1, 'Term 1 Opening', 'First day of Term 1', 'event', '2026-02-02', NULL, 'all', 2),
(2, 1, 'Mid-Term Break', 'One week mid-term break', 'break', '2026-03-23', '2026-03-29', 'all', 2),
(3, 1, 'Easter Holiday', 'Easter holiday break', 'holiday', '2026-04-03', '2026-04-06', 'all', 2),
(4, 1, 'Mid-Term Exams', 'Mid-term examinations', 'exam', '2026-04-13', '2026-04-17', 'all', 2);

-- ============================================================
-- Sample Fee Structure
-- ============================================================
INSERT INTO `fee_structures` (`id`, `school_id`, `academic_year_id`, `term_id`, `class_id`, `name`, `description`, `amount`, `fee_type`, `due_date`, `status`) VALUES
(1, 1, 1, 1, 1, 'P1 Tuition Term 1', 'Tuition fee for Primary 1 Term 1', 250000.00, 'tuition', '2026-02-15', 'active'),
(2, 1, 1, 1, 1, 'P1 Activity Fee Term 1', 'Activity and sports fee', 50000.00, 'activity', '2026-02-15', 'active');

-- ============================================================
-- Sample Invoice
-- ============================================================
INSERT INTO `invoices` (`id`, `school_id`, `student_id`, `fee_structure_id`, `invoice_number`, `term_id`, `amount`, `paid_amount`, `balance`, `due_date`, `status`) VALUES
(1, 1, 1, 1, 'INV20260001', 1, 250000.00, 0.00, 250000.00, '2026-02-15', 'unpaid');

-- ============================================================
-- Sample Timetable Slots (Monday = 1 ... Sunday = 7)
-- ============================================================
INSERT INTO `timetable_slots` (`school_id`, `class_id`, `section_id`, `subject_id`, `teacher_id`, `room`, `day_of_week`, `start_time`, `end_time`, `break_type`) VALUES
(1, 1, 1, 1, 1, 'P1', 1, '08:00:00', '08:40:00', 'none'),
(1, 1, 1, 2, 1, 'P1', 1, '08:40:00', '09:20:00', 'none'),
(1, 1, 1, NULL, NULL, NULL, 1, '09:20:00', '09:40:00', 'short_break'),
(1, 1, 1, 3, 1, 'P1', 1, '09:40:00', '10:20:00', 'none'),
(1, 1, 1, 4, 1, 'P1', 1, '10:20:00', '11:00:00', 'none'),
(1, 1, 1, NULL, NULL, NULL, 1, '11:00:00', '12:00:00', 'lunch'),
(1, 1, 1, 5, 1, 'P1', 1, '12:00:00', '12:40:00', 'none'),
(1, 1, 1, 6, 1, 'P1', 1, '12:40:00', '13:20:00', 'none');

-- ============================================================
-- Sample Attendance (today)
-- ============================================================
INSERT INTO `attendance` (`school_id`, `class_id`, `section_id`, `subject_id`, `student_id`, `teacher_id`, `date`, `status`) VALUES
(1, 1, 1, 1, 1, 1, CURDATE(), 'present');

-- ============================================================
-- Sample Result
-- ============================================================
INSERT INTO `exams` (`id`, `school_id`, `term_id`, `name`, `type`, `start_date`, `end_date`, `status`) VALUES
(1, 1, 1, 'Beginning of Term Assessment', 'continuous_assessment', '2026-02-09', '2026-02-13', 'completed');

INSERT INTO `exam_subjects` (`id`, `exam_id`, `subject_id`, `class_id`, `date`, `start_time`, `duration_minutes`, `max_marks`) VALUES
(1, 1, 1, 1, '2026-02-09', '09:00:00', 60, 100.00);

INSERT INTO `results` (`exam_id`, `exam_subject_id`, `student_id`, `subject_id`, `class_id`, `term_id`, `marks`, `grade`, `remarks`, `graded_by`) VALUES
(1, 1, 1, 1, 1, 1, 85.00, 'A', 'Excellent work', 3);

SET FOREIGN_KEY_CHECKS = 1;
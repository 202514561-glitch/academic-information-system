<?php

class StudentPortalController extends \BaseController
{
    private \Student $studentModel;
    private \Enrollment $enrollmentModel;
    private \Grade $gradeModel;

    public function __construct()
    {
        $this->studentModel = new \Student();
        $this->enrollmentModel = new \Enrollment();
        $this->gradeModel = new \Grade();
    }

    // Ensure only Student accounts can access this controller
    private function checkStudentAccess(): int
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user_id']) ||
            !isset($_SESSION['role_id']) ||
            (int) $_SESSION['role_id'] !== 5
        ) {
            header('Location: /AIS/login');
            exit;
        }

        return (int) $_SESSION['user_id'];
    }

    // ==========================================
    // MY PROFILE
    // ==========================================

    public function profile(): void
    {
        $userId = $this->checkStudentAccess();

        $student = $this->studentModel->getMyProfile($userId);

        if (!$student) {
            $this->view('student_portal/profile', [
                'student' => false,
                'message' => 'Student profile not found.'
            ]);
            return;
        }

        $this->view('student_portal/profile', [
            'student' => $student,
            'message' => null
        ]);
    }

    // ==========================================
    // MY ENROLLMENT
    // ==========================================

    public function enrollments(): void
    {
        $userId = $this->checkStudentAccess();

        $enrollments = $this->enrollmentModel->getMyEnrollments($userId);

        $this->view('student_portal/enrollments', [
            'enrollments' => $enrollments
        ]);
    }

    // ==========================================
    // MY GRADES
    // ==========================================

    public function grades(): void
    {
        $userId = $this->checkStudentAccess();

        $grades = $this->gradeModel->getMyGrades($userId);

        $this->view('student_portal/grades', [
            'grades' => $grades
        ]);
    }
}

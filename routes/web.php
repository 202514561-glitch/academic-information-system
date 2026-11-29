<?php

require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Core/AuthMiddleware.php';
require_once __DIR__ . '/../app/Controllers/StudentController.php';
require_once __DIR__ . '/../app/Controllers/DepartmentController.php';
require_once __DIR__ . '/../app/Controllers/ProgramController.php';
require_once __DIR__ . '/../app/Controllers/SubjectController.php';
require_once __DIR__ . '/../app/Controllers/CurriculumController.php';
require_once __DIR__ . '/../app/Controllers/ClassScheduleController.php';
require_once __DIR__ . '/../app/Controllers/AcademicCalendarController.php';
require_once __DIR__ . '/../app/Controllers/GradeController.php';
require_once __DIR__ . '/../app/Controllers/AssessmentController.php';
require_once __DIR__ . '/../app/Controllers/PaymentController.php';
require_once __DIR__ . '/../app/Controllers/ReceiptController.php';
require_once __DIR__ . '/../app/Controllers/BalanceMonitoringController.php';
require_once __DIR__ . '/../app/Controllers/PaymentHistoryController.php';


$router = new \Router();

$homeController = new \HomeController();
$authController = new \AuthController();
$dashboardController = new \DashboardController();
$studentController = new \StudentController();
$departmentController = new \DepartmentController();
$programController = new \ProgramController();
$subjectController = new \SubjectController();
$curriculumController = new \CurriculumController();
$classScheduleController = new \ClassScheduleController();
$academicCalendarController = new \AcademicCalendarController();
$gradeController = new \GradeController();
$assessmentController = new \AssessmentController();
$paymentController = new \PaymentController();
$receiptController = new \ReceiptController();
$balanceMonitoringController = new \BalanceMonitoringController();
$paymentHistoryController = new \PaymentHistoryController();



// Home route (Public)
$router->get('/', function () use ($homeController) {
    $homeController->index();
});

// About route (Public)
$router->get('/about', function () use ($homeController) {
    $homeController->about();
});

// Login page (Public)
$router->get('/login', function () use ($authController) {
    $authController->login();
});

// Process login
$router->post('/login', function () use ($authController) {
    $authController->login();
});

// Admin Dashboard (Protected)
$router->get('/dashboard', function () use ($dashboardController) {
    \AuthMiddleware::handle();
    $dashboardController->index();
});

// Logout route
$router->post('/logout', function () use ($authController) {
    $authController->logout();
});

// Student Management
$router->get('/students', function () use ($studentController) {
    \AuthMiddleware::handle();
    $studentController->index();
});


// Add Student Page
$router->get('/students/create', function () use ($studentController) {
    \AuthMiddleware::handle();
    $studentController->create();
});

// Store New Student
$router->post('/students/store', function () use ($studentController) {
    \AuthMiddleware::handle();
    $studentController->store();
});

// View Student Details
$router->get('/students/show', function () use ($studentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/students');
        exit;
    }

    $studentController->show($id);
});

// Edit Student Page
$router->get('/students/edit', function () use ($studentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/students');
        exit;
    }

    $studentController->edit($id);
});

// Update Student
$router->post('/students/update', function () use ($studentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/students');
        exit;
    }

    $studentController->update($id);
});

// Delete Student
$router->post('/students/delete', function () use ($studentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_POST['student_id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/students');
        exit;
    }

    $studentController->delete($id);
});

// Department Management
$router->get('/departments', function () use ($departmentController) {
    \AuthMiddleware::handle();
    $departmentController->index();
});

// Add Department Page
$router->get('/departments/create', function () use ($departmentController) {
    \AuthMiddleware::handle();
    $departmentController->create();
});

// Store New Department
$router->post('/departments/store', function () use ($departmentController) {
    \AuthMiddleware::handle();
    $departmentController->store();
});

// Edit Department Page
$router->get('/departments/edit', function () use ($departmentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/departments');
        exit;
    }

    $departmentController->edit($id);
});

// Update Department
$router->post('/departments/update', function () use ($departmentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/departments');
        exit;
    }

    $departmentController->update($id);
});

// Delete Department
$router->post('/departments/delete', function () use ($departmentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_POST['department_id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/departments');
        exit;
    }

    $departmentController->delete($id);
});

// Program Management
$router->get('/programs', function () use ($programController) {
    \AuthMiddleware::handle();
    $programController->index();
});

// Add Program Page
$router->get('/programs/create', function () use ($programController) {
    \AuthMiddleware::handle();
    $programController->create();
});

// Store New Program
$router->post('/programs/store', function () use ($programController) {
    \AuthMiddleware::handle();
    $programController->store();
});

 // Edit Program Page
$router->get('/programs/edit', function () use ($programController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/programs');
        exit;
    }

    $programController->edit($id);
});

// Update Program
$router->post('/programs/update', function () use ($programController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/programs');
        exit;
    }

    $programController->update($id);
});

 // Delete Program
$router->post('/programs/delete', function () use ($programController) {
    \AuthMiddleware::handle();

    $id = (int) ($_POST['program_id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/programs');
        exit;
    }

    $programController->delete($id);
});

// Subject Management
$router->get('/subjects', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->index();
});


$router->get('/subjects/create', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->create();
});

$router->post('/subjects/store', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->store();
});

$router->get('/subjects/edit', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->edit();
});

$router->post('/subjects/update', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->update();
});

$router->post('/subjects/delete', function () use ($subjectController) {
    \AuthMiddleware::handle();
    $subjectController->delete();
});

// Section Management
$router->get('/sections', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->index();
});

$router->get('/sections/create', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->create();
});

$router->post('/sections/store', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->store();
});

$router->get('/sections/edit', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->edit();
});

$router->post('/sections/update', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->update();
});

$router->post('/sections/delete', function () {
    require_once __DIR__ . '/../app/Controllers/SectionController.php';
    (new \SectionController())->delete();
});


// Enrollment Management

$router->get('/enrollments', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->index();
});

$router->get('/enrollments/create', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->create();
});

$router->post('/enrollments/store', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->store();
});

$router->get('/enrollments/show', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->show();
});


$router->post('/enrollments/update-status', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->updateStatus();
});


$router->get('/enrollments/edit', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->edit();
});

$router->post('/enrollments/update', function () {
    require_once __DIR__ . '/../app/Controllers/EnrollmentController.php';

    $controller = new \EnrollmentController();
    $controller->update();
});
// Curriculum Management

// Display Curriculum
$router->get('/curriculum', function () use ($curriculumController) {
    \AuthMiddleware::handle();
    $curriculumController->index();
});

// Add Curriculum Page
$router->get('/curriculum/create', function () use ($curriculumController) {
    \AuthMiddleware::handle();
    $curriculumController->create();
});

// Store Curriculum
$router->post('/curriculum/store', function () use ($curriculumController) {
    \AuthMiddleware::handle();
    $curriculumController->store();
});

// Edit Curriculum Page
$router->get('/curriculum/edit', function () use ($curriculumController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/curriculum');
        exit;
    }

    $curriculumController->edit($id);
});

// Update Curriculum
$router->post('/curriculum/update', function () use ($curriculumController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/curriculum');
        exit;
    }

    $curriculumController->update($id);
});

// Delete Curriculum
$router->post('/curriculum/delete', function () use ($curriculumController) {
    \AuthMiddleware::handle();

    $id = (int) ($_POST['curriculum_id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/curriculum');
        exit;
    }

    $curriculumController->delete($id);
});
// Class Scheduling Management

// Display Class Schedules
$router->get('/class-schedules', function () use ($classScheduleController) {
    $classScheduleController->index();
});

// Add Class Schedule Page
$router->get('/class-schedules/create', function () use ($classScheduleController) {
    $classScheduleController->create();
});

// Store New Class Schedule
$router->post('/class-schedules/store', function () use ($classScheduleController) {
    $classScheduleController->store();
});

// Edit Class Schedule Page
$router->get('/class-schedules/edit', function () use ($classScheduleController) {
    $classScheduleController->edit();
});

// Update Class Schedule
$router->post('/class-schedules/update', function () use ($classScheduleController) {
    $classScheduleController->update();
});

// Delete Class Schedule
$router->post('/class-schedules/delete', function () use ($classScheduleController) {
    $classScheduleController->delete();
});
// Academic Calendar Management

// Display Academic Calendar
$router->get('/academic-calendar', function () use ($academicCalendarController) {
    $academicCalendarController->index();
});

// Add Academic Event Page
$router->get('/academic-calendar/create', function () use ($academicCalendarController) {
    $academicCalendarController->create();
});

// Store New Academic Event
$router->post('/academic-calendar/store', function () use ($academicCalendarController) {
    $academicCalendarController->store();
});

// Edit Academic Event Page
$router->get('/academic-calendar/edit', function () use ($academicCalendarController) {
    $academicCalendarController->edit();
});

// Update Academic Event
$router->post('/academic-calendar/update', function () use ($academicCalendarController) {
    $academicCalendarController->update();
});

// Delete Academic Event
$router->post('/academic-calendar/delete', function () use ($academicCalendarController) {
    $academicCalendarController->delete();
});
// Grade Management

// Display Grades
$router->get('/grades', function () use ($gradeController) {
    $gradeController->index();
});

// Grade Encoding Page
$router->get('/grades/create', function () use ($gradeController) {
    $gradeController->create();
});

// Store Grade
$router->post('/grades/store', function () use ($gradeController) {
    $gradeController->store();
});

// Edit Grade Page
$router->get('/grades/edit', function () use ($gradeController) {
    $gradeController->edit();
});

// Update Grade
$router->post('/grades/update', function () use ($gradeController) {
    $gradeController->update();
});

// Delete Grade
$router->post('/grades/delete', function () use ($gradeController) {
    $gradeController->delete();
});

// Academic Standing
$router->get('/grades/academic-standing', function () use ($gradeController) {
    $gradeController->academicStanding();
});

// Report of Grades
$router->get('/grades/report-of-grades', function () use ($gradeController) {
    $gradeController->reportOfGrades();
});

// Assessment of Fees

// Create Assessment Controller
$assessmentController = new \AssessmentController();

// Display Assessments
$router->get('/assessments', function () use ($assessmentController) {
    \AuthMiddleware::handle();
    $assessmentController->index();
});

// Add Assessment Page
$router->get('/assessments/create', function () use ($assessmentController) {
    \AuthMiddleware::handle();
    $assessmentController->create();
});

// Store Assessment
$router->post('/assessments/store', function () use ($assessmentController) {
    \AuthMiddleware::handle();
    $assessmentController->store();
});

// Edit Assessment Page
$router->get('/assessments/edit', function () use ($assessmentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/assessments');
        exit;
    }

    $assessmentController->edit();
});

// Update Assessment
$router->post('/assessments/update', function () use ($assessmentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/assessments');
        exit;
    }

    $assessmentController->update();
});

// Delete Assessment
$router->post('/assessments/delete', function () use ($assessmentController) {
    \AuthMiddleware::handle();
    $assessmentController->delete();
});

// Payment Management Routes

$router->get('/payments', function () use ($paymentController) {
    \AuthMiddleware::handle();
    $paymentController->index();
});

$router->get('/payments/create', function () use ($paymentController) {
    \AuthMiddleware::handle();
    $paymentController->create();
});

$router->post('/payments/store', function () use ($paymentController) {
    \AuthMiddleware::handle();
    $paymentController->store();
});

$router->get('/payments/edit', function () use ($paymentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/payments');
        exit;
    }

    $paymentController->edit();
});

$router->post('/payments/update', function () use ($paymentController) {
    \AuthMiddleware::handle();

    $id = (int) ($_GET['id'] ?? 0);

    if ($id <= 0) {
        header('Location: /AIS/payments');
        exit;
    }

    $paymentController->update();
});

$router->post('/payments/delete', function () use ($paymentController) {
    \AuthMiddleware::handle();
    $paymentController->delete();
});

// Official Receipt PDF

$router->get('/payments/receipt', function () use ($receiptController) {
    \AuthMiddleware::handle();

    $receiptController->generate();
});

// Balance Monitoring

$router->get('/payments/balance-monitoring', function () use ($balanceMonitoringController) {
    \AuthMiddleware::handle();
    $balanceMonitoringController->index();
});

// Payment History
$router->get('/payments/history', function () use ($paymentHistoryController) {
    \AuthMiddleware::handle();
    $paymentHistoryController->index();
});



return $router;

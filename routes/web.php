
<?php

require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';
require_once __DIR__ . '/../app/Core/AuthMiddleware.php';
require_once __DIR__ . '/../app/Controllers/StudentController.php';
require_once __DIR__ . '/../app/Controllers/DepartmentController.php';
require_once __DIR__ . '/../app/Controllers/ProgramController.php';
require_once __DIR__ . '/../app/Controllers/SubjectController.php';


$router = new \Router();

$homeController = new \HomeController();
$authController = new \AuthController();
$dashboardController = new \DashboardController();
$studentController = new \StudentController();
$departmentController = new \DepartmentController();
$programController = new \ProgramController();
$subjectController = new \SubjectController();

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


return $router;

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$currentRoleId = (int) ($_SESSION['role_id'] ?? 0);

$isSuperAdmin = $isLoggedIn && $currentRoleId === 1;

// Role permissions for navigation
$canViewStudents = in_array($currentRoleId, [1, 2], true);
$canViewDepartments = in_array($currentRoleId, [1, 3], true);
$canViewPrograms = in_array($currentRoleId, [1, 3], true);

$canViewSubjects = in_array($currentRoleId, [1, 3], true);
$canViewCurriculum = in_array($currentRoleId, [1, 3], true);
$canViewSections = in_array($currentRoleId, [1, 3], true);
$canViewSchedules = in_array($currentRoleId, [1, 3, 4], true);
$canViewAcademicCalendar = in_array($currentRoleId, [1, 3], true);

$canViewEnrollment = in_array($currentRoleId, [1, 2], true);

$canViewGrades = in_array($currentRoleId, [1, 3, 4], true);

$canViewAssessments = in_array($currentRoleId, [1, 6], true);
$canViewPayments = in_array($currentRoleId, [1, 6], true);
$canViewBalances = in_array($currentRoleId, [1, 6], true);
$canViewPaymentHistory = in_array($currentRoleId, [1, 6], true);

$canViewEnrollmentReport = in_array($currentRoleId, [1, 2, 3], true);
$canViewMasterlist = in_array($currentRoleId, [1, 2, 3], true);
$canViewGradeReport = in_array($currentRoleId, [1, 3, 4], true);
$canViewFinancialReport = in_array($currentRoleId, [1, 6], true);
$canViewAnalytics = in_array($currentRoleId, [1, 2, 3, 6], true);

$canViewStudentManagement =
    $canViewStudents ||
    $canViewDepartments ||
    $canViewPrograms;

$canViewAcademicManagement =
    $canViewSubjects ||
    $canViewCurriculum ||
    $canViewSections ||
    $canViewSchedules ||
    $canViewAcademicCalendar;

$canViewFinancialManagement =
    $canViewAssessments ||
    $canViewPayments ||
    $canViewBalances ||
    $canViewPaymentHistory;

$canViewReports =
    $canViewEnrollmentReport ||
    $canViewMasterlist ||
    $canViewGradeReport ||
    $canViewFinancialReport ||
    $canViewAnalytics;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'AIS - Academic Information System') ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        header {
            background: #1f3c88;
            color: white;
            padding: 20px;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        header p {
            margin: 6px 0 0;
            font-size: 14px;
        }

        nav {
            background: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        nav a,
        .dropdown-button {
            display: inline-block;
            padding: 10px 14px;
            text-decoration: none;
            color: #333;
            font-size: 14px;
            border: none;
            background: transparent;
            font-family: inherit;
            cursor: pointer;
            border-radius: 5px;
        }

        nav a:hover,
        .dropdown-button:hover {
            background: #e8eefb;
            color: #1f3c88;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 220px;
            background: #ffffff;
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            border-radius: 5px;
            overflow: hidden;
        }

        .dropdown-content a {
            display: block;
            padding: 12px 16px;
            color: #333;
            text-decoration: none;
            white-space: nowrap;
        }

        .dropdown-content a:hover {
            background: #e8eefb;
            color: #1f3c88;
        }

        .dropdown:hover .dropdown-content,
        .dropdown:focus-within .dropdown-content {
            display: block;
        }

        main {
            padding: 20px;
            min-height: 400px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #1f3c88;
            color: white;
            margin-top: 20px;
        }

        .logout-form {
            display: inline;
            margin: 0;
        }

        .logout-button {
            display: inline-block;
            padding: 10px 14px;
            color: #b42318;
            font-size: 14px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-family: inherit;
            border-radius: 5px;
        }

        .logout-button:hover {
            background: #fde8e8;
        }

        @media print {
            nav,
            footer,
            header {
                display: none !important;
            }

            main {
                padding: 0;
            }

            body {
                background: white;
            }
        }

        @media (max-width: 768px) {
            nav {
                align-items: stretch;
            }

            .dropdown {
                width: 100%;
            }

            .dropdown-button {
                width: 100%;
                text-align: left;
            }

            .dropdown-content {
                position: static;
                width: 100%;
                box-shadow: none;
                border: 1px solid #ddd;
            }

            nav > a {
                width: 100%;
            }

            .logout-form {
                width: 100%;
            }

            .logout-button {
                width: 100%;
                text-align: left;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Academic Information System</h1>
    <p>AIS Management Portal</p>
</header>

<nav>

    <?php if ($isLoggedIn): ?>

        <a href="/AIS/dashboard">Dashboard</a>

        <?php if ($isSuperAdmin): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    User Management ▼
                </button>

                <div class="dropdown-content">
                    <a href="/AIS/users">Manage Users</a>
                    <a href="/AIS/users/create">Add New User</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewStudentManagement): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Student Management ▼
                </button>

                <div class="dropdown-content">

                    <?php if ($canViewStudents): ?>
                        <a href="/AIS/students">Students</a>
                    <?php endif; ?>

                    <?php if ($canViewDepartments): ?>
                        <a href="/AIS/departments">Departments</a>
                    <?php endif; ?>

                    <?php if ($canViewPrograms): ?>
                        <a href="/AIS/programs">Programs</a>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewAcademicManagement): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Academic Management ▼
                </button>

                <div class="dropdown-content">

                    <?php if ($canViewSubjects): ?>
                        <a href="/AIS/subjects">Subjects</a>
                    <?php endif; ?>

                    <?php if ($canViewCurriculum): ?>
                        <a href="/AIS/curriculum">Curriculum</a>
                    <?php endif; ?>

                    <?php if ($canViewSections): ?>
                        <a href="/AIS/sections">Sections</a>
                    <?php endif; ?>

                    <?php if ($canViewSchedules): ?>
                        <a href="/AIS/class-schedules">Class Schedules</a>
                    <?php endif; ?>

                    <?php if ($canViewAcademicCalendar): ?>
                        <a href="/AIS/academic-calendar">Academic Calendar</a>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewEnrollment): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Enrollment ▼
                </button>

                <div class="dropdown-content">
                    <a href="/AIS/enrollments">Enrollment Management</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewGrades): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Grades ▼
                </button>

                <div class="dropdown-content">
                    <a href="/AIS/grades">Grade Management</a>
                    <a href="/AIS/grades/academic-standing">Academic Standing</a>
                    <a href="/AIS/grades/report-of-grades">Report of Grades</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewFinancialManagement): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Financial Management ▼
                </button>

                <div class="dropdown-content">

                    <?php if ($canViewAssessments): ?>
                        <a href="/AIS/assessments">Assessment of Fees</a>
                    <?php endif; ?>

                    <?php if ($canViewPayments): ?>
                        <a href="/AIS/payments">Payment Management</a>
                    <?php endif; ?>

                    <?php if ($canViewBalances): ?>
                        <a href="/AIS/payments/balance-monitoring">Balance Monitoring</a>
                    <?php endif; ?>

                    <?php if ($canViewPaymentHistory): ?>
                        <a href="/AIS/payments/history">Payment History</a>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <?php if ($canViewReports): ?>
            <div class="dropdown">
                <button type="button" class="dropdown-button">
                    Reports & Analytics ▼
                </button>

                <div class="dropdown-content">

                    <?php if ($canViewEnrollmentReport): ?>
                        <a href="/AIS/reports/enrollment">Enrollment Report</a>
                    <?php endif; ?>

                    <?php if ($canViewMasterlist): ?>
                        <a href="/AIS/reports/masterlist">Student Masterlist</a>
                    <?php endif; ?>

                    <?php if ($canViewGradeReport): ?>
                        <a href="/AIS/reports/grades">Grade Report</a>
                    <?php endif; ?>

                    <?php if ($canViewFinancialReport): ?>
                        <a href="/AIS/reports/financial">Financial Report</a>
                    <?php endif; ?>

                    <?php if ($canViewAnalytics): ?>
                        <a href="/AIS/reports/analytics">Analytics Dashboard</a>
                    <?php endif; ?>

                </div>
            </div>
        <?php endif; ?>

        <a href="/AIS/index.php">Home</a>
        <a href="/AIS/about">About</a>

        <form action="/AIS/logout" method="POST" class="logout-form">
            <button type="submit" class="logout-button">
                Logout
            </button>
        </form>

    <?php else: ?>

        <a href="/AIS/login">Login</a>
        <a href="/AIS/index.php">Home</a>
        <a href="/AIS/about">About</a>

    <?php endif; ?>

</nav>

<main>
    <?= $content ?? '' ?>
</main>

<footer>
    &copy; <?= date('Y') ?> Academic Information System
</footer>

</body>
</html>
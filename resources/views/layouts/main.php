
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'AIS') ?></title>

    <style>
        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 10px;
        }

        nav > a {
            text-decoration: none;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-button {
            background: none;
            border: none;
            font: inherit;
            cursor: pointer;
            padding: 0;
            color: blue;
            text-decoration: underline;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            min-width: 200px;
            border: 1px solid #ccc;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
            z-index: 1000;
        }

        .dropdown-content a {
            display: block;
            padding: 10px;
            color: black;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background-color: #eee;
        }

        .dropdown:hover .dropdown-content,
        .dropdown:focus-within .dropdown-content {
            display: block;
        }
    </style>
</head>

<body>

    <header>
        <h1>Academic Information System</h1>
        <p>AIS Management Portal</p>
    </header>

    <nav>

    <?php if (isset($_SESSION['user_id'])): ?>

        <a href="/AIS/dashboard">Dashboard</a>

        <!-- Student Management Dropdown -->
        <div class="dropdown">

            <button type="button" class="dropdown-button">
                Student Management ▼
            </button>

            <div class="dropdown-content">

                <a href="/AIS/students">Students</a>

                <a href="/AIS/departments">Departments</a>

                <a href="/AIS/programs">Programs</a>

            </div>
        </div>

        <!-- Academic Management Dropdown -->
        <div class="dropdown">

            <button type="button" class="dropdown-button">
                Academic Management ▼
            </button>

            <div class="dropdown-content">

                <a href="/AIS/subjects">Subjects</a>

                <a href="/AIS/curriculum">Curriculum</a>

                <a href="/AIS/sections">Sections</a>

                <a href="/AIS/class-schedules">Class Schedules</a>

                <a href="/AIS/academic-calendar">Academic Calendar</a>

            </div>
        </div>

        <!-- Enrollment Dropdown -->
        <div class="dropdown">

            <button type="button" class="dropdown-button">
                Enrollment ▼
            </button>

            <div class="dropdown-content">

                <a href="/AIS/enrollments">
                    Enrollment Management
                </a>

            </div>
        </div>

        <!-- Grades Dropdown -->
        <div class="dropdown">

            <button type="button" class="dropdown-button">
                Grades ▼
            </button>

            <div class="dropdown-content">

                <a href="/AIS/grades">
                    Grade Management
                </a>

                <a href="/AIS/grades/academic-standing">
                    Academic Standing
                </a>

                <a href="/AIS/grades/report-of-grades">
                    Report of Grades
                </a>

            </div>
        </div>

        <!-- Financial Management Dropdown -->
        <div class="dropdown">

            <button type="button" class="dropdown-button">
                Financial Management ▼
            </button>

            <div class="dropdown-content">

                <a href="/AIS/assessments">
                    Assessment of Fees
                </a>

                <a href="/AIS/payments">
                    Payment Management
                </a>

                <a href="/AIS/payments/balance-monitoring">
                    Balance Monitoring
                </a>

                <a href="/AIS/payments/history">
                    Payment History
                </a>

                <a href="/AIS/payments">
                    Official Receipt
                </a>

            </div>
        </div>

        <a href="/AIS/index.php">Home</a>

        <a href="/AIS/about">About</a>

        <form action="/AIS/logout" method="POST" style="display: inline;">
            <button type="submit">Logout</button>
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
        <p>
            &copy; <?= date('Y') ?>
            Academic Information System. All rights reserved.
        </p>
    </footer>

</body>
</html>

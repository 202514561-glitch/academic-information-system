
<?php
/** @var string $title */
/** @var string $username */
/** @var int $role_id */

$currentRoleId = (int) ($role_id ?? 0);
$username = $username ?? 'User';

$roleNames = [
    1 => 'Super Administrator',
    2 => 'Registrar',
    3 => 'Academic Administrator',
    4 => 'Faculty',
    5 => 'Student',
    6 => 'Cashier'
];

$roleName = $roleNames[$currentRoleId] ?? 'User';

$dashboardCards = [];

switch ($currentRoleId) {

    // SUPER ADMINISTRATOR
    case 1:
        $dashboardCards = [
            [
                'title' => 'Students',
                'description' => 'Manage student records',
                'url' => '/AIS/students'
            ],
            [
                'title' => 'Departments',
                'description' => 'Manage academic departments',
                'url' => '/AIS/departments'
            ],
            [
                'title' => 'Programs',
                'description' => 'Manage academic programs',
                'url' => '/AIS/programs'
            ],
            [
                'title' => 'Subjects',
                'description' => 'Manage subjects',
                'url' => '/AIS/subjects'
            ],
            [
                'title' => 'Curriculum',
                'description' => 'Manage curriculum',
                'url' => '/AIS/curriculum'
            ],
            [
                'title' => 'Sections',
                'description' => 'Manage class sections',
                'url' => '/AIS/sections'
            ],
            [
                'title' => 'Enrollments',
                'description' => 'Manage student enrollments',
                'url' => '/AIS/enrollments'
            ],
            [
                'title' => 'Class Schedules',
                'description' => 'Manage class schedules',
                'url' => '/AIS/class-schedules'
            ],
            [
                'title' => 'Academic Calendar',
                'description' => 'Manage academic calendar',
                'url' => '/AIS/academic-calendar'
            ],
            [
                'title' => 'Grades',
                'description' => 'Manage student grades',
                'url' => '/AIS/grades'
            ],
            [
                'title' => 'Assessment of Fees',
                'description' => 'Manage student assessments',
                'url' => '/AIS/assessments'
            ],
            [
                'title' => 'Payment Management',
                'description' => 'Manage student payments',
                'url' => '/AIS/payments'
            ],
            [
                'title' => 'Balance Monitoring',
                'description' => 'Monitor outstanding balances',
                'url' => '/AIS/payments/balance-monitoring'
            ],
            [
                'title' => 'User Management',
                'description' => 'Manage system accounts',
                'url' => '/AIS/users'
            ],
            [
                'title' => 'Reports & Analytics',
                'description' => 'View system reports and analytics',
                'url' => '/AIS/reports/analytics'
            ]
        ];
        break;

    // REGISTRAR
    case 2:
        $dashboardCards = [
            [
                'title' => 'Students',
                'description' => 'View and manage student records',
                'url' => '/AIS/students'
            ],
            [
                'title' => 'Enrollments',
                'description' => 'Manage student enrollment',
                'url' => '/AIS/enrollments'
            ],
            [
                'title' => 'Enrollment Report',
                'description' => 'View enrollment reports',
                'url' => '/AIS/reports/enrollment'
            ],
            [
                'title' => 'Student Masterlist',
                'description' => 'View student masterlist',
                'url' => '/AIS/reports/masterlist'
            ],
            [
                'title' => 'Analytics',
                'description' => 'View enrollment analytics',
                'url' => '/AIS/reports/analytics'
            ]
        ];
        break;

    // ACADEMIC ADMINISTRATOR
    case 3:
        $dashboardCards = [
            [
                'title' => 'Departments',
                'description' => 'Manage academic departments',
                'url' => '/AIS/departments'
            ],
            [
                'title' => 'Programs',
                'description' => 'Manage academic programs',
                'url' => '/AIS/programs'
            ],
            [
                'title' => 'Subjects',
                'description' => 'Manage academic subjects',
                'url' => '/AIS/subjects'
            ],
            [
                'title' => 'Curriculum',
                'description' => 'Manage curriculum',
                'url' => '/AIS/curriculum'
            ],
            [
                'title' => 'Sections',
                'description' => 'Manage class sections',
                'url' => '/AIS/sections'
            ],
            [
                'title' => 'Class Schedules',
                'description' => 'Manage class schedules',
                'url' => '/AIS/class-schedules'
            ],
            [
                'title' => 'Academic Calendar',
                'description' => 'Manage academic calendar',
                'url' => '/AIS/academic-calendar'
            ],
            [
                'title' => 'Grades',
                'description' => 'View and manage grades',
                'url' => '/AIS/grades'
            ],
            [
                'title' => 'Enrollment Report',
                'description' => 'View enrollment reports',
                'url' => '/AIS/reports/enrollment'
            ],
            [
                'title' => 'Student Masterlist',
                'description' => 'View student masterlist',
                'url' => '/AIS/reports/masterlist'
            ],
            [
                'title' => 'Grade Report',
                'description' => 'View grade reports',
                'url' => '/AIS/reports/grades'
            ],
            [
                'title' => 'Analytics',
                'description' => 'View academic analytics',
                'url' => '/AIS/reports/analytics'
            ]
        ];
        break;

    // FACULTY
    case 4:
        $dashboardCards = [
            [
                'title' => 'Class Schedules',
                'description' => 'View class schedules',
                'url' => '/AIS/class-schedules'
            ],
            [
                'title' => 'Grades',
                'description' => 'Manage student grades',
                'url' => '/AIS/grades'
            ],
            [
                'title' => 'Academic Standing',
                'description' => 'View academic standing',
                'url' => '/AIS/grades/academic-standing'
            ],
            [
                'title' => 'Report of Grades',
                'description' => 'View report of grades',
                'url' => '/AIS/grades/report-of-grades'
            ],
            [
                'title' => 'Grade Report',
                'description' => 'View grade reports',
                'url' => '/AIS/reports/grades'
            ]
        ];
        break;

    // STUDENT
    case 5:
        $dashboardCards = [
            [
                'title' => 'My Profile',
                'description' => 'View student information',
                'url' => '#'
            ],
            [
                'title' => 'My Enrollment',
                'description' => 'View enrollment information',
                'url' => '#'
            ],
            [
                'title' => 'My Grades',
                'description' => 'View grades',
                'url' => '#'
            ],
            [
                'title' => 'My Assessment',
                'description' => 'View assessment information',
                'url' => '#'
            ],
            [
                'title' => 'My Payments',
                'description' => 'View payment information',
                'url' => '#'
            ]
        ];
        break;

    // CASHIER
    case 6:
        $dashboardCards = [
            [
                'title' => 'Assessment of Fees',
                'description' => 'View and manage student assessments',
                'url' => '/AIS/assessments'
            ],
            [
                'title' => 'Payment Management',
                'description' => 'Record and manage student payments',
                'url' => '/AIS/payments'
            ],
            [
                'title' => 'Balance Monitoring',
                'description' => 'Monitor unpaid student balances',
                'url' => '/AIS/payments/balance-monitoring'
            ],
            [
                'title' => 'Payment History',
                'description' => 'View payment records',
                'url' => '/AIS/payments/history'
            ],
            [
                'title' => 'Financial Report',
                'description' => 'View financial reports',
                'url' => '/AIS/reports/financial'
            ],
            [
                'title' => 'Analytics',
                'description' => 'View financial analytics',
                'url' => '/AIS/reports/analytics'
            ]
        ];
        break;
}
?>

<section class="dashboard-container">

    <div class="dashboard-header">
        <h1>
            Welcome, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>!
        </h1>

        <p>
            <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?> Dashboard
        </p>
    </div>

    <div class="dashboard-cards">

        <?php foreach ($dashboardCards as $card): ?>

            <a
                href="<?= htmlspecialchars($card['url'], ENT_QUOTES, 'UTF-8') ?>"
                class="dashboard-card"
            >

                <h3>
                    <?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p>
                    <?= htmlspecialchars($card['description'], ENT_QUOTES, 'UTF-8') ?>
                </p>

            </a>

        <?php endforeach; ?>

    </div>

</section>

<style>
    .dashboard-container {
        padding: 10px 0;
    }

    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h1 {
        margin-bottom: 8px;
        color: #1f3c88;
    }

    .dashboard-header p {
        color: #666;
        font-size: 16px;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        display: block;
        background: #ffffff;
        padding: 25px;
        border-radius: 10px;
        text-decoration: none;
        color: #333;
        border: 1px solid #e5e7eb;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
    }

    .dashboard-card h3 {
        margin-top: 0;
        margin-bottom: 10px;
        color: #1f3c88;
    }

    .dashboard-card p {
        margin-bottom: 0;
        color: #666;
        line-height: 1.5;
    }

    @media (max-width: 600px) {
        .dashboard-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

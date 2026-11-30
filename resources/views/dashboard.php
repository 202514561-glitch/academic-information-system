
<?php
/** @var string $title */
/** @var string $username */
/** @var int $role_id */
?>

<section class="dashboard-container">

    <div class="dashboard-header">
        <h1>Welcome, <?= htmlspecialchars($username) ?>!</h1>
        <p>Super Administrator Dashboard</p>
    </div>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Students</h3>
            <p>Manage student records</p>
        </div>

        <div class="dashboard-card">
            <h3>Faculty</h3>
            <p>Manage faculty information</p>
        </div>

        <div class="dashboard-card">
            <h3>Courses</h3>
            <p>Manage academic courses</p>
        </div>

        <div class="dashboard-card">
            <h3>Enrollments</h3>
            <p>Manage student enrollments</p>
        </div>

        <div class="dashboard-card">
            <h3>Users</h3>
            <p>Manage system accounts</p>
        </div>

        <div class="dashboard-card">
            <h3>Reports</h3>
            <p>View academic reports</p>
        </div>

    </div>

</section>

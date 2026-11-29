<?php
/** @var string $title */
/** @var array $student */
?>

<section class="students-container">

    <div class="students-header">
        <div>
            <h1>Student Details</h1>
            <p>View complete student information.</p>
        </div>
    </div>

    <div class="student-details">

        <h2>Personal Information</h2>

        <p>
            <strong>Student Number:</strong>
            <?= htmlspecialchars($student['student_number']) ?>
        </p>

        <p>
            <strong>First Name:</strong>
            <?= htmlspecialchars($student['first_name']) ?>
        </p>

        <p>
            <strong>Middle Name:</strong>
            <?= htmlspecialchars($student['middle_name'] ?? 'N/A') ?>
        </p>

        <p>
            <strong>Last Name:</strong>
            <?= htmlspecialchars($student['last_name']) ?>
        </p>

        <p>
            <strong>Birth Date:</strong>
            <?= htmlspecialchars($student['birth_date'] ?? 'N/A') ?>
        </p>

        <p>
            <strong>Email:</strong>
            <?= htmlspecialchars($student['email'] ?? 'N/A') ?>
        </p>

        <p>
            <strong>Contact Number:</strong>
            <?= htmlspecialchars($student['contact_number'] ?? 'N/A') ?>
        </p>

        <h2>Academic Information</h2>

        <p>
            <strong>Program Code:</strong>
            <?= htmlspecialchars($student['program_code']) ?>
        </p>

        <p>
            <strong>Program Name:</strong>
            <?= htmlspecialchars($student['program_name']) ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?= htmlspecialchars($student['department_name']) ?>
        </p>

        <p>
            <strong>Student Status:</strong>
            <?= htmlspecialchars($student['student_status']) ?>
        </p>

        <a href="/AIS/students">Back to Students</a>

    </div>

</section>
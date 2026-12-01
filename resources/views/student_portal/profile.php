<?php

$student = $student ?? null;
$message = $message ?? null;

function profileValue($value): string
{
    return htmlspecialchars((string)($value ?? 'Not provided'), ENT_QUOTES, 'UTF-8');
}

?>

<div class="container" style="max-width: 1000px; margin: 30px auto;">

    <div style="margin-bottom: 25px;">
        <h2>My Student Profile</h2>
        <p>View your personal and academic information.</p>
    </div>

    <?php if (!$student): ?>

        <div class="alert alert-warning"
             style="padding: 15px; background: #fff3cd; color: #856404; border-radius: 8px;">
            <?= profileValue($message ?? 'Student profile not found.') ?>
        </div>

    <?php else: ?>

        <div style="
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        ">

            <div style="
                border-bottom: 1px solid #eee;
                padding-bottom: 20px;
                margin-bottom: 20px;
            ">
                <h3 style="margin-bottom: 8px;">
                    <?= profileValue($student['first_name']) ?>
                    <?= profileValue($student['middle_name']) ?>
                    <?= profileValue($student['last_name']) ?>
                </h3>

                <p style="margin: 0; color: #666;">
                    Student Number:
                    <strong><?= profileValue($student['student_number']) ?></strong>
                </p>

                <p style="margin-top: 10px;">
                    <span style="
                        display: inline-block;
                        padding: 6px 12px;
                        background: #e8f5e9;
                        color: #256029;
                        border-radius: 20px;
                        font-size: 13px;
                        font-weight: bold;
                    ">
                        <?= profileValue(ucwords($student['student_status'])) ?>
                    </span>
                </p>
            </div>

            <h4 style="margin-bottom: 20px;">Personal Information</h4>

            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            ">

                <div>
                    <label style="color: #777;">First Name</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['first_name']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Middle Name</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['middle_name']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Last Name</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['last_name']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Birth Date</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['birth_date']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Email Address</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['email']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Contact Number</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['contact_number']) ?>
                    </div>
                </div>

            </div>

            <hr style="margin: 25px 0; border: 0; border-top: 1px solid #eee;">

            <h4 style="margin-bottom: 20px;">Academic Information</h4>

            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
            ">

                <div>
                    <label style="color: #777;">Program Code</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['program_code']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Program Name</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['program_name']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Department</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['department_name']) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Student Status</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue(ucwords($student['student_status'])) ?>
                    </div>
                </div>

                <div>
                    <label style="color: #777;">Date Registered</label>
                    <div style="font-weight: 600; margin-top: 5px;">
                        <?= profileValue($student['created_at']) ?>
                    </div>
                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

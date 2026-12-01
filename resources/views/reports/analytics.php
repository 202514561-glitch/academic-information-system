<?php

$totalEnrollments = $totalEnrollments ?? 0;
$approvedEnrollments = $approvedEnrollments ?? 0;
$pendingEnrollments = $pendingEnrollments ?? 0;
$rejectedEnrollments = $rejectedEnrollments ?? 0;
$cancelledEnrollments = $cancelledEnrollments ?? 0;

$programAnalytics = $programAnalytics ?? [];
$yearLevelAnalytics = $yearLevelAnalytics ?? [];
$schoolYearAnalytics = $schoolYearAnalytics ?? [];
$semesterAnalytics = $semesterAnalytics ?? [];

$statusData = [
    'Approved' => $approvedEnrollments,
    'Pending' => $pendingEnrollments,
    'Rejected' => $rejectedEnrollments,
    'Cancelled' => $cancelledEnrollments
];

function analyticsBarWidth(float $value, float $max): float
{
    if ($max <= 0) {
        return 0;
    }

    return min(100, ($value / $max) * 100);
}

?>

<div class="container">

    <h2>Academic / Enrollment Analytics</h2>

    <p>Enrollment statistics, distribution and academic trends</p>

    <!-- SUMMARY CARDS -->

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
        gap:15px;
        margin-bottom:30px;
    ">

        <div style="border:1px solid #ddd;padding:20px;border-radius:10px;">
            <h4>Total Enrollments</h4>
            <h2><?= number_format($totalEnrollments) ?></h2>
        </div>

        <div style="border:1px solid #ddd;padding:20px;border-radius:10px;">
            <h4>Approved</h4>
            <h2><?= number_format($approvedEnrollments) ?></h2>
        </div>

        <div style="border:1px solid #ddd;padding:20px;border-radius:10px;">
            <h4>Pending</h4>
            <h2><?= number_format($pendingEnrollments) ?></h2>
        </div>

        <div style="border:1px solid #ddd;padding:20px;border-radius:10px;">
            <h4>Rejected</h4>
            <h2><?= number_format($rejectedEnrollments) ?></h2>
        </div>

        <div style="border:1px solid #ddd;padding:20px;border-radius:10px;">
            <h4>Cancelled</h4>
            <h2><?= number_format($cancelledEnrollments) ?></h2>
        </div>

    </div>

    <!-- ENROLLMENT STATUS -->

    <div style="
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    ">

        <h3>Enrollment Status Distribution</h3>

        <?php foreach ($statusData as $status => $count): ?>

            <?php
            $percentage = $totalEnrollments > 0
                ? ($count / $totalEnrollments) * 100
                : 0;
            ?>

            <div style="margin-bottom:20px;">

                <div style="
                    display:flex;
                    justify-content:space-between;
                    margin-bottom:5px;
                ">

                    <strong><?= htmlspecialchars($status) ?></strong>

                    <span>
                        <?= number_format($count) ?>
                        (<?= number_format($percentage, 1) ?>%)
                    </span>

                </div>

                <div style="
                    background:#eee;
                    width:100%;
                    height:22px;
                    border-radius:5px;
                    overflow:hidden;
                ">

                    <div style="
                        background:#64748b;
                        width:<?= $percentage ?>%;
                        height:22px;
                    "></div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

    <!-- PROGRAM ANALYTICS -->

    <div style="
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    ">

        <h3>Enrollment per Program</h3>

        <?php

        $maxProgram = 0;

        foreach ($programAnalytics as $item) {
            $maxProgram = max(
                $maxProgram,
                (int) $item['total_enrollments']
            );
        }

        ?>

        <?php if (empty($programAnalytics)): ?>

            <p>No program enrollment data available.</p>

        <?php else: ?>

            <?php foreach ($programAnalytics as $item): ?>

                <?php
                $count = (int) $item['total_enrollments'];
                $width = analyticsBarWidth($count, $maxProgram);
                ?>

                <div style="margin-bottom:20px;">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:5px;
                    ">

                        <strong>
                            <?= htmlspecialchars($item['program_code']) ?>
                            -
                            <?= htmlspecialchars($item['program_name']) ?>
                        </strong>

                        <span><?= number_format($count) ?></span>

                    </div>

                    <div style="
                        background:#eee;
                        height:22px;
                        border-radius:5px;
                        overflow:hidden;
                    ">

                        <div style="
                            background:#64748b;
                            width:<?= $width ?>%;
                            height:22px;
                        "></div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- YEAR LEVEL ANALYTICS -->

    <div style="
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    ">

        <h3>Enrollment per Year Level</h3>

        <?php

        $maxYear = 0;

        foreach ($yearLevelAnalytics as $item) {
            $maxYear = max(
                $maxYear,
                (int) $item['total_enrollments']
            );
        }

        ?>

        <?php if (empty($yearLevelAnalytics)): ?>

            <p>No year-level data available.</p>

        <?php else: ?>

            <?php foreach ($yearLevelAnalytics as $item): ?>

                <?php
                $count = (int) $item['total_enrollments'];
                $width = analyticsBarWidth($count, $maxYear);
                ?>

                <div style="margin-bottom:20px;">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:5px;
                    ">

                        <strong>
                            Year <?= htmlspecialchars((string) $item['year_level']) ?>
                        </strong>

                        <span><?= number_format($count) ?></span>

                    </div>

                    <div style="
                        background:#eee;
                        height:22px;
                        border-radius:5px;
                        overflow:hidden;
                    ">

                        <div style="
                            background:#64748b;
                            width:<?= $width ?>%;
                            height:22px;
                        "></div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- SCHOOL YEAR ANALYTICS -->

    <div style="
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    ">

        <h3>Enrollment per School Year</h3>

        <?php

        $maxSchoolYear = 0;

        foreach ($schoolYearAnalytics as $item) {
            $maxSchoolYear = max(
                $maxSchoolYear,
                (int) $item['total_enrollments']
            );
        }

        ?>

        <?php if (empty($schoolYearAnalytics)): ?>

            <p>No school year data available.</p>

        <?php else: ?>

            <?php foreach ($schoolYearAnalytics as $item): ?>

                <?php
                $count = (int) $item['total_enrollments'];
                $width = analyticsBarWidth($count, $maxSchoolYear);
                ?>

                <div style="margin-bottom:20px;">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:5px;
                    ">

                        <strong>
                            <?= htmlspecialchars($item['school_year']) ?>
                        </strong>

                        <span><?= number_format($count) ?></span>

                    </div>

                    <div style="
                        background:#eee;
                        height:22px;
                        border-radius:5px;
                        overflow:hidden;
                    ">

                        <div style="
                            background:#64748b;
                            width:<?= $width ?>%;
                            height:22px;
                        "></div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- SEMESTER ANALYTICS -->

    <div style="
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        margin-bottom:30px;
    ">

        <h3>Enrollment per Semester</h3>

        <?php

        $maxSemester = 0;

        foreach ($semesterAnalytics as $item) {
            $maxSemester = max(
                $maxSemester,
                (int) $item['total_enrollments']
            );
        }

        ?>

        <?php if (empty($semesterAnalytics)): ?>

            <p>No semester data available.</p>

        <?php else: ?>

            <?php foreach ($semesterAnalytics as $item): ?>

                <?php
                $count = (int) $item['total_enrollments'];
                $width = analyticsBarWidth($count, $maxSemester);
                ?>

                <div style="margin-bottom:20px;">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        margin-bottom:5px;
                    ">

                        <strong>
                            <?= htmlspecialchars($item['school_year']) ?>
                            -
                            <?= htmlspecialchars($item['semester_name']) ?>
                        </strong>

                        <span><?= number_format($count) ?></span>

                    </div>

                    <div style="
                        background:#eee;
                        height:22px;
                        border-radius:5px;
                        overflow:hidden;
                    ">

                        <div style="
                            background:#64748b;
                            width:<?= $width ?>%;
                            height:22px;
                        "></div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <!-- PRINT -->

    <div style="margin-bottom:20px;">

        <button type="button" onclick="window.print()">
            Print Analytics Report
        </button>

    </div>

</div>

<style>

@media print {

    nav,
    button,
    a {
        display:none !important;
    }

    body {
        font-size:11px;
    }

    .container {
        width:100%;
        max-width:100%;
    }

    h2 {
        font-size:18px;
    }

    h3 {
        font-size:14px;
    }

}

</style>
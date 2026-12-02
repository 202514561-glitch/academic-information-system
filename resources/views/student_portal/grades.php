
<?php
$grades = $grades ?? [];

$groupedGrades = [];

foreach ($grades as $grade) {
    $schoolYear = $grade['school_year'] ?? 'N/A';
    $semester = $grade['semester_name'] ?? 'N/A';

    $groupKey = $schoolYear . ' - ' . $semester;

    if (!isset($groupedGrades[$groupKey])) {
        $groupedGrades[$groupKey] = [];
    }

    $groupedGrades[$groupKey][] = $grade;
}

function studentGradeStatus($remarks): string
{
    $remarks = strtolower(trim((string) $remarks));

    if ($remarks === '') {
        return 'Pending';
    }

    if (str_contains($remarks, 'pass')) {
        return 'Passed';
    }

    if (str_contains($remarks, 'fail')) {
        return 'Failed';
    }

    return ucfirst($remarks);
}
?>

<div class="container-fluid">

    <div class="mb-4">
        <h2>My Grades</h2>
        <p class="text-muted">
            View your academic grades and subject results.
        </p>
    </div>

    <?php if (empty($grades)): ?>

        <div class="alert alert-info">
            <h5>No Grades Available</h5>
            <p class="mb-0">
                Your grades will appear here once they have been encoded
                by your instructor.
            </p>
        </div>

    <?php else: ?>

        <?php foreach ($groupedGrades as $groupName => $subjects): ?>

            <div class="card shadow-sm mb-4">

                <div class="card-header bg-primary text-white">
                    <strong>
                        <?= htmlspecialchars($groupName, ENT_QUOTES, 'UTF-8') ?>
                    </strong>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Subject Code</th>
                                    <th>Subject Name</th>
                                    <th>Units</th>
                                    <th>Section</th>
                                    <th>Midterm</th>
                                    <th>Final</th>
                                    <th>Final Grade</th>
                                    <th>Grade Figure</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($subjects as $grade): ?>

                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($grade['subject_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($grade['subject_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars((string) ($grade['units'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($grade['section_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td>
                                            <?= $grade['midterm'] !== null
                                                ? htmlspecialchars((string) $grade['midterm'], ENT_QUOTES, 'UTF-8')
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['final'] !== null
                                                ? htmlspecialchars((string) $grade['final'], ENT_QUOTES, 'UTF-8')
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['final_grade'] !== null
                                                ? htmlspecialchars((string) $grade['final_grade'], ENT_QUOTES, 'UTF-8')
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['grade_figure'] !== null
                                                ? htmlspecialchars((string) $grade['grade_figure'], ENT_QUOTES, 'UTF-8')
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?php
                                            $status = studentGradeStatus($grade['remarks'] ?? '');
                                            ?>

                                            <?php if ($status === 'Passed'): ?>
                                                <span class="badge bg-success">
                                                    Passed
                                                </span>
                                            <?php elseif ($status === 'Failed'): ?>
                                                <span class="badge bg-danger">
                                                    Failed
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

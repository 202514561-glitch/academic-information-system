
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

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>My Grades</h2>
            <p class="text-muted">
                View your academic grades and subject results.
            </p>
        </div>

        <a href="/AIS/student-portal/profile"
           class="btn btn-outline-secondary">
            Back to Profile
        </a>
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
                        <?= htmlspecialchars($groupName) ?>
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
                                            <?= htmlspecialchars($grade['subject_code'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($grade['subject_name'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars((string) ($grade['units'] ?? '')) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($grade['section_code'] ?? '') ?>
                                        </td>

                                        <td>
                                            <?= $grade['midterm'] !== null
                                                ? htmlspecialchars((string) $grade['midterm'])
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['final'] !== null
                                                ? htmlspecialchars((string) $grade['final'])
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['final_grade'] !== null
                                                ? htmlspecialchars((string) $grade['final_grade'])
                                                : '—' ?>
                                        </td>

                                        <td>
                                            <?= $grade['grade_figure'] !== null
                                                ? htmlspecialchars((string) $grade['grade_figure'])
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
                                                    <?= htmlspecialchars($status) ?>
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

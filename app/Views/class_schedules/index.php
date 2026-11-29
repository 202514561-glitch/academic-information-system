
<?php
/** @var array $schedules */
?>

<h2>Class Scheduling</h2>

<p>
    <a href="/AIS/class-schedules/create">Add Class Schedule</a>
</p>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Section</th>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Faculty</th>
            <th>Room</th>
            <th>Days</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if (!empty($schedules)): ?>

            <?php foreach ($schedules as $index => $schedule): ?>
                <tr>
                    <td><?= $index + 1 ?></td>

                    <td>
                        <?= htmlspecialchars($schedule['section_code']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($schedule['subject_code']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($schedule['subject_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $schedule['first_name'] . ' ' . $schedule['last_name']
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($schedule['room'] ?? '') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($schedule['days'] ?? '') ?>
                    </td>

                    <td>
                        <?= date('h:i A', strtotime($schedule['start_time'])) ?>
                    </td>

                    <td>
                        <?= date('h:i A', strtotime($schedule['end_time'])) ?>
                    </td>

                    <td>
                        <a href="/AIS/class-schedules/edit?id=<?= (int) $schedule['schedule_id'] ?>">
                            Edit
                        </a>

                        <form
                            action="/AIS/class-schedules/delete?id=<?= (int) $schedule['schedule_id'] ?>"
                            method="POST"
                            style="display:inline;"
                            onsubmit="return confirm('Are you sure you want to delete this schedule?');"
                        >
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="10" style="text-align:center;">
                    No class schedules found.
                </td>
            </tr>

        <?php endif; ?>
    </tbody>
</table>

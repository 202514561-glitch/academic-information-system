
<?php

require_once __DIR__ . '/../Models/ClassSchedule.php';
require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Core/AuthMiddleware.php';

class ClassScheduleController extends \BaseController
{
    private \ClassSchedule $schedule;

    public function __construct()
    {
        $this->schedule = new \ClassSchedule();
    }

    // Display schedules
    public function index(): void
    {
        \AuthMiddleware::handle();

        $schedules = $this->schedule->getAll();

        $this->view('class_schedules/index', [
            'schedules' => $schedules
        ]);
    }

    // Display create form
    public function create(): void
    {
        \AuthMiddleware::handle();

        $this->view('class_schedules/create', [
            'sections' => $this->schedule->getSections(),
            'subjects' => $this->schedule->getSubjects(),
            'faculty' => $this->schedule->getFaculty()
        ]);
    }

    // Save new schedule
    public function store(): void
    {
        \AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $data = $this->getFormData();

        if (!$this->validate($data)) {
            echo "Invalid schedule information. Please check all fields and select at least one day.";
            return;
        }

        if ($this->schedule->hasConflict(
            $data['section_id'],
            $data['faculty_id'],
            $data['room'],
            $data['days'],
            $data['start_time'],
            $data['end_time']
        )) {
            echo "Schedule conflict detected. Please check section, faculty, room, selected days, and time.";
            return;
        }

        $this->schedule->create($data);

        header('Location: /AIS/class-schedules');
        exit;
    }

    // Display edit form
    public function edit(): void
    {
        \AuthMiddleware::handle();

        $id = (int) ($_GET['id'] ?? 0);

        $schedule = $this->schedule->find($id);

        if (!$schedule) {
            http_response_code(404);
            echo "Schedule not found.";
            return;
        }

        $this->view('class_schedules/edit', [
            'schedule' => $schedule,
            'sections' => $this->schedule->getSections(),
            'subjects' => $this->schedule->getSubjects(),
            'faculty' => $this->schedule->getFaculty()
        ]);
    }

    // Update schedule
    public function update(): void
    {
        \AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $id = (int) ($_GET['id'] ?? 0);

        $existing = $this->schedule->find($id);

        if (!$existing) {
            http_response_code(404);
            echo "Schedule not found.";
            return;
        }

        $data = $this->getFormData();

        if (!$this->validate($data)) {
            echo "Invalid schedule information. Please check all fields and select at least one day.";
            return;
        }

        if ($this->schedule->hasConflict(
            $data['section_id'],
            $data['faculty_id'],
            $data['room'],
            $data['days'],
            $data['start_time'],
            $data['end_time'],
            $id
        )) {
            echo "Schedule conflict detected. Please check section, faculty, room, selected days, and time.";
            return;
        }

        $this->schedule->update($id, $data);

        header('Location: /AIS/class-schedules');
        exit;
    }

    // Delete schedule
    public function delete(): void
    {
        \AuthMiddleware::handle();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $this->schedule->delete($id);
        }

        header('Location: /AIS/class-schedules');
        exit;
    }

    // Get submitted form data
    private function getFormData(): array
    {
        $allowedDays = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday'
        ];

        $submittedDays = $_POST['days'] ?? [];

        if (!is_array($submittedDays)) {
            $submittedDays = [];
        }

        $days = array_values(array_unique(array_filter(
            $submittedDays,
            function ($day) use ($allowedDays) {
                return is_string($day)
                    && in_array($day, $allowedDays, true);
            }
        )));

        return [
            'section_id' => (int) ($_POST['section_id'] ?? 0),
            'subject_id' => (int) ($_POST['subject_id'] ?? 0),
            'faculty_id' => (int) ($_POST['faculty_id'] ?? 0),
            'room' => trim($_POST['room'] ?? ''),
            'days' => $days,
            'start_time' => trim($_POST['start_time'] ?? ''),
            'end_time' => trim($_POST['end_time'] ?? '')
        ];
    }

    // Validate schedule information
    private function validate(array $data): bool
    {
        $allowedDays = [
            'Monday',
            'Tuesday',
            'Wednesday',
            'Thursday',
            'Friday',
            'Saturday',
            'Sunday'
        ];

        if (
            $data['section_id'] <= 0 ||
            $data['subject_id'] <= 0 ||
            $data['faculty_id'] <= 0 ||
            empty($data['days']) ||
            count(array_diff($data['days'], $allowedDays)) > 0 ||
            $data['start_time'] === '' ||
            $data['end_time'] === '' ||
            $data['start_time'] >= $data['end_time']
        ) {
            return false;
        }

        return true;
    }
}

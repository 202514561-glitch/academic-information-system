
<?php

require_once __DIR__ . '/../Core/Database.php';

class Assessment
{
    private PDO $db;

    public function __construct()
    {
        $this->db = \Database::connect();
    }

    // Get all assessments
    public function getAll(): array
    {
        $sql = "
            SELECT
                a.*,
                e.enrollment_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sec.section_code
            FROM assessments a
            INNER JOIN enrollments e
                ON a.enrollment_id = e.enrollment_id
            INNER JOIN students s
                ON e.student_id = s.student_id
            INNER JOIN sections sec
                ON e.section_id = sec.section_id
            ORDER BY a.assessment_date DESC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get approved enrollments
    public function getEnrollments(): array
    {
        $sql = "
            SELECT
                e.enrollment_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sec.section_code
            FROM enrollments e
            INNER JOIN students s
                ON e.student_id = s.student_id
            INNER JOIN sections sec
                ON e.section_id = sec.section_id
            WHERE e.enrollment_status = 'approved'
            ORDER BY s.last_name ASC, s.first_name ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find assessment
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM assessments
            WHERE assessment_id = ?
        ");

        $stmt->execute([$id]);

        $assessment = $stmt->fetch(PDO::FETCH_ASSOC);

        return $assessment ?: null;
    }

    // Create assessment
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO assessments (
                enrollment_id,
                total_amount,
                assessment_date,
                remarks
            ) VALUES (?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['enrollment_id'],
            $data['total_amount'],
            $data['assessment_date'],
            $data['remarks']
        ]);
    }

    // Update assessment
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE assessments
            SET
                enrollment_id = ?,
                total_amount = ?,
                assessment_date = ?,
                remarks = ?
            WHERE assessment_id = ?
        ");

        return $stmt->execute([
            $data['enrollment_id'],
            $data['total_amount'],
            $data['assessment_date'],
            $data['remarks'],
            $id
        ]);
    }

    // Delete assessment
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM assessments
            WHERE assessment_id = ?
        ");

        return $stmt->execute([$id]);
    }
}

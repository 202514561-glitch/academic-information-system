
<?php

class Grade
{
    private PDO $db;

    public function __construct()
    {
        $this->db = \Database::connect();
    }

    // Display all grades
    public function getAll(): array
    {
        $sql = "
            SELECT
                g.*,
                ed.enrollment_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sub.subject_code,
                sub.subject_name,
                sec.section_code
            FROM grades g
            INNER JOIN enrollment_details ed
                ON g.enrollment_detail_id = ed.enrollment_detail_id
            INNER JOIN enrollments e
                ON ed.enrollment_id = e.enrollment_id
            INNER JOIN students s
                ON e.student_id = s.student_id
            INNER JOIN subjects sub
                ON ed.subject_id = sub.subject_id
            INNER JOIN sections sec
                ON e.section_id = sec.section_id
            ORDER BY s.last_name ASC, sub.subject_code ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get academic standing of all approved students
    public function getAcademicStanding(): array
    {
        $sql = "
            SELECT
                s.student_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sec.section_code,

                COUNT(ed.enrollment_detail_id) AS total_subjects,

                SUM(
                    CASE
                        WHEN g.remarks = 'PASSED' THEN 1
                        ELSE 0
                    END
                ) AS passed_subjects,

                SUM(
                    CASE
                        WHEN g.remarks = 'FAILED' THEN 1
                        ELSE 0
                    END
                ) AS failed_subjects,

                SUM(
                    CASE
                        WHEN g.grade_id IS NULL THEN 1
                        ELSE 0
                    END
                ) AS incomplete_subjects

            FROM enrollments e

            INNER JOIN students s
                ON e.student_id = s.student_id

            INNER JOIN sections sec
                ON e.section_id = sec.section_id

            INNER JOIN enrollment_details ed
                ON e.enrollment_id = ed.enrollment_id

            LEFT JOIN grades g
                ON ed.enrollment_detail_id = g.enrollment_detail_id

            WHERE e.enrollment_status = 'approved'

            GROUP BY
                s.student_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sec.section_id,
                sec.section_code

            ORDER BY
                s.last_name ASC,
                s.first_name ASC
        ";

        $stmt = $this->db->query($sql);

        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($students as &$student) {

            if ((int) $student['incomplete_subjects'] > 0) {
                $student['academic_standing'] = 'INCOMPLETE';
            } elseif ((int) $student['failed_subjects'] > 0) {
                $student['academic_standing'] = 'AT RISK';
            } else {
                $student['academic_standing'] = 'GOOD STANDING';
            }
        }

        unset($student);

        return $students;
    }

    // Get approved enrolled subjects available for grading
    public function getEnrolledSubjects(): array
    {
        $sql = "
            SELECT
                ed.enrollment_detail_id,
                e.enrollment_id,
                s.student_number,
                s.first_name,
                s.last_name,
                sub.subject_code,
                sub.subject_name,
                sec.section_code
            FROM enrollment_details ed
            INNER JOIN enrollments e
                ON ed.enrollment_id = e.enrollment_id
            INNER JOIN students s
                ON e.student_id = s.student_id
            INNER JOIN subjects sub
                ON ed.subject_id = sub.subject_id
            INNER JOIN sections sec
                ON e.section_id = sec.section_id
            WHERE e.enrollment_status = 'approved'
            ORDER BY s.last_name ASC, sub.subject_code ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find grade by ID
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM grades
            WHERE grade_id = ?
        ");

        $stmt->execute([$id]);

        $grade = $stmt->fetch(PDO::FETCH_ASSOC);

        return $grade ?: null;
    }

    // Find grade by enrolled subject
    public function findByEnrollmentDetail(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM grades
            WHERE enrollment_detail_id = ?
        ");

        $stmt->execute([$id]);

        $grade = $stmt->fetch(PDO::FETCH_ASSOC);

        return $grade ?: null;
    }

    // Create grade
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("
            INSERT INTO grades (
                enrollment_detail_id,
                midterm,
                final,
                final_grade,
                grade_figure,
                remarks
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");

        return $stmt->execute([
            $data['enrollment_detail_id'],
            $data['midterm'],
            $data['final'],
            $data['final_grade'],
            $data['grade_figure'],
            $data['remarks']
        ]);
    }

    // Update grade
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE grades
            SET
                midterm = ?,
                final = ?,
                final_grade = ?,
                grade_figure = ?,
                remarks = ?
            WHERE grade_id = ?
        ");

        return $stmt->execute([
            $data['midterm'],
            $data['final'],
            $data['final_grade'],
            $data['grade_figure'],
            $data['remarks'],
            $id
        ]);
    }

    // Delete grade
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            DELETE FROM grades
            WHERE grade_id = ?
        ");

        return $stmt->execute([$id]);
    }

    // ==========================================
    // STUDENT PORTAL - MY GRADES
    // GET GRADES OF THE LOGGED-IN STUDENT ONLY
    // ==========================================

    public function getMyGrades(int $userId): array
    {
        $sql = "
            SELECT
                s.student_number,
                s.first_name,
                s.last_name,

                sub.subject_code,
                sub.subject_name,
                sub.units,

                sec.section_code,

                sem.semester_name,
                sy.school_year,

                e.enrollment_status,

                g.midterm,
                g.final,
                g.final_grade,
                g.grade_figure,
                g.remarks

            FROM students s

            INNER JOIN enrollments e
                ON s.student_id = e.student_id

            INNER JOIN enrollment_details ed
                ON e.enrollment_id = ed.enrollment_id

            INNER JOIN subjects sub
                ON ed.subject_id = sub.subject_id

            INNER JOIN sections sec
                ON e.section_id = sec.section_id

            INNER JOIN semesters sem
                ON e.semester_id = sem.semester_id

            INNER JOIN school_years sy
                ON e.school_year_id = sy.school_year_id

            LEFT JOIN grades g
                ON ed.enrollment_detail_id = g.enrollment_detail_id

            WHERE s.user_id = ?
              AND e.enrollment_status = 'approved'

            ORDER BY
                sy.school_year DESC,
                sem.semester_name DESC,
                sub.subject_code ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

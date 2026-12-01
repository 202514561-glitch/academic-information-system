<?php

class Student
{
    private PDO $db;

    public function __construct()
    {
        $this->db = \Database::connect();
    }

    // Get all students with program and department
    public function getAll(): array
    {
        $sql = "SELECT
                    s.*,
                    p.program_code,
                    p.program_name,
                    d.department_name
                FROM students s
                INNER JOIN programs p
                    ON s.program_id = p.program_id
                INNER JOIN departments d
                    ON p.department_id = d.department_id
                ORDER BY s.student_id DESC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Get student by ID
    public function find(int $id): array|false
    {
        $sql = "SELECT *
                FROM students
                WHERE student_id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Get active programs for student form
    public function getPrograms(): array
    {
        $sql = "SELECT
                    program_id,
                    program_code,
                    program_name
                FROM programs
                WHERE program_status = 'active'
                ORDER BY program_name ASC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Create a new student
    public function create(array $data): bool
    {
        $sql = "INSERT INTO students (
                    program_id,
                    student_number,
                    first_name,
                    middle_name,
                    last_name,
                    birth_date,
                    email,
                    contact_number,
                    student_status
                ) VALUES (
                    :program_id,
                    :student_number,
                    :first_name,
                    :middle_name,
                    :last_name,
                    :birth_date,
                    :email,
                    :contact_number,
                    :student_status
                )";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':program_id' => $data['program_id'],
            ':student_number' => $data['student_number'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'] ?: null,
            ':last_name' => $data['last_name'],
            ':birth_date' => $data['birth_date'] ?: null,
            ':email' => $data['email'] ?: null,
            ':contact_number' => $data['contact_number'] ?: null,
            ':student_status' => $data['student_status']
        ]);
    }

    // Get student details with program and department
    public function getStudentDetails(int $id): array|false
    {
        $sql = "SELECT
                    s.*,
                    p.program_code,
                    p.program_name,
                    d.department_name
                FROM students s
                INNER JOIN programs p
                    ON s.program_id = p.program_id
                INNER JOIN departments d
                    ON p.department_id = d.department_id
                WHERE s.student_id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch();
    }

    // Update student information
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE students SET
                    program_id = :program_id,
                    student_number = :student_number,
                    first_name = :first_name,
                    middle_name = :middle_name,
                    last_name = :last_name,
                    birth_date = :birth_date,
                    email = :email,
                    contact_number = :contact_number,
                    student_status = :student_status
                WHERE student_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':program_id' => $data['program_id'],
            ':student_number' => $data['student_number'],
            ':first_name' => $data['first_name'],
            ':middle_name' => $data['middle_name'] ?: null,
            ':last_name' => $data['last_name'],
            ':birth_date' => $data['birth_date'] ?: null,
            ':email' => $data['email'] ?: null,
            ':contact_number' => $data['contact_number'] ?: null,
            ':student_status' => $data['student_status'],
            ':id' => $id
        ]);
    }

    // Delete student
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students
                WHERE student_id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

    // Get logged-in student's own profile
    public function getMyProfile(int $userId): array|false
    {
        $sql = "SELECT
                    s.student_id,
                    s.user_id,
                    s.student_number,
                    s.first_name,
                    s.middle_name,
                    s.last_name,
                    s.birth_date,
                    s.email,
                    s.contact_number,
                    s.student_status,
                    s.created_at,
                    p.program_code,
                    p.program_name,
                    d.department_name
                FROM students s
                INNER JOIN programs p
                    ON s.program_id = p.program_id
                INNER JOIN departments d
                    ON p.department_id = d.department_id
                WHERE s.user_id = :user_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetch();
    }
}

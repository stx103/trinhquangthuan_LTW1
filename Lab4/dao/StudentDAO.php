<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Student.php';

class StudentDAO
{
    private mysqli $conn;
    public function __construct() { $this->conn = (new Database())->getConnection(); }
    public function close(): void { $this->conn->close(); }

    private function mapRow(array $row): Student
    {
        $student = new Student((string)$row['studentcode'], (string)$row['fullname'], $row['phone'] !== null ? (string)$row['phone'] : null, (string)$row['gender']);
        $student->id = (int)$row['id'];
        $student->createdAt = (string)$row['created_at'];
        return $student;
    }

    public function getAll(): array
    {
        $result = $this->conn->query('SELECT * FROM students ORDER BY id DESC');
        $students = [];
        while ($row = $result->fetch_assoc()) $students[] = $this->mapRow($row);
        $result->free();
        return $students;
    }

    public function getById(int $id): ?Student
    {
        $stmt = $this->conn->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? $this->mapRow($row) : null;
    }

    public function insert(Student $student): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO students (studentcode, fullname, phone, gender) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $student->studentCode, $student->fullName, $student->phone, $student->gender);
        $ok = $stmt->execute(); $stmt->close(); return $ok;
    }

    public function update(Student $student): bool
    {
        $stmt = $this->conn->prepare('UPDATE students SET studentcode = ?, fullname = ?, phone = ?, gender = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $student->studentCode, $student->fullName, $student->phone, $student->gender, $student->id);
        $ok = $stmt->execute(); $stmt->close(); return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM students WHERE id = ?');
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute(); $deleted = $stmt->affected_rows > 0; $stmt->close(); return $ok && $deleted;
    }
}

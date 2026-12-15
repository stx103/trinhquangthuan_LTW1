<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/DatabasePDO.php';
require_once __DIR__ . '/../Lab4/models/Student.php';

final class StudentDAOPDO
{
    private PDO $conn;
    public function __construct(?PDO $connection = null) { $this->conn = $connection ?? DatabasePDO::getConnection(); }

    private function mapRow(array $row): Student
    {
        $student = new Student((string)$row['studentcode'], (string)$row['fullname'], isset($row['phone']) ? (string)$row['phone'] : null, (string)$row['gender']);
        $student->id = (int)$row['id'];
        $student->createdAt = (string)$row['created_at'];
        return $student;
    }

    public function getAll(): array
    {
        $rows = $this->conn->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
        return array_map(fn(array $row): Student => $this->mapRow($row), $rows);
    }

    public function getById(int $id): ?Student
    {
        $stmt = $this->conn->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]); $row = $stmt->fetch();
        return $row ? $this->mapRow($row) : null;
    }

    public function search(string $keyword): array
    {
        $stmt = $this->conn->prepare('SELECT * FROM students WHERE fullname LIKE :keyword ORDER BY id DESC');
        $stmt->execute(['keyword' => '%' . $keyword . '%']);
        return array_map(fn(array $row): Student => $this->mapRow($row), $stmt->fetchAll());
    }

    public function insert(Student $student): bool
    {
        $stmt = $this->conn->prepare('INSERT INTO students (studentcode, fullname, phone, gender) VALUES (:studentcode, :fullname, :phone, :gender)');
        return $stmt->execute(['studentcode' => $student->studentCode, 'fullname' => $student->fullName, 'phone' => $student->phone, 'gender' => $student->gender]);
    }

    public function update(Student $student): bool
    {
        $stmt = $this->conn->prepare('UPDATE students SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender WHERE id = :id');
        return $stmt->execute(['studentcode' => $student->studentCode, 'fullname' => $student->fullName, 'phone' => $student->phone, 'gender' => $student->gender, 'id' => $student->id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

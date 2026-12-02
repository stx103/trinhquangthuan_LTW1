<?php
declare(strict_types=1);

class Student
{
    public function __construct(
        public string $studentId,
        public string $fullName,
        public string $gender,
        public int $birthYear,
        public float $scoreHtml,
        public float $scoreCss,
        public float $scorePhp,
    ) {}

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAge(): int
    {
        return max(0, (int)date('Y') - $this->birthYear);
    }

    public function getAverage(): float
    {
        return $this->getTotalScore() / 3;
    }

    public function getRank(): string
    {
        $average = $this->getAverage();
        if ($average >= 9) return 'Xuất sắc';
        if ($average >= 8) return 'Giỏi';
        if ($average >= 6.5) return 'Khá';
        if ($average >= 5) return 'Trung bình';
        return 'Yếu';
    }

    // Học bổng: điểm trung bình từ 8.0 và không môn nào dưới 6.5.
    public function getScholarship(): string
    {
        return $this->getAverage() >= 8 && min($this->scoreHtml, $this->scoreCss, $this->scorePhp) >= 6.5 ? 'Đủ điều kiện' : 'Không';
    }

    public function showInfo(): void
    {
        echo '<tr><td>' . lab3Escape($this->studentId) . '</td><td>' . lab3Escape($this->fullName) . '</td><td>' . lab3Escape($this->gender) . '</td><td>' . $this->birthYear . '</td><td>' . $this->getAge() . '</td><td>' . number_format($this->scoreHtml, 1) . '</td><td>' . number_format($this->scoreCss, 1) . '</td><td>' . number_format($this->scorePhp, 1) . '</td><td>' . number_format($this->getTotalScore(), 1) . '</td><td>' . number_format($this->getAverage(), 2) . '</td><td>' . lab3Escape($this->getRank()) . '</td><td>' . lab3Escape($this->getScholarship()) . '</td></tr>';
    }
}

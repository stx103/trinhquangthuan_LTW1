<?php
declare(strict_types=1);

class Student
{
    public ?int $id = null;
    public ?string $createdAt = null;

    public function __construct(
        public string $studentCode,
        public string $fullName,
        public ?string $phone,
        public string $gender,
    ) {}
}

<?php
declare(strict_types=1);

class Database
{
    private string $host = 'localhost';
    private int $port = 3306;
    private string $database = 'trinhquangthuan_mydb1';
    private string $username = 'root';
    private string $password = '';

    public function getConnection(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connection = new mysqli($this->host, $this->username, $this->password, $this->database, $this->port);
        $connection->set_charset('utf8mb4');
        return $connection;
    }
}

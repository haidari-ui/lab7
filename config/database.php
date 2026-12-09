
<?php

class Database
{
    private string $host;
    private string $dbname;
    private string $username;
    private string $password;
    private string $charset = "utf8mb4";

    public function __construct()
    {
        // Read configuration from environment variables.
        // Defaults are for a standard local XAMPP installation.
        $this->host = getenv("DB_HOST") ?: "localhost";
        $this->dbname = getenv("DB_NAME") ?: "student_registration";
        $this->username = getenv("DB_USER") ?: "root";
        $this->password = getenv("DB_PASSWORD") ?: "";
    }

    public function connect(): PDO
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        return new PDO(
            $dsn,
            $this->username,
            $this->password,
            $options
        );
    }
}


<?php

class StudentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function create(
        string $name,
        string $email,
        string $phone,
        string $department
    ): string {

        $sql = "INSERT INTO students
                (name, email, phone, department)
                VALUES
                (:name, :email, :phone, :department)";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":phone" => $phone,
            ":department" => $department
        ]);

        return $this->pdo->lastInsertId();
    }
}

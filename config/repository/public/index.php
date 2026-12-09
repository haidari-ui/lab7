
<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../repositories/StudentRepository.php";

$errors = [];
$success = "";
$studentId = null;

$name = "";
$email = "";
$phone = "";
$department = "";

// Safely escape output before displaying it in HTML.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

try {

    // Establish database connection.
    $database = new Database();
    $pdo = $database->connect();

    // Inject PDO into the repository.
    $studentRepository = new StudentRepository($pdo);

    // Process submitted form.
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // Read and trim submitted values.
        $name = trim($_POST["name"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");
        $department = trim($_POST["department"] ?? "");

        // Validate name.
        if ($name === "") {
            $errors[] = "Name is required.";
        } elseif (mb_strlen($name, "UTF-8") > 100) {
            $errors[] = "Name cannot exceed 100 characters.";
        }

        // Validate email.
        if ($email === "") {
            $errors[] = "Email is required.";
        } elseif (mb_strlen($email, "UTF-8") > 150) {
            $errors[] = "Email cannot exceed 150 characters.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }

        // Validate phone.
        if ($phone === "") {
            $errors[] = "Phone number is required.";
        } elseif (
            strlen($phone) > 20 ||
            !preg_match('/^\+?[0-9][0-9\s().-]{5,18}$/D', $phone)
        ) {
            $errors[] = "Please enter a valid phone number.";
        }

        // Validate department.
        if ($department === "") {
            $errors[] = "Department is required.";
        } elseif (mb_strlen($department, "UTF-8") > 100) {
            $errors[] = "Department cannot exceed 100 characters.";
        }

        // Insert only if all validation passes.
        if (empty($errors)) {

            try {

                $studentId = $studentRepository->create(
                    $name,
                    $email,
                    $phone,
                    $department
                );

                $success = "Student registered successfully!";

                // Clear the form after successful registration.
                $name = "";
                $email = "";
                $phone = "";
                $department = "";

            } catch (PDOException $e) {

                // Never display the raw database error.
                error_log("Student registration error: " . $e->getMessage());

                // MySQL integrity constraint violation.
                if ($e->getCode() === "23000") {
                    $errors[] = "This email address is already registered.";
                } else {
                    $errors[] = "Unable to register student. Please try again.";
                }
            }
        }
    }

} catch (PDOException $e) {

    // Log technical details privately.
    error_log("Database connection error: " . $e->getMessage());

    // Display only a safe message.
    $errors[] = "The application is temporarily unavailable. Please try again later.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration System</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 500px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input:focus {
            outline: 2px solid #93c5fd;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Student Registration</h2>

    <!-- Display validation or database errors -->
    <?php if (!empty($errors)): ?>

        <div class="errors">

            <strong>Please correct the following:</strong>

            <ul>

                <?php foreach ($errors as $error): ?>

                    <li><?= e($error) ?></li>

                <?php endforeach; ?>

            </ul>

        </div>

    <?php endif; ?>


    <!-- Display successful registration -->
    <?php if ($success !== ""): ?>

        <div class="success">

            <h3><?= e($success) ?></h3>

            <p>
                Generated Student ID:
                <strong><?= e($studentId) ?></strong>
            </p>

        </div>

    <?php endif; ?>


    <!-- Registration form -->
    <form method="POST" action="">

        <label for="name">Student Name:</label>

        <input
            type="text"
            id="name"
            name="name"
            maxlength="100"
            value="<?= e($name) ?>"
            required
        >


        <label for="email">Email Address:</label>

        <input
            type="email"
            id="email"
            name="email"
            maxlength="150"
            value="<?= e($email) ?>"
            required
        >


        <label for="phone">Phone Number:</label>

        <input
            type="tel"
            id="phone"
            name="phone"
            maxlength="20"
            value="<?= e($phone) ?>"
            required
        >


        <label for="department">Department:</label>

        <input
            type="text"
            id="department"
            name="department"
            maxlength="100"
            value="<?= e($department) ?>"
            required
        >


        <button type="submit">
            Register Student
        </button>

    </form>

</div>

</body>
</html>

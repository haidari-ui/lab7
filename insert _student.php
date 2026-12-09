
<?php

require_once "database.php";

$errors = [];
$success = "";
$studentId = null;

$name = "";
$email = "";
$phone = "";

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get and trim form data
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    // Validate required fields
    if ($name === "") {
        $errors[] = "Name is required.";
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if ($phone === "") {
        $errors[] = "Phone number is required.";
    }

    // Insert student if validation succeeds
    if (empty($errors)) {

        try {

            // Prepare INSERT statement with named placeholders
            $sql = "INSERT INTO students (name, email, phone)
                    VALUES (:name, :email, :phone)";

            $stmt = $pdo->prepare($sql);

            // Execute using validated form data
            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone
            ]);

            // Get automatically generated student ID
            $studentId = $pdo->lastInsertId();

            $success = "Student inserted successfully!";

            // Clear form fields after successful insertion
            $name = "";
            $email = "";
            $phone = "";

        } catch (PDOException $e) {

            error_log("Student insertion error: " . $e->getMessage());

            if ($e->getCode() === "23000") {
                $errors[] = "This email address may already be registered.";
            } else {
                $errors[] = "Unable to insert student. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Insert Student</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #007bff;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

        .errors {
            background: #ffe5e5;
            color: #b00020;
            padding: 12px;
            margin-bottom: 15px;
        }

        .success {
            background: #e5ffe5;
            color: #176b17;
            padding: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Register Student</h2>

    <!-- Display errors -->
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Display success and generated ID -->
    <?php if ($success !== ""): ?>
        <div class="success">
            <h3><?= e($success) ?></h3>
            <p>Generated Student ID: <strong><?= e($studentId) ?></strong></p>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="name">Student Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= e($name) ?>"
            required
        >

        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($email) ?>"
            required
        >

        <label for="phone">Phone:</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="<?= e($phone) ?>"
            required
        >

        <button type="submit">Insert Student</button>

    </form>

</div>

</body>
</html>

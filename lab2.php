
<?php

$errors = [];
$success = "";

$name = "";
$email = "";
$phone = "";

// Process form only when submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get and trim input
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    // Validate required fields
    if ($name === "") {
        $errors[] = "Name is required.";
    }

    if ($email === "") {
        $errors[] = "Email is required.";
    }

    if ($phone === "") {
        $errors[] = "Phone number is required.";
    }

    // Validate email format
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Display success if there are no errors
    if (empty($errors)) {
        $success = "Form submitted successfully!";
    }
}

// Escape output to prevent HTML injection
function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information Form</title>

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

    <h2>Student Information Form</h2>

    <!-- Display validation errors -->
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <strong>Please fix these errors:</strong>

            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Display success message -->
    <?php if ($success !== ""): ?>
        <div class="success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="name">Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= e($name) ?>"
        >

        <label for="email">Email:</label>
        <input
            type="text"
            id="email"
            name="email"
            value="<?= e($email) ?>"
        >

        <label for="phone">Phone:</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="<?= e($phone) ?>"
        >

        <button type="submit">Submit</button>

    </form>

</div>

</body>
</html>

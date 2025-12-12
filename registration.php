<?php

$message = "";
$messageColor = "";

// Run only when form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm  = trim($_POST["confirm-password"]);

    // Validation checks
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $message = "All fields are required!";
        $messageColor = "red";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
        $messageColor = "red";

    } elseif (strlen($password) < 8 || !preg_match('/[!@#$%^&*]/', $password)) {
        $message = "Password must be at least 8 characters and include a special character!";
        $messageColor = "red";

    } elseif ($password !== $confirm) {
        $message = "Passwords do not match!";
        $messageColor = "red";

    } else {

        $file = "users.json";

        // Create file if not exists
        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        // Read existing users
        $users = json_decode(file_get_contents($file), true);

        if (!is_array($users)) {
            $users = [];
        }

        // Add new user
        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => password_hash($password, PASSWORD_DEFAULT)
        ];

        // Save back to JSON
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        $message = "Registration successful!";
        $messageColor = "green";
    }
}
?>





<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>User Registration</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<form id="registration-form" method="POST">
		<h1>Registration Form</h1>

		<label for="name">Name: </label>
		<input type="text" name="name" placeholder="Name" required>

		<label for="email">Email:</label>
		<input type="email" name="email" placeholder="Email" required>

		<label for="password">Password:</label>
		<input type="password" name="password" placeholder="Password" required>

		<label for="confirm password">Confirm Password:</label>
		<input type="password" name="confirm-password" placeholder="Confirm password" required>

		<button type="submit">Register</button>


        <?php if (!empty($message)): ?>
            <div style="color: <?= $messageColor ?>;">
            <?= $message ?>
            </div>
        <?php endif; ?>


	</form>

	<script></script>

</body>
</html>

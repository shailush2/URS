<?php
// Initialize variables
$name = $email = $password = $confirm_password = "";
$errors = [];
$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // -------------------------
    // 1. COLLECT FORM DATA
    // -------------------------
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // -------------------------
    // 2. VALIDATION
    // -------------------------

    // Name validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors['password'] = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[\W]/', $password)) {
        $errors['password'] = "Password must include at least one special character.";
    }

    // Confirm password
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // -------------------------
    // 3. IF NO ERRORS → PROCESS REGISTRATION
    // -------------------------
    if (empty($errors)) {
        $jsonFile = "user.json";

        // Read existing user data
        if (!file_exists($jsonFile)) {
            $errors['file'] = "Users file not found.";
        } else {
            $data = file_get_contents($jsonFile);

            if ($data === false) {
                $errors['file'] = "Failed to read users.json file.";
            } else {
                $users = json_decode($data, true);

                if ($users === null && json_last_error() !== JSON_ERROR_NONE) {
                    $errors['file'] = "Invalid JSON format in users.json.";
                } else {

                    // -------------------------
                    // 4. HASH PASSWORD
                    // -------------------------
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                    // -------------------------
                    // 5. CREATE USER ARRAY
                    // -------------------------
                    $new_user = [
                        "name" => $name,
                        "email" => $email,
                        "password" => $hashed_password
                    ];

                    // Add new user
                    $users[] = $new_user;

                    // -------------------------
                    // 6. SAVE BACK TO JSON FILE
                    // -------------------------
                    $jsonData = json_encode($users, JSON_PRETTY_PRINT);

                    if (file_put_contents($jsonFile, $jsonData) === false) {
                        $errors['file'] = "Failed to write to users.json.";
                    } else {
                        $success_message = "Registration successful!";
                        $name = $email = $password = $confirm_password = ""; // Clear form
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .error { color: red; font-size: 14px; }
        .success { color: green; font-size: 16px; margin-bottom: 10px; }
        form { width: 300px; }
        label { display: block; margin-top: 10px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px; width: 100%; }
    </style>
</head>
<body>

<h2>User Registration</h2>

<?php if ($success_message): ?>
    <div class="success"><?= $success_message ?></div>
<?php endif; ?>

<form action="" method="POST">

    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
    <div class="error"><?= $errors['name'] ?? '' ?></div>

    <label>Email:</label>
    <input type="text" name="email" value="<?= htmlspecialchars($email) ?>">
    <div class="error"><?= $errors['email'] ?? '' ?></div>

    <label>Password:</label>
    <input type="password" name="password">
    <div class="error"><?= $errors['password'] ?? '' ?></div>

    <label>Confirm Password:</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors['confirm_password'] ?? '' ?></div>

    <div class="error"><?= $errors['file'] ?? '' ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>

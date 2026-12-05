<?php
require_once '../config/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate required fields and validate the email address
    if (empty($fullName) || empty($email) || empty($password)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif (strlen($password) < 6) { // Validate password requirements
        $message = "Password must be at least 6 characters long.";
    } else {
        // Prevent duplicate accounts using the selected unique identifier
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $message = "Error: This email is already registered.";
        } else {
            // Store passwords using a secure password-hashing mechanism
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            $insertStmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
            if ($insertStmt->execute([$fullName, $email, $passwordHash])) {
                $message = "Registration successful! You can now <a href='login.php'>log in</a>.";
            } else {
                $message = "Error: Registration failed.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Law Firm</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 400px; margin: 0 auto; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { padding: 10px 15px; width: 100%; }
        .message { padding: 10px; background-color: #f0f8ff; border: 1px solid #cce7ff; margin-bottom: 15px; }
    </style>
</head>
<body>
    <?php include_once '../components/header.php'; ?>
    <div class="container">
        <h2>Client Registration</h2>
        
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
            
            <label>Email Address:</label>
            <input type="email" name="email" required>
            
            <label>Password:</label>
            <input type="password" name="password" required minlength="6">
            
            <button type="submit">Register Account</button>
        </form>
        <p><a href="login.php">Already have an account? Log in here.</a></p>
    </div>
</body>
</html>
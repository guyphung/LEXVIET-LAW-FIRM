<?php
session_start();
require_once '../config/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please enter both email and password.";
    } else {
        // Verify credentials against the database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if user exists and password is correct
        if ($user && password_verify($password, $user['password_hash'])) {
            // Establish an authenticated session after successful login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            
            // Redirect to the protected dashboard
            header("Location: ../public/services.php");
            exit;
        } else {
            // Display appropriate message when authentication fails
            $message = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Law Firm</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 400px; margin: 0 auto; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px 0; }
        button { padding: 10px 15px; width: 100%; }
        .message { padding: 10px; background-color: #ffe6e6; border: 1px solid #ffcccc; margin-bottom: 15px; color: #cc0000; }
    </style>
</head>
<body>
    <?php include_once '../components/header.php'; ?>

<?php
    $pt = [
        'en' => [
            'title' => 'Client & Staff Login',
            'email' => 'Email Address:',
            'password' => 'Password:',
            'login_btn' => 'Login',
            'register_link' => "Don't have an account? Register here.",
            'msg_empty' => 'Please enter both email and password.',
            'msg_invalid' => 'Invalid email or password.'
        ],
        'vi' => [
            'title' => 'Đăng nhập',
            'email' => 'Địa chỉ Email:',
            'password' => 'Mật khẩu:',
            'login_btn' => 'Đăng nhập',
            'register_link' => 'Chưa có tài khoản? Đăng ký tại đây.',
            'msg_empty' => 'Vui lòng nhập cả email và mật khẩu.',
            'msg_invalid' => 'Email hoặc mật khẩu không hợp lệ.'
        ]
    ][$current_lang];
    ?>

    <div class="container">
        <h2>Client & Staff Login</h2>
        
        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Email Address:</label>
            <input type="email" name="email" required>
            
            <label>Password:</label>
            <input type="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Don't have an account? Register here.</a></p>
    </div>
</body>
</html>
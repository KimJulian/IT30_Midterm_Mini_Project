<?php
require_once __DIR__ . '/db_connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $department = trim($_POST['department'] ?? 'HR');

    if (strlen($first_name) < 2 || strlen($last_name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $message = 'Enter first/last name, a valid email, and an 8+ character password.';
    } else {
        $stmt_check = $pdo->prepare("SELECT UserID FROM users WHERE Email = ?");
        $stmt_check->execute([$email]);

        if ($stmt_check->rowCount() > 0) {
            $message = 'That email address is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (FirstName, LastName, Email, PasswordHash, Role, Department, LeaveCredits)
                VALUES (?, ?, ?, ?, 'Admin', ?, 15.00)
            ");

            if ($stmt->execute([$first_name, $last_name, $email, $hash, $department])) {
                $message = "Admin account for {$email} created. Log in via login.php, then DELETE seed_admin.php immediately.";
            } else {
                $message = 'Could not create admin account.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><title>Seed Admin Account</title></head>
<body>
    <h1>One-time setup: create the first admin account</h1>
    <?php if ($message): ?>
        <p><strong><?= htmlspecialchars($message) ?></strong></p>
    <?php endif; ?>
    <form method="post">
        <label>First name: <input type="text" name="first_name" required></label><br>
        <label>Last name: <input type="text" name="last_name" required></label><br>
        <label>Admin email: <input type="email" name="email" required></label><br>
        <label>Department: <input type="text" name="department" value="HR" required></label><br>
        <label>Admin password: <input type="password" name="password" required minlength="8"></label><br>
        <button type="submit">Create admin account</button>
    </form>
</body>
</html>
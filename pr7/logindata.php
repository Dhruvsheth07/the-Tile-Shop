<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

start_secure_session();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize and get input
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        header("Location: login.php?error=Missing+email+or+password");
        exit;
    }

    // Fetch id, username, hashed password, and role from database
    $stmt = $conn->prepare("SELECT id, username, password_hash, role FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $username, $passwordHash, $role);
        $stmt->fetch();

        if (password_verify($password, $passwordHash)) {

            // ✅ Login the user with user_id
            login_user($user_id, $email, $username);

            // ✅ Remember me functionality
            if (!empty($_POST['remember'])) {
                $token = generate_token();
                store_token_for_user($user_id, $email, $username, $token, 30);
                set_remember_cookie($token, 30);
            }

            // Close DB resources before redirecting
            $stmt->close();
            $conn->close();

            // Redirect based on role
            if ($role === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit;

        } else {
            $stmt->close();
            $conn->close();
            header("Location: login.php?error=Wrong+password");
            exit;
        }

    } else {
        $stmt->close();
        $conn->close();
        header("Location: login.php?error=User+not+found");
        exit;
    }

} else {
    header("Location: login.php");
    exit;
}
?>

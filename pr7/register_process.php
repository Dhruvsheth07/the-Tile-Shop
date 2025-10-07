<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username  = htmlspecialchars(trim($_POST['username']));
    $email     = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone     = htmlspecialchars(trim($_POST['Phone_Number'] ?? ''));
    $password  = $_POST['password'] ?? '';
    $rpassword = $_POST['rpassword'] ?? '';
    


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.html?error=Invalid+email+format");
        exit;
    }

    if (strlen($username) < 3 || strlen($username) > 50) {
        header("Location: register.html?error=Invalid+username+length");
        exit;
    }

    
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        header("Location: register.html?error=Invalid+phone+number");
        exit;
    }

  
    if ($password !== $rpassword) {
        header("Location: register.html?error=Passwords+do+not+match");
        exit;
    }

   
    $errors = [];
    if (strlen($password) < 8) $errors[] = "At least 8 characters.";
    if (!preg_match('/[A-Z]/', $password)) $errors[] = "One uppercase letter.";
    if (!preg_match('/[a-z]/', $password)) $errors[] = "One lowercase letter.";
    if (!preg_match('/[0-9]/', $password)) $errors[] = "One number.";
    if (!preg_match('/[!@#$%^&*]/', $password)) $errors[] = "One special character.";

    if (!empty($errors)) {
        $msg = urlencode('Password requirements not met: ' . implode(' ', $errors));
        header("Location: register.html?error=$msg");
        exit;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: register.html?error=Email+already+registered");
        exit;
    }
    $check->close();

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);


    $stmt = $conn->prepare("INSERT INTO users (username, email, phone, password_hash, role) VALUES (?, ?, ?, ?, 'user')");
    $stmt->bind_param("ssss", $username, $email, $phone, $passwordHash);

    if ($stmt->execute()) {
     
        $data = "Username: $username | Email: $email | Phone: $phone | Hash: $passwordHash" . PHP_EOL;
        file_put_contents("registration.txt", $data, FILE_APPEND);

        login_user($email, $username);
        header("Location: user/dashboard.php?success=Registration+successful");
        exit;
    } else {
        header("Location: register.html?error=Database+error");
        exit;
    }
} else {
    echo "Invalid Request Method.";
}
?>

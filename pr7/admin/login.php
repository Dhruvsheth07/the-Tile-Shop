<?php
session_start();
include "../db.php";  // make sure $conn is a mysqli connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // Fetch admin by email
    $stmt = $conn->prepare("SELECT id, password_hash FROM users WHERE email=? AND role='admin' LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // ✅ Verify the hashed password
    if ($admin && password_verify($pass, $admin['password_hash'])) {
        session_regenerate_id(true);      // prevent session fixation
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "<p style='color:red'>Invalid admin login!</p>";
    }
}
?>
<form method="POST">
  <input type="email" name="email" placeholder="Admin Email" required><br>
  <input type="password" name="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>

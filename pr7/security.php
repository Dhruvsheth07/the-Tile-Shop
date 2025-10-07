<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
start_secure_session();
require_auth();

$email = $_SESSION['userEmail'];

// Fetch current user details
$stmt = $conn->prepare("SELECT username, email, phone FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($username, $userEmail, $phone);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newName = trim($_POST['username']);
    $newEmail = trim($_POST['email']);
    $newPhone = trim($_POST['phone']);
    $newPassword = $_POST['password'];

    if (!empty($newPassword)) {
        // Hash password if changed
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, phone=?, password=? WHERE email=?");
        $stmt->bind_param("sssss", $newName, $newEmail, $newPhone, $hashedPassword, $email);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username=?, email=?, phone=? WHERE email=?");
        $stmt->bind_param("ssss", $newName, $newEmail, $newPhone, $email);
    }

    if ($stmt->execute()) {
        $_SESSION['userEmail'] = $newEmail;
        $message = "✅ Profile updated successfully!";
    } else {
        $message = "❌ Error updating profile.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile - TileTrade</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body {
  margin:0;
  font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background:#f9f7f4;
  color:#3E3E3E;
}
.header {
  position: fixed;
  top:0;
  width:100%;
  background:white;
  box-shadow:0 2px 8px rgba(0,0,0,0.1);
  z-index:1000;
}
nav {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:1rem 5%;
}
nav .logo { height:35px; }
nav .nav button {
  background:#D3A86B;
  color:white;
  border:none;
  padding:8px 16px;
  margin-left:10px;
  border-radius:20px;
  font-weight:bold;
  cursor:pointer;
  transition: all 0.3s ease;
}
nav .nav button:hover {
  background:#77593d;
  transform:scale(1.05);
}

main {
  width:90%;
  margin:120px auto 50px;
  max-width:600px;
}
h2 {
  text-align:center;
  color:#77593d;
  margin-bottom:1.5rem;
}
.form-card {
  background:white;
  border-radius:12px;
  box-shadow:0 6px 20px rgba(0,0,0,0.08);
  padding:30px;
}
label {
  display:block;
  margin-bottom:6px;
  font-weight:bold;
  color:#444;
}
input {
  width:100%;
  padding:10px;
  border:1px solid #ccc;
  border-radius:8px;
  margin-bottom:15px;
  font-size:15px;
}
button {
  width:100%;
  padding:10px;
  background:#D3A86B;
  color:white;
  border:none;
  border-radius:25px;
  font-weight:bold;
  cursor:pointer;
  transition:background 0.3s ease;
}
button:hover {
  background:#77593d;
}
.message {
  text-align:center;
  margin-bottom:15px;
  font-weight:bold;
}
.success { color:green; }
.error { color:red; }
</style>
</head>
<body>

<header class="header">
  <nav>
    <a href="dashboard.php">
      <img class="logo" src="https://edge.sitecorecloud.io/thetileshop1d3a-thetileshop0508-prod580d-9d68/media/Feature/TTS/Header/TTS_logo-colorblack.svg?h=35&iar=0&w=288" alt="Logo">
    </a>
    <div class="nav">
      <a href="profile.php"><button>Back to Profile</button></a>
    </div>
  </nav>
</header>

<main>
  <h2>Edit Your Profile</h2>

  <?php if (isset($message)): ?>
    <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <label for="username">Full Name</label>
      <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required>

      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?= htmlspecialchars($userEmail) ?>" required>

      <label for="phone">Phone Number</label>
      <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($phone) ?>" required>

      <label for="password">New Password (leave blank to keep same)</label>
      <input type="password" id="password" name="password" placeholder="Enter new password">

      <button type="submit">Update Profile</button>
    </form>
  </div>
</main>

</body>
</html>

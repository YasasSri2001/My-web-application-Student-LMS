<?php
session_start();
$users = json_decode(file_get_contents('data/users.json'), true) ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($users as $user) {
        if ($user['email'] === $_POST['email'] && password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: profile.php");
            exit();
        }
    }
    $error = "Invalid credentials.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="assets/js/script.js"></script>
</head>
<body>
  <?php include 'includes/nav.php'; ?>
  <div class="auth-bg"></div>
  <div class="main auth-container">
    <form method="POST" class="auth-card" onsubmit="return validateForm('loginForm')" id="loginForm">
      <h2>Login</h2>
      <?php if (!empty($error)) echo "<p style='color:red;text-align:center'>$error</p>"; ?>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" id="loginPass" placeholder="Password" required>
      <button type="button" class="toggle-password" onclick="togglePassword('loginPass')">Show Password</button>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>

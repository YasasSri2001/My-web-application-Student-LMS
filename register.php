<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = [
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
    ];
    $data = json_decode(file_get_contents('data/users.json'), true) ?? [];
    $data[] = $user;
    file_put_contents('data/users.json', json_encode($data, JSON_PRETTY_PRINT));
    echo "<script>alert('Registration successful!');window.location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="stylesheet" href="assets/css/style.css">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <script src="assets/js/script.js"></script>
</head>
<body>
  <?php include 'includes/nav.php'; ?>
   <div class="auth-bg"></div>
  <div class="main auth-container">
    <form method="POST" class="auth-card" onsubmit="return validateForm('registerForm')" id="registerForm">
      <h2>Register</h2>
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" id="regPass" placeholder="Password" required>
      <button type="button" class="toggle-password" onclick="togglePassword('regPass')">Show Password</button>
      <button type="submit">Register</button>
    </form>
  </div>
</body>
</html>

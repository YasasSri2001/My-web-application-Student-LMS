<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Student Web Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <?php include 'includes/nav.php'; ?>
   <div class="auth-bg"></div>
  <div class="main">
    <div class="welcome-card">
      <h1><i class="fas fa-graduation-cap"></i> Welcome to Student Portal</h1>
      <p>Manage your academic journey with our comprehensive student portal</p>
      
      <div class="quick-actions">
        <a href="profile.php" class="action-card">
          <i class="fas fa-user"></i>
          <span>View Profile</span>
        </a>
        <a href="contact.php" class="action-card">
          <i class="fas fa-envelope"></i>
          <span>Contact Support</span>
        </a>
        <a href="register.php" class="action-card">
          <i class="fas fa-user-plus"></i>
          <span>Register Courses</span>
        </a>
      </div>
    </div>
  </div>
</body>
</html>
<?php include 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($_SESSION['user']['name']) ?> | Profile</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <?php include 'includes/nav.php'; ?>
  <div class="profile-bg"></div>
  <div class="main">
    <div class="profile-header">
      <h1><i class="fas fa-user-circle"></i> My Profile</h1>
      <p>Manage your account information and academic details</p>
    </div>
    
    <div class="profile-container">
      <div class="profile-card">
        <div class="profile-left">
          <div class="avatar-container">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="User Avatar" class="profile-avatar">
          </div>
          <div class="profile-stats">
            <div class="stat-item">
              <i class="fas fa-user"></i>
              <span>Login Name: <?= htmlspecialchars($_SESSION['user']['name'] ?? 'N/A') ?></span>
            </div>
            <div class="stat-item">
              <i class="fas fa-calendar-alt"></i>
              <span>Member since: <?= date('F Y') ?></span>
            </div>
          </div>
        </div>
        
        <div class="profile-right">
          <div class="profile-section">
            <h2><i class="fas fa-id-card"></i> Account Information</h2>
            <div class="info-grid">
              <div class="info-item">
                <label>Full Name</label>
                <p class="info-value"><?= htmlspecialchars($_SESSION['user']['name']) ?></p>
              </div>
              <div class="info-item">
                <label>Email Address</label>
                <p class="info-value"><?= htmlspecialchars($_SESSION['user']['email']) ?></p>
              </div>
            </div>
          </div>
          
          <div class="profile-section">
            <h2><i class="fas fa-lock"></i> Security</h2>
            <div class="security-actions">
              <button class="action-btn password-btn">
                <i class="fas fa-key"></i> Change Password
              </button>
              <button class="action-btn security-btn">
                <i class="fas fa-shield-alt"></i> Security Settings
              </button>
            </div>
          </div>
        </div>


        
      </div>
     
      <div class="profile-sidebar">
        <div class="sidebar-section">
          <h3><i class="fas fa-book-open"></i> My Courses</h3>
          <a href="course.php" class="course-card">
            <div class="course-icon">
              <i class="fas fa-laptop-code"></i>
            </div>
            <div class="course-info">
              <h4>Web Development</h4>
              <p>Current Assignment: Assignment 1</p>
              <div class="progress-bar">
                <div class="progress" style="width: 25%"></div>
              </div>
            </div>
          </a>
          <!-- Add more courses as needed -->
        </div>
</div>
     
    </div>
  </div>
</body>
</html>
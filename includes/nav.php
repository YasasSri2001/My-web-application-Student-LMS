<nav>
  <div class="nav-header">
    <h2><i class="fas fa-graduation-cap"></i> Student Portal</h2>
  </div>
  <ul class="nav-links">
    <li>
      <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
        <i class="fas fa-home"></i>
        <span>Home</span>
      </a>
    </li>
    <li>
      <a href="register.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'register.php' ? 'active' : '' ?>">
        <i class="fas fa-user-plus"></i>
        <span>Register</span>
      </a>
    </li>
    <li>
      <a href="login.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'login.php' ? 'active' : '' ?>">
        <i class="fas fa-sign-in-alt"></i>
        <span>Login</span>
      </a>
    </li>
    <li>
      <a href="profile.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
        <i class="fas fa-user"></i>
        <span>Profile</span>
      </a>
    </li>

    
    <li>
      <a href="contact.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i>
        <span>Contact</span>
      </a>
    </li>
    <li>
      <a href="logout.php" class="nav-link">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </li>
  </ul>
</nav>
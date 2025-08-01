<?php include 'includes/auth.php'; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact = [
        'name' => $_SESSION['user']['name'],
        'email' => $_SESSION['user']['email'],
        'message' => $_POST['message'],
        'rating' => $_POST['rating'],
        'date' => date('Y-m-d H:i:s')
    ];
    $contacts = json_decode(file_get_contents('data/contacts.json'), true) ?? [];
    $contacts[] = $contact;
    file_put_contents('data/contacts.json', json_encode($contacts, JSON_PRETTY_PRINT));
    echo "<script>alert('Thank you for your feedback!');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Contact Us | Your Brand</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <?php include 'includes/nav.php'; ?>
  <div class="contact-bg"></div>
  <div class="main">
    <div class="contact-container">
      <div class="contact-info">
        <h2><i class="fas fa-envelope"></i> Get In Touch</h2>
        <p>We'd love to hear from you! Whether you have a question, feedback, or just want to say hello, our team is ready to assist you.</p>
        
        <div class="contact-method">
          <i class="fas fa-phone-alt"></i>
          <div>
            <h3>Call Us</h3>
            <p>076-7512269</p>
          </div>
        </div>
        
        <div class="contact-method">
          <i class="fas fa-envelope"></i>
          <div>
            <h3>Email Us</h3>
            <p>rajitha.development@gmail.com</p>
          </div>
        </div>
        
        <div class="contact-method">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <h3>Visit Us</h3>
            <p>Sri Lanka</p>
          </div>
        </div>
      </div>
      
      <form method="POST" class="contact-form">
        <h2><i class="fas fa-paper-plane"></i> Send Us a Message</h2>
        <div class="form-group">
          <label for="name">Your Name</label>
          <input type="text" id="name" value="<?php echo htmlspecialchars($_SESSION['user']['name']); ?>" readonly>
        </div>
        
        <div class="form-group">
          <label for="email">Your Email</label>
          <input type="email" id="email" value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>" readonly>
        </div>
        
        <div class="form-group">
          <label for="message">Your Message</label>
          <textarea name="message" id="message" placeholder="How can we help you?" required></textarea>
        </div>
        
        <div class="form-group">
          <label>How would you rate your experience?</label>
          <div class="rating-container">
            <select name="rating" required>
              <option value="" disabled selected>Select rating</option>
              <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
              <option value="4">⭐⭐⭐⭐ Very Good</option>
              <option value="3">⭐⭐⭐ Good</option>
              <option value="2">⭐⭐ Fair</option>
              <option value="1">⭐ Poor</option>
            </select>
          </div>
        </div>
        
        <button type="submit" class="submit-btn">
          <i class="fas fa-paper-plane"></i> Send Message
        </button>
      </form>
    </div>
  </div>
</body>
</html>
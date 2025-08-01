<?php include 'includes/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Web Development Course - Student Portal</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/course.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
  <?php include 'includes/nav.php'; ?>
  <div class="main">
    <div class="course-header">
      <h1><i class="fas fa-laptop-code"></i> Web Development Course</h1>
      <p>Submit your assignments and track your progress</p>
    </div>

    <div class="assignment-container">
      <div class="assignment-card">
        <h2><i class="fas fa-file-upload"></i> Submit Assignment</h2>
        
        <form id="assignmentForm" enctype="multipart/form-data">
          <div class="form-group">
            <label for="assignmentTitle">Assignment Title</label>
            <input type="text" id="assignmentTitle" name="assignmentTitle" required>
          </div>
          
          <div class="form-group">
            <label for="assignmentFile">Upload PDF File</label>
            <div class="file-upload">
              <input type="file" id="assignmentFile" name="assignmentFile" accept=".pdf" required>
              <label for="assignmentFile" class="file-label">
                <i class="fas fa-cloud-upload-alt"></i>
                <span id="fileName">Choose a PDF file</span>
              </label>
            </div>
          </div>
          
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Submit Assignment
          </button>
        </form>
      </div>

      <div class="submissions-card">
        <h2><i class="fas fa-history"></i> Your Submissions</h2>
        <div class="submissions-list" id="submissionsList">
          <!-- Submissions will be displayed here -->
          <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <p>No submissions yet</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Success Modal -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <span class="close-modal">&times;</span>
      <div class="modal-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <h3 class="modal-title">Assignment Submitted!</h3>
      <p class="modal-message">Your assignment has been successfully submitted.</p>
      <button class="btn btn-primary modal-close-btn">OK</button>
    </div>
  </div>

  <script src="assets/js/course.js"></script>
</body>
</html>
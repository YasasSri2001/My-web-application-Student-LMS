document.addEventListener('DOMContentLoaded', function() {
  // File upload display
  const fileInput = document.getElementById('assignmentFile');
  const fileNameDisplay = document.getElementById('fileName');
  
  fileInput.addEventListener('change', function() {
    if (this.files.length > 0) {
      fileNameDisplay.textContent = this.files[0].name;
    } else {
      fileNameDisplay.textContent = 'Choose a PDF file';
    }
  });

  // Form submission
  const assignmentForm = document.getElementById('assignmentForm');
  const submissionsList = document.getElementById('submissionsList');
  const successModal = document.getElementById('successModal');
  
  assignmentForm.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Simulate form submission (replace with actual AJAX call)
    const formData = new FormData(this);
    const assignmentTitle = formData.get('assignmentTitle');
    const file = formData.get('assignmentFile');
    
    // Create submission item
    const submissionItem = document.createElement('div');
    submissionItem.className = 'submission-item';
    submissionItem.innerHTML = `
      <div class="submission-info">
        <div class="submission-title">${assignmentTitle}</div>
        <div class="submission-date">Submitted just now</div>
      </div>
      <div class="submission-actions">
        <a href="#"><i class="fas fa-download"></i></a>
      </div>
    `;
    
    // Add to submissions list
    if (submissionsList.querySelector('.empty-state')) {
      submissionsList.innerHTML = '';
    }
    submissionsList.prepend(submissionItem);
    
    // Show success modal
    showModal(successModal);
    
    // Reset form
    this.reset();
    fileNameDisplay.textContent = 'Choose a PDF file';
  });
  
  // Modal functionality
  function showModal(modal) {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
  }
  
  function hideModal(modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
  }
  
  // Close modal when clicking X, OK button, or outside modal
  document.querySelectorAll('.close-modal, .modal-close-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      hideModal(successModal);
    });
  });
  
  window.addEventListener('click', (e) => {
    if (e.target === successModal) hideModal(successModal);
  });
});
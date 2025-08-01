function validateForm(formId) {
  const form = document.getElementById(formId);
  const email = form.querySelector('[name="email"]');
  const password = form.querySelector('[name="password"]');
  const name = form.querySelector('[name="name"]');

  if (name && name.value.trim() === '') {
    alert("Name is required.");
    return false;
  }
  if (!email.value.match(/^[^@]+@[^@]+\.[^@]+$/)) {
    alert("Invalid email format.");
    return false;
  }
  if (password && password.value.length < 8) {
    alert("Password must be at least 8 characters.");
    return false;
  }
  alert("Form submitted successfully!");
  return true;
}

function togglePassword(id) {
  const field = document.getElementById(id);
  field.type = field.type === "password" ? "text" : "password";
}

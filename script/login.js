
function validateForm() {
  // Get references to the form elements
  var role = document.getElementById("role")
  var username = document.getElementById("user_id").value;
  var password = document.getElementById("password").value;
  var usernameError = document.getElementById("username-error");
  var passwordError = document.getElementById("password-error");

  // Clear any previous error messages
  roleError.textContent = "";
  usernameError.textContent = "";
  passwordError.textContent = "";

  if (role === " ") {
    roleError.textContent = " enter a role";
    return false;
  }

  // Check if username is empty
  if (username === " ") {
    usernameError.textContent = "Username cannot be empty!";
    return false;
  }

  // Check username length (optional)
  if (username.length < 5) {
    usernameError.textContent = "Username must be at least 5 characters long!";
    return false;
  }

  // Check if password is empty
  if (password === " ") {
    passwordError.textContent = "Password cannot be empty!";
    return false;
  }

  // Check password length
  if (password.length < 8) {
    passwordError.textContent = "Password must be at least 8 characters long!";
    return false;
  }

  // Check password complexity (optional)
  // You can use regular expressions for more complex password checks
 var pass = ('/^[a-zA-z0-9][!@#$%^&*$/');
  if (!pass(password)) {
    passwordError.textContent = "Password must contain uppercase, lowercase, number, and symbol!";
    return false;
  }

  // If all checks pass, allow form submission
  return true;
}
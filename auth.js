// Credentials
const VALID_USER = "adilusman";
const VALID_PASS = "database";

// Login function
function login(event) {
  event.preventDefault(); // Stop default form submission

  const username = document.getElementById("username").value.trim();
  const password = document.getElementById("password").value;

  if (username === VALID_USER && password === VALID_PASS) {
    sessionStorage.setItem("isLoggedIn", "true");
    window.location.href = "admin.php";
  } else {
    document.getElementById("error").innerText =
      "❌ Invalid username or password.";
  }
}

// Protect admin page
function protectAdmin() {
  if (sessionStorage.getItem("isLoggedIn") !== "true") {
    alert("Access denied. Please login first.");
    window.location.href = "index.php";
  }
}

// Logout function
function logout() {
  sessionStorage.removeItem("isLoggedIn");
  window.location.href = "index.php";
}

const allSideMenu = document.querySelectorAll("#sidebar .side-menu.top li a");

allSideMenu.forEach((item) => {
  const li = item.parentElement;

  item.addEventListener("click", function () {
    allSideMenu.forEach((i) => {
      i.parentElement.classList.remove("active");
    });
    li.classList.add("active");
  });
});

// TOGGLE SIDEBAR
const menuBar = document.querySelector("#content nav .bx.bx-menu");
const sidebar = document.getElementById("sidebar");

menuBar.addEventListener("click", function () {
  sidebar.classList.toggle("hide");
});

const searchButton = document.querySelector(
  "#content nav form .form-input button"
);
const searchButtonIcon = document.querySelector(
  "#content nav form .form-input button .bx"
);
const searchForm = document.querySelector("#content nav form");

searchButton.addEventListener("click", function (e) {
  if (window.innerWidth < 576) {
    e.preventDefault();
    searchForm.classList.toggle("show");
    if (searchForm.classList.contains("show")) {
      searchButtonIcon.classList.replace("bx-search", "bx-x");
    } else {
      searchButtonIcon.classList.replace("bx-x", "bx-search");
    }
  }
});

if (window.innerWidth < 768) {
  sidebar.classList.add("hide");
} else if (window.innerWidth > 576) {
  searchButtonIcon.classList.replace("bx-x", "bx-search");
  searchForm.classList.remove("show");
}

window.addEventListener("resize", function () {
  if (this.innerWidth > 576) {
    searchButtonIcon.classList.replace("bx-x", "bx-search");
    searchForm.classList.remove("show");
  }
});

const switchMode = document.getElementById("switch-mode");

switchMode.addEventListener("change", function () {
  if (this.checked) {
    document.body.classList.add("dark");
  } else {
    document.body.classList.remove("dark");
  }
});

// --- Authentication Logic (merged from auth.js) ---

// Utility function to get users from localStorage
function getUsers() {
  const users = localStorage.getItem("users");
  return users ? JSON.parse(users) : [];
}

// Utility function to save users to localStorage
function saveUsers(users) {
  localStorage.setItem("users", JSON.stringify(users));
}

// Register form handling
const registerForm = document.getElementById("registerForm");
if (registerForm) {
  registerForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const username = registerForm.username.value.trim();
    const email = registerForm.email.value.trim();
    const password = registerForm.password.value;
    const confirmPassword = registerForm.confirmPassword.value;
    const alamat = registerForm.alamat.value.trim();
    const namaLengkap = registerForm.namaLengkap.value.trim();
    const level = registerForm.level.value;
    const errorDiv = document.getElementById("registerError");

    if (password !== confirmPassword) {
      errorDiv.textContent = "Passwords do not match.";
      errorDiv.style.display = "block";
      return;
    }

    if (!level) {
      errorDiv.textContent = "Please select a level.";
      errorDiv.style.display = "block";
      return;
    }

    let users = getUsers();
    if (users.find((u) => u.email === email)) {
      errorDiv.textContent = "Email is already registered.";
      errorDiv.style.display = "block";
      return;
    }

    users.push({ username, email, password, alamat, namaLengkap, level });
    saveUsers(users);
    errorDiv.style.display = "none";
    alert("Registration successful! You can now login.");
    window.location.href = "login.php";
  });
}

// Login form handling
const loginForm = document.getElementById("loginForm");
if (loginForm) {
  loginForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const username = loginForm.username.value.trim();
    const password = loginForm.password.value;
    const errorDiv = document.getElementById("loginError");

    let users = getUsers();
    const user = users.find(
      (u) => u.username === username && u.password === password
    );
    if (!user) {
      errorDiv.textContent = "Invalid username or password.";
      errorDiv.style.display = "block";
      return;
    }

    errorDiv.style.display = "none";
    alert("Login successful! Redirecting to dashboard.");
    // For demonstration, redirect to index.html (dashboard)
    window.location.href = "index.php";
  });
}

// New code to set active sidebar item based on current URL query parameter 'page'
window.addEventListener("DOMContentLoaded", () => {
  const allSideMenu = document.querySelectorAll("#sidebar .side-menu.top li a");
  const urlParams = new URLSearchParams(window.location.search);
  const currentPage = urlParams.get("page") || "home"; // default to 'home' if no page param

  allSideMenu.forEach((item) => {
    const li = item.parentElement;
    // Extract the page query param from the href attribute
    const href = item.getAttribute("href");
    const hrefParams = new URLSearchParams(href.split("?")[1]);
    const hrefPage = hrefParams.get("page") || "home";

    if (hrefPage === currentPage) {
      li.classList.add("active");
    } else {
      li.classList.remove("active");
    }
  });
});


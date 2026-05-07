// login.js
// Appwrite removed — use server-side Google OAuth start endpoint

// ========== Helpers ==========
function showError(id, message) {
    const el = document.getElementById(id);
    if (el) el.textContent = message || "";
}

function clearError(id) {
    showError(id, "");
}

function validEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const targetId = btn.dataset.target;
        const input = document.getElementById(targetId);
        if (!input) return;
        const isPwd = input.type === 'password';
        input.type = isPwd ? 'text' : 'password';
        btn.setAttribute('aria-label', isPwd ? 'Hide password' : 'Show password');
    });
});

// ========== Form validation ==========
const form = document.querySelector("form");
if (form) {
    form.addEventListener("submit", (e) => {
        let ok = true;
        const email = document.getElementById("email");
        const password = document.getElementById("password");

        clearError("email-error");
        clearError("password-error");

        if (!email || !validEmail(email.value.trim())) {
            showError("email-error", "Please enter a valid email address.");
            ok = false;
        }

        if (!password || password.value.trim().length < 1) {
            showError("password-error", "Please enter your password.");
            ok = false;
        }

        if (!ok) {
            console.log("Form validation failed");
            e.preventDefault();
        }
    });

    ["email", "password"].forEach((id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener("input", () => clearError(id + "-error"));
    });
} else {
    console.warn("No <form> found on page");
}

// ========== Google login ==========
document.getElementById("login-google").onclick = () => {
  // Start the server-side Google OAuth flow
  window.location.href = '/oauth_google_start.php';
};

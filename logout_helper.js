// Simple client-side logout helper that navigates to server logout to clear PHP session/cookies.
function logoutAll() {
  window.location.href = '/includes/logout.inc.php';
}

const btn = document.getElementById("logout-btn");
if (btn) {
  btn.addEventListener("click", function (e) {
    e.preventDefault();
    logoutAll();
  });
}
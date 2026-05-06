const overlay = document.getElementById("message-overlay");
const msgTitle = document.getElementById("msg-title");
const msgText = document.getElementById("msg-text");
const msgBtn = document.getElementById("msg-btn");

function showMessage(title, text, btnText, btnAction) {
  msgTitle.textContent = title;
  msgText.textContent = text;
  msgBtn.textContent = btnText;

  msgBtn.onclick = () => {
    overlay.classList.add("hidden");
    if (btnAction) btnAction();
  };

  overlay.classList.remove("hidden");
}

// Intercept form submit
document.getElementById("registerForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(this);

  fetch(this.action, {
    method: "POST",
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    if (data.includes("success")) {
      showMessage("Registration Successful", "You can now login!", "Go to Login", () => {
        window.location.href = "login_customer.html";
      });
    } else {
      showMessage("Registration Failed", data, "Try Again", null);
    }
  })
  .catch(err => {
    showMessage("Error", "Something went wrong.", "Close", null);
  });
});

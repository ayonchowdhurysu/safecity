// AJAX: check if the email is already registered while the user types.
const emailInput = document.getElementById("reg-email");
const emailStatus = document.getElementById("email-status");
let emailTaken = false;

emailInput.addEventListener("input", function () {
    const email = emailInput.value.trim();

    // Only ask the server when the email looks complete.
    if (email === "" || !email.includes("@") || !email.includes(".")) {
        emailStatus.textContent = "";
        emailTaken = false;
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "../controller/checkEmailController.php?email=" + encodeURIComponent(email), true);

    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);

            if (data.exists) {
                emailStatus.textContent = "✗ This email is already registered.";
                emailStatus.className = "error";
                emailTaken = true;
            }
            else {
                emailStatus.textContent = "✓ Email is available.";
                emailStatus.className = "success";
                emailTaken = false;
            }
        }
    };

    xhr.send();
});

// Do not send the form if the email is already taken.
document.querySelector("form").addEventListener("submit", function (event) {
    if (emailTaken) {
        event.preventDefault();
        alert("This email is already registered. Please use another email.");
    }
});

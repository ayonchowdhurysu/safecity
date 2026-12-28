// Check the fields before the form is sent to login.php.
const form = document.querySelector("form");

form.addEventListener("submit", function(event) {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;

    if (email === "" || password === "") {
        event.preventDefault();
        alert("Please fill in all fields.");
    }
});

// This prototype has no real password reset, so explain how it would work.
document.getElementById("forgot-password").addEventListener("click", function (event) {
    event.preventDefault();
    alert("Password reset is not available in this prototype. In the full system, a reset link would be sent to your registered email address.");
});

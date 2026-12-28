// Check the form in the browser first. PHP checks it again on the server.
const form = document.querySelector("form");

form.addEventListener("submit", function(event) {

    const name = document.getElementById("fullname").value.trim();
    const email = document.getElementById("reg-email").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const password = document.getElementById("new-password").value;
    const role = document.getElementById("user-role").value;

    if (name === "" || email === "" || phone === "" || address === "" || password === "" || role === "") {
        event.preventDefault();
        alert("Please fill in all fields.");
    }
    else if (password.length < 6) {
        event.preventDefault();
        alert("Password must be at least 6 characters.");
    }
});

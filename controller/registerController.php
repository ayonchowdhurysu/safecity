<?php
// CONTROLLER: handles the register form.
session_start();
require_once "../model/userModel.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/register.php");
    exit;
}

$name = trim($_POST["fullname"]);
$email = trim($_POST["email"]);
$phone = trim($_POST["phone"]);
$area = trim($_POST["address"]);
$password = $_POST["password"];
$role = $_POST["role"];

$roles = ["Citizen", "Rescue Team Member", "Shelter Manager", "Emergency Coordinator"];
$error = "";

// Check the form data.
if ($name === "" || $email === "" || $phone === "" || $area === "" || $password === "" || $role === "") {
    $error = "Please fill in all fields.";
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
}
else if (strlen($password) < 6) {
    $error = "Password must be at least 6 characters.";
}
else if (!in_array($role, $roles)) {
    $error = "Please select a valid user type.";
}
else if (emailExists($email)) {
    $error = "This email is already registered.";
}

if ($error !== "") {
    $_SESSION["error"] = $error;
    header("Location: ../view/register.php");
    exit;
}

// Everything is valid, so ask the model to save the user.
addUser($name, $email, $phone, $area, $password, $role);

$_SESSION["success"] = "Registration successful! Please log in.";
header("Location: ../view/login.php");
exit;
?>

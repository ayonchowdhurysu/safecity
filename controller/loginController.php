<?php
// CONTROLLER: handles the login form.
session_start();
require_once "../model/userModel.php";

// Only accept the form, not a direct visit.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/login.php");
    exit;
}

$email = trim($_POST["email"]);
$password = $_POST["password"];

// Ask the model for the user.
$user = getUserByEmail($email);

// Compare the typed password with the saved hash.
if ($user && password_verify($password, $user["password"])) {

    // Give the user a new session id after login (stops session fixation attacks).
    session_regenerate_id(true);

    // Remember the user on every page.
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["name"] = $user["name"];
    $_SESSION["role"] = $user["role"];

    // Remember me: save the email in a cookie for 30 days, or remove it.
    if (isset($_POST["remember"])) {
        // httponly = JavaScript cannot read this cookie.
        setcookie("remember_email", $email, [
            "expires" => time() + (30 * 24 * 60 * 60),
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
    }
    else {
        setcookie("remember_email", "", [
            "expires" => time() - 3600,
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);
    }

    // Send the user to the right portal.
    if ($user["role"] === "Emergency Coordinator") {
        header("Location: ../view/coordinator.php");
    }
    else if ($user["role"] === "Rescue Team Member") {
        header("Location: ../view/rescue-team.php");
    }
    else if ($user["role"] === "Shelter Manager") {
        header("Location: ../view/shelter-manager.php");
    }
    else {
        header("Location: ../view/citizen.php");
    }
    exit;
}

$_SESSION["error"] = "Wrong email or password.";
header("Location: ../view/login.php");
exit;
?>

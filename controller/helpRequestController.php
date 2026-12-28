<?php
// CONTROLLER: handles the citizen's help request form.
session_start();
require_once "../model/helpRequestModel.php";

// Only logged-in citizens can send requests.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Citizen") {
    header("Location: ../view/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/citizen.php");
    exit;
}

$location = trim($_POST["location"]);
$people = (int) $_POST["people"];
$type = $_POST["need"];
$details = trim($_POST["details"]);

$types = ["Rescue", "Medical", "Food"];

if ($location === "" || $people < 1 || !in_array($type, $types)) {
    $_SESSION["error"] = "Please enter your location, a valid number of people and a type of help.";
}
else {
    addHelpRequest($_SESSION["user_id"], $location, $people, $type, $details);
    $_SESSION["success"] = "Help request submitted!";
}

header("Location: ../view/citizen.php");
exit;
?>

<?php
// CONTROLLER: handles evacuee registration and check-out for the shelter manager.
session_start();
require_once "../model/evacueeModel.php";

// Only logged-in shelter managers can change evacuees.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Shelter Manager") {
    header("Location: ../view/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/shelter-manager.php");
    exit;
}

$capacity = 200;
$action = $_POST["action"];

// Register a new evacuee household.
if ($action === "add") {
    $name = trim($_POST["name"]);
    $household = (int) $_POST["household"];
    $assistance = trim($_POST["assistance"]);

    if ($name === "" || $household < 1) {
        $_SESSION["error"] = "Please enter a valid name and household size.";
    }
    else if (countEvacueePeople() + $household > $capacity) {
        $_SESSION["error"] = "Not enough available shelter spaces!";
    }
    else {
        addEvacuee($name, $household, $assistance);
        $_SESSION["success"] = "Evacuee registered successfully!";
    }
}

// A household leaves the shelter.
if ($action === "delete") {
    deleteEvacuee((int) $_POST["evacuee_id"]);
    $_SESSION["success"] = "Departure recorded successfully!";
}

header("Location: ../view/shelter-manager.php?tab=evacuees");
exit;
?>

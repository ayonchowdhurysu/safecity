<?php
// CONTROLLER: handles the coordinator's update and delete buttons.
session_start();
require_once "../model/helpRequestModel.php";

// Only logged-in coordinators can change requests.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Emergency Coordinator") {
    header("Location: ../view/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/coordinator.php");
    exit;
}

$requestId = (int) $_POST["request_id"];
$action = $_POST["action"];
$statuses = ["Pending", "Assigned to a team", "Completed"];

// Update the status of a help request.
if ($action === "update" && in_array($_POST["status"], $statuses)) {
    updateRequestStatus($requestId, $_POST["status"]);
    $_SESSION["success"] = "Request HR-" . $requestId . " updated to " . $_POST["status"] . ".";
}

// Delete a help request.
if ($action === "delete") {
    deleteRequest($requestId);
    $_SESSION["success"] = "Request HR-" . $requestId . " deleted.";
}

header("Location: ../view/coordinator.php");
exit;
?>

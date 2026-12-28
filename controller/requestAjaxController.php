<?php
// CONTROLLER (AJAX): updates or deletes a help request without reloading the page.
// It answers with JSON, not with an HTML page.
session_start();
header("Content-Type: application/json");
require_once "../model/helpRequestModel.php";

// Only logged-in coordinators can change requests.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Emergency Coordinator") {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "You are not allowed to do this."]);
    exit;
}

$requestId = (int) $_POST["request_id"];
$action = $_POST["action"];
$statuses = ["Pending", "Assigned to a team", "Completed"];

$response = ["success" => false, "message" => "Invalid request."];

// Update the status of a help request.
if ($action === "update" && in_array($_POST["status"], $statuses)) {
    updateRequestStatus($requestId, $_POST["status"]);
    $response["success"] = true;
    $response["message"] = "Request HR-" . $requestId . " updated to " . $_POST["status"] . ".";
}

// Delete a help request.
if ($action === "delete") {
    deleteRequest($requestId);
    $response["success"] = true;
    $response["message"] = "Request HR-" . $requestId . " deleted.";
}

// Send the new pending count so the page can update it.
$response["pendingCount"] = countPendingRequests();

echo json_encode($response);
?>

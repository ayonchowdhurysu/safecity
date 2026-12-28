<?php
// CONTROLLER: handles the rescue team's mission status form.
session_start();
require_once "../model/missionModel.php";

// Only logged-in rescue team members can update missions.
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "Rescue Team Member") {
    header("Location: ../view/login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/rescue-team.php");
    exit;
}

$missionId = (int) $_POST["mission"];
$status = $_POST["status"];
$statuses = ["Assigned", "Accepted", "On the way", "Completed"];

if ($missionId < 1 || !in_array($status, $statuses)) {
    $_SESSION["error"] = "Please choose a valid mission and status.";
}
else {
    updateMissionStatus($missionId, $status);
    $_SESSION["success"] = "MS-" . $missionId . " status updated to " . $status . ".";
}

header("Location: ../view/rescue-team.php");
exit;
?>

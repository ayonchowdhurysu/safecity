<?php
// CONTROLLER (AJAX): tells the register page if an email is already registered.
// It answers with JSON, not with an HTML page.
header("Content-Type: application/json");
require_once "../model/userModel.php";

$email = "";
if (isset($_GET["email"])) {
    $email = trim($_GET["email"]);
}

$response = ["exists" => false];

if ($email !== "") {
    $response["exists"] = emailExists($email);
}

echo json_encode($response);
?>

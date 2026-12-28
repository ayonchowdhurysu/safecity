<?php
// MODEL: everything that reads or writes the "help_requests" table.
require_once "db.php";

// CREATE: save a new help request.
function addHelpRequest($userId, $location, $people, $type, $details) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "INSERT INTO help_requests (user_id, location, people, type, details) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isiss", $userId, $location, $people, $type, $details);

    return mysqli_stmt_execute($stmt);
}

// READ: requests of one citizen, newest first.
function getRequestsByUser($userId) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT id, location, people, type, status FROM help_requests WHERE user_id = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// READ: all requests with the name of the citizen who sent them.
function getAllRequests() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT help_requests.*, users.name FROM help_requests JOIN users ON help_requests.user_id = users.id ORDER BY help_requests.id DESC");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// READ: number of pending requests.
function countPendingRequests() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status = 'Pending'");

    return mysqli_fetch_assoc($result)["total"];
}

// UPDATE: change the status of a request.
function updateRequestStatus($requestId, $status) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE help_requests SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $requestId);

    return mysqli_stmt_execute($stmt);
}

// DELETE: remove a request.
function deleteRequest($requestId) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM help_requests WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $requestId);

    return mysqli_stmt_execute($stmt);
}
?>

<?php
// MODEL: everything that reads or writes the "evacuees" table.
require_once "db.php";

// CREATE: register a new evacuee household.
function addEvacuee($name, $household, $assistance) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "INSERT INTO evacuees (name, household, assistance) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sis", $name, $household, $assistance);

    return mysqli_stmt_execute($stmt);
}

// READ: all evacuees, newest first.
function getAllEvacuees() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT * FROM evacuees ORDER BY id DESC");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// READ: total number of people in the shelter.
function countEvacueePeople() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT COALESCE(SUM(household), 0) AS total FROM evacuees");

    return (int) mysqli_fetch_assoc($result)["total"];
}

// DELETE: a household leaves the shelter.
function deleteEvacuee($evacueeId) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM evacuees WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $evacueeId);

    return mysqli_stmt_execute($stmt);
}
?>

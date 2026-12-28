<?php
// MODEL: everything that reads or writes the "missions" table.
require_once "db.php";

// READ: all missions.
function getAllMissions() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT * FROM missions ORDER BY id");

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// UPDATE: change the status of a mission.
function updateMissionStatus($missionId, $status) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE missions SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $missionId);

    return mysqli_stmt_execute($stmt);
}
?>

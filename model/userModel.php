<?php
// MODEL: everything that reads or writes the "users" table.
require_once "db.php";

// Find one user by email. Returns the user as an array, or null.
function getUserByEmail($email) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

// Check if an email is already registered.
function emailExists($email) {
    return getUserByEmail($email) !== null;
}

// Save a new user. The password is saved as a hash, never as plain text.
function addUser($name, $email, $phone, $area, $password, $role) {
    $conn = getConnection();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, phone, area, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $phone, $area, $hashedPassword, $role);

    return mysqli_stmt_execute($stmt);
}
?>

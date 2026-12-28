<?php
// MODEL: database connection.
// XAMPP default: user "root" with an empty password.

function getConnection() {
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "safecity";

    // Newer PHP throws an error if the connection fails, so we catch it
    // and show a clear message instead of a blank "HTTP ERROR 500" page.
    try {
        $conn = mysqli_connect($host, $user, $password, $database);
    }
    catch (mysqli_sql_exception $e) {
        die("Database connection failed: " . $e->getMessage() .
            "<br>Check that MySQL is started in XAMPP and that database.sql was imported in phpMyAdmin.");
    }

    return $conn;
}
?>

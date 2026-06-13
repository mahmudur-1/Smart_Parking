<?php
// Enable strict error reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Attempt database connection
    $conn = mysqli_connect("localhost", "root", "", "smart_parking");
    
    // Set charset to handle all characters securely
    mysqli_set_charset($conn, "utf8mb4");
    
} catch (mysqli_sql_exception $e) {
    // Gracefully handle connection failures
    die("Database Connection Failed: " . $e->getMessage());
}
?>
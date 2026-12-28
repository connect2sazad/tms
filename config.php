
<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'tms');

// Connect to MySQL database
$conn = mysqli_connect(
    DB_HOST,
    DB_USER,
    DB_PASSWORD,
    DB_NAME
);

// Check database connection
if ($conn === false) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set character encoding
mysqli_set_charset($conn, 'utf8mb4');

// Define absolute home path
if (!defined('___ABS_PATH___')) {

    // SQL query
    $abs_path_query = "
        SELECT `value`
        FROM `system`
        WHERE `variable` = 'dir_home'
        LIMIT 1
    ";

    // Execute query
    $abs_path_run_query = mysqli_query($conn, $abs_path_query);

    // Check query execution
    if ($abs_path_run_query === false) {
        die("Query execution failed: " . mysqli_error($conn));
    }

    // Fetch result
    $abs_path_fetch = mysqli_fetch_assoc($abs_path_run_query);

    // Check whether directory path exists
    if ($abs_path_fetch !== null && !empty($abs_path_fetch['value'])) {

        define('___ABS_PATH___', $abs_path_fetch['value']);

    } else {

        die("Error: dir_home value not found in system table.");

    }

    // Free result memory
    mysqli_free_result($abs_path_run_query);
}

?>

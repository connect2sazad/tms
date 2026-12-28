<?php

include_once "../config.php";
include_once "../secure.php";

$userid = isset($_POST['userid']) ? $_POST['userid'] : "f";
$full_name = isset($_POST['full_name']) ? $_POST['full_name'] : "f";
$email = isset($_POST['email']) ? $_POST['email'] : "f";
$password = isset($_POST['password']) ? $_POST['password'] : "f";

if ($userid == "f" || $full_name == "f" || $email == "f" || $password == "f") {
    header("Location: ../");
    exit();
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL query
$query = "INSERT INTO `users` (`userid`, `full_name`, `email`, `password`) VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $userid,
    $full_name,
    $email,
    $hashed_password
);

if (mysqli_stmt_execute($stmt)) {
    echo "Successful";
} else {
    echo "Failed: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);

?>
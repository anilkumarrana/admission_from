<?php
session_start();
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM `information` WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['s.no'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: dashboard.php"); // Redirect to a dashboard page
        } else {
            header("Location: admission_login.php?error=notfound");
        }
    } else {
        header("Location: admission_login.php?error=notfound");
    }
    $stmt->close();
}
?>
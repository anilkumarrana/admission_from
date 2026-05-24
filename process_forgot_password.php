<?php
require_once 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT `s.no` FROM `information` WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // In a real system, you would generate a token and send an email here.
        echo "A reset link has been sent to your email address.";
    } else {
        echo "Email address not found.";
    }
    $stmt->close();
}
?>
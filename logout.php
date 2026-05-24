<?php
session_start();
session_destroy();
header("Location: admission_login.php");
?>
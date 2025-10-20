<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
    <meta http-equiv="refresh" content="2;url=home.php">
</head>
<body>
    <h2>You have been logged out successfully.</h2>
    <p>Redirecting to <a href="home.php">Home</a> in 2 seconds...</p>
</body>
</html>

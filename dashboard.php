<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';

if ($theme === 'dark') {
    $bg = "black";
    $color = "white";
} else {
    $bg = "white";
    $color = "black";
}
?>

<body style="background-color: <?= $bg ?>; color: <?= $color ?>;">

<h2>Welcome, <?= $_SESSION['student_id'] ?></h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>

</body>

dashboard.php
<?php
session_start();

$theme = $_COOKIE['theme']??'light';

if(!isset($_SESSION['logged_in'])){
header("Location: login.php");
exit();
}


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme ?>">

<div class="container <?= $theme ?>">
    <h2>Welcome, <?= htmlspecialchars($_SESSION['student_name']) ?></h2>

    <nav>
        <a href="preference.php">Change Theme</a>
        <a href="logout.php">Logout</a>
    </nav>

    <p>This is your student dashboard.</p>
</div>

</body>
</html>

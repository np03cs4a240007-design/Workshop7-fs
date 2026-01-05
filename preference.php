<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + 86400 * 30);
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Preferences - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme ?>">

<div class="container <?= $theme ?>">
    <h2>Choose Theme</h2>
    <form method="POST">
        <select name="theme">
            <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>>Light Mode</option>
            <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>>Dark Mode</option>
        </select>
        <button type="submit">Save Preference</button>
    </form>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
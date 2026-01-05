<?php
require "db.php";

$theme = $_COOKIE['theme'] ?? 'light';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $full_name = $_POST['full_name'];
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, full_name, password_hash)
            VALUES (:student_id, :full_name, :password_hash)";
    $stmt = $conn->prepare($sql);

    try {
        $stmt->execute([
            ':student_id' => $student_id,
            ':full_name' => $full_name,
            ':password_hash' => $hashedPassword
        ]);
        header("Location: login.php");
        exit();
    } catch (PDOException $e) {
        echo "Registration Failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme ?>">

<div class="container <?= $theme ?>">
    <h2>Student Registration</h2>
    <?php if(isset($error)) { echo '<div class="message error">'.$error.'</div>'; } ?>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required>
        Full Name: <input type="text" name="full_name" required>
        Password: <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>

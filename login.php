<?php
session_start();
require 'db.php';

$theme = $_COOKIE['theme'] ?? 'light';

if($_SERVER["REQUEST_METHOD"]=="POST"){
$student_id = $_POST['student_id'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE student_id = :student_id";
$stmt = $conn->prepare($sql);
$stmt->execute([':student_id'=>$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if($student && password_verify($password, $student['password_hash'])){
$_SESSION['logged_in'] = true;
$_SESSION['student_name'] = $student['full_name'];
header('Location: dashboard.php');
exit();

}else{
echo "Invalid Student ID or password.";
}
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login - Student Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= $theme ?>">

<div class="container <?= $theme ?>">
    <h2>Login</h2>
    <?php if(isset($error)) { echo '<div class="message error">'.$error.'</div>'; } ?>
    <form method="POST">
        Student ID: <input type="text" name="student_id" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
</div>

</body>
</html>


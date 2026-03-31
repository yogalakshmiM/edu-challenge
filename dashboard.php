<?php
session_start();

// 🔒 check login
if(!isset($_SESSION['student'])){
    header("Location: index.php");
    exit();
}

// ✅ LOGOUT CODE (ADD THIS)
if(isset($_GET['logout'])){
    session_unset();
    session_destroy();
    header("Location: index.php?msg=logout");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $_SESSION['student']; ?></h2>

<!-- ✅ START QUIZ BUTTON -->
<a href="quiz.php">
    <button>Start Quiz</button>
</a>

</body>
</html>
<?php
session_start();
include "db_connect.php"; // your DB connection file

// Check if student is logged in
if(!isset($_SESSION['student'])){
    header("Location: index.php");
    exit();
}

$student = $_SESSION['student'];
$score = 0;

// Check if form was submitted
if(isset($_POST['ans']) && is_array($_POST['ans'])){
    // Fetch all questions
    $sql = "SELECT * FROM questions";
    $result = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($result)){
        $id = $row['id'];
        $correct_answer = $row['answer']; // make sure your questions table has 'answer' column

        // Compare with submitted answer
        if(isset($_POST['ans'][$id]) && $_POST['ans'][$id] == $correct_answer){
            $score++;
        }
    }

    // Save result to database
    $student_name = mysqli_real_escape_string($conn, $student);
    $sql_insert = "INSERT INTO results (student_name, score) VALUES ('$student_name', '$score')";
    mysqli_query($conn, $sql_insert);
} else {
    echo "<h3>Please answer at least one question.</h3>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        h2 { color: #4CAF50; }
        .score { font-size: 24px; margin: 20px 0; }
        a { text-decoration: none; color: white; background: #4CAF50; padding: 10px 20px; border-radius: 5px; }
        a:hover { background: #45a049; }
    </style>
</head>
<body>
    <h2>Quiz Completed!</h2>
    <div class="score">
        Hello <b><?php echo htmlspecialchars($student); ?></b>, your score is: <b><?php echo $score; ?></b>
    </div>
    <a href="index.php">Go Back to Home</a>
</body>
</html>
<?php
session_start();
include("db.php");

if(!isset($_SESSION['student'])){
header("Location:index.php");
exit();
}

$student = $_SESSION['student'];

if(isset($_POST['submit'])){

$score = 0;

$sql = "SELECT * FROM questions";
$result = mysqli_query($conn,$sql);

$answers = [];

while($row = mysqli_fetch_assoc($result)){

$id = $row['id'];
$correct = $row['answer'];

$selected = isset($_POST['ans'][$id]) ? $_POST['ans'][$id] : "Not Answered";

if($selected == $correct){
$score++;
}

$answers[] = [
"question" => $row['question'],
"selected" => $selected,
"correct" => $correct
];

}

$total = count($answers);
$percentage = ($score/$total)*100;

// Grade
if($percentage >= 80){
$grade = "A";
$message = "Excellent 🎉";
}
elseif($percentage >= 60){
$grade = "B";
$message = "Good 👍";
}
elseif($percentage >= 40){
$grade = "C";
$message = "Average 🙂";
}
else{
$grade = "D";
$message = "Need Improvement 📚";
}

// Pass / Fail
if($percentage >= 40){
$status = "PASS ✅";
}else{
$status = "FAIL ❌";
}

// Save Result
mysqli_query($conn,"INSERT INTO results(student_name,score,taken_on)
VALUES('$student','$score',NOW())");

?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Result</title>

<style>

body{
font-family: Arial;
background: linear-gradient(135deg,#0d6efd,#5aa2ff);
padding:20px;
margin:0;
}

.box{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
margin-bottom:20px;
}

.correct{
color:#198754;
font-weight:bold;
}

.wrong{
color:#dc3545;
font-weight:bold;
}

h2{
color:#0d6efd;
}

hr{
border:none;
height:1px;
background:#ddd;
margin:15px 0;
}

</style>

</head>

<body>

<div class="box">

<h2>Quiz Result</h2>

<p><b>Student :</b> <?php echo $student; ?></p>

<p><b>Score :</b> <?php echo $score; ?> / <?php echo $total; ?></p>

<p><b>Percentage :</b> <?php echo round($percentage,2); ?>%</p>

<p><b>Grade :</b> <?php echo $grade; ?></p>

<p><b>Status :</b> <?php echo $status; ?></p>

<p><b>Performance :</b> <?php echo $message; ?></p>

</div>

<div class="box">

<h2>Answers Review</h2>

<?php foreach($answers as $ans){ ?>

<p><b>Question :</b> <?php echo $ans['question']; ?></p>

<p>
Your Answer : 
<span class="<?php echo ($ans['selected']==$ans['correct']) ? 'correct' : 'wrong'; ?>">
<?php echo $ans['selected']; ?>
</span>
</p>

<p class="correct">
Correct Answer : <?php echo $ans['correct']; ?>
</p>

<hr>

<?php } ?>

</div>

</body>
</html>

<?php
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>

<style>

body{
font-family: Arial;
background: linear-gradient(135deg,#0d6efd,#5aa2ff);
margin:0;
padding:20px;
}

h2{
color:white;
text-align:center;
margin-bottom:20px;
}

form{
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
width:80%;
margin:auto;
}

p{
font-size:16px;
font-weight:bold;
color:#0d6efd;
}

input[type="radio"]{
margin-right:8px;
}

button{
background:#0d6efd;
color:white;
padding:12px 20px;
border:none;
border-radius:5px;
cursor:pointer;
margin-top:20px;
font-size:16px;
}

button:hover{
background:#084298;
}

</style>

</head>

<body>

<h2>Welcome <?php echo $_SESSION['student']; ?></h2>

<form method="post">

<?php

$sql = "SELECT * FROM questions";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){
?>

<p>
<?php echo $row['question']; ?>
</p>

<input type="radio" name="ans[<?php echo $row['id']; ?>]" 
value="<?php echo $row['option1']; ?>">
<?php echo $row['option1']; ?><br>

<input type="radio" name="ans[<?php echo $row['id']; ?>]" 
value="<?php echo $row['option2']; ?>">
<?php echo $row['option2']; ?><br>

<input type="radio" name="ans[<?php echo $row['id']; ?>]" 
value="<?php echo $row['option3']; ?>">
<?php echo $row['option3']; ?><br>

<input type="radio" name="ans[<?php echo $row['id']; ?>]" 
value="<?php echo $row['option4']; ?>">
<?php echo $row['option4']; ?><br><br>

<?php } ?>

<button type="submit" name="submit">Submit Quiz</button>

</form>

</body>
</html>
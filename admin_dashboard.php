<?php
session_start();
include 'db.php';

// Only admin access
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// Add question
if(isset($_POST['add_question'])){
    $question = $_POST['question'];
    $option1 = $_POST['option1'];
    $option2 = $_POST['option2'];
    $option3 = $_POST['option3'];
    $option4 = $_POST['option4'];
    $answer  = $_POST['answer'];

    $stmt = $conn->prepare("INSERT INTO questions 
    (question, option1, option2, option3, option4, answer) 
    VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss", 
    $question, $option1, $option2, 
    $option3, $option4, $answer);

    $stmt->execute();
    $stmt->close();

    $msg = "Question Added Successfully!";
}

// Fetch questions
$questions = $conn->query("SELECT * FROM questions ORDER BY id DESC");

// Fetch results
$result = mysqli_query($conn, 
"SELECT * FROM results ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>

body{
font-family: Arial;
background:#f0f6ff;
margin:0;
}

.header{
background:#0d6efd;
color:white;
padding:15px;
font-size:20px;
}

.container{
width:90%;
margin:auto;
padding:20px;
}

.section{
background:white;
padding:20px;
margin-top:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
color:#0d6efd;
}

input,textarea{
width:100%;
padding:10px;
margin:8px 0;
border-radius:5px;
border:1px solid #ccc;
}

textarea{
height:80px;
}

button{
background:#0d6efd;
color:white;
padding:10px;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#084298;
}

.card{
background:#f7fbff;
padding:15px;
margin-top:15px;
border-left:5px solid #0d6efd;
border-radius:8px;
}

.result-card{
background:#eef5ff;
padding:15px;
margin-top:15px;
border-left:5px solid green;
border-radius:8px;
}

.success{
color:green;
font-weight:bold;
}

.logout{
float:right;
background:red;
color:white;
padding:5px 15px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>
<div class="header">
Welcome <?php echo $_SESSION['admin']; ?>
<a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

<!-- Add Question -->
<div class="section">

<h2>Add Question</h2>

<?php 
if(isset($msg)) 
echo "<p class='success'>$msg</p>"; 
?>

<form method="post">

<textarea name="question" 
placeholder="Enter Question" required></textarea>

<input type="text" name="option1" 
placeholder="Option 1" required>

<input type="text" name="option2" 
placeholder="Option 2" required>

<input type="text" name="option3" 
placeholder="Option 3" required>

<input type="text" name="option4" 
placeholder="Option 4" required>

<input type="text" name="answer" 
placeholder="Correct Answer" required>

<button name="add_question">
Add Question
</button>

</form>

</div>

<!-- Questions -->
<div class="section">

<h2>All Questions</h2>

<?php while($row = $questions->fetch_assoc()){ ?>

<div class="card">

<b>Question :</b> 
<?php echo $row['question']; ?><br><br>

<b>Options :</b><br>

1. <?php echo $row['option1']; ?><br>
2. <?php echo $row['option2']; ?><br>
3. <?php echo $row['option3']; ?><br>
4. <?php echo $row['option4']; ?><br><br>

<b>Answer :</b> 
<?php echo $row['answer']; ?>

</div>

<?php } ?>

</div>

<!-- Results -->
<div class="section">

<h2>Student Results</h2>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="result-card">

<b>Student :</b> 
<?php echo $row['student_name']; ?><br>

<b>Score :</b> 
<?php echo $row['score']; ?><br>

<b>Date :</b> 
<?php echo $row['taken_on']; ?>

</div>

<?php } ?>

</div>

</div>

</body>
</html>
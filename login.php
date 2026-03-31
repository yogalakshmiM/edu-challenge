<?php
session_start();
include("db.php");

if(isset($_POST['login']))
{
$email = $_POST['email'];
$pass = $_POST['password'];

$res = mysqli_query($conn,
"SELECT * FROM students WHERE email='$email' AND password='$pass'");

if(mysqli_num_rows($res)>0)
{
$_SESSION['student']=$email;
header("Location: dashboard.php");
exit();
}
else
{
$error="Invalid Login Details";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Login</title>

<style>
body{
background: linear-gradient(to right,#667eea,#764ba2);
font-family: Arial;
}

.box{
width:380px;
background:white;
padding:30px;
margin:100px auto;
border-radius:10px;
box-shadow:0px 0px 15px gray;
text-align:center;
}

input{
width:95%;
padding:10px;
margin:10px;
border-radius:5px;
border:1px solid gray;
}

button{
width:100%;
padding:10px;
background:#667eea;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#4c5fd7;
}

.error{
color:red;
}

a{
text-decoration:none;
color:#333;
display:block;
margin-top:10px;
}
</style>

</head>

<body>

<div class="box">

<h2>Student Login</h2>

<?php
if(isset($error)){
echo "<p class='error'>$error</p>";
}
?>

<form method="post">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>


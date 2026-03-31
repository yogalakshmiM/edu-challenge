<?php
session_start();
include("db.php");

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$sql = "SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password' 
        AND role='$role'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

    if($role == "admin"){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    }
    else if($role == "student"){
        $_SESSION['student'] = $username;
        header("Location: quiz.php");
        exit();
    }

}else{
    $msg = "Invalid Login";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>

body{
font-family: Arial;
background: linear-gradient(135deg,#0d6efd,#5aa2ff);
height:100vh;
margin:0;
display:flex;
justify-content:center;
align-items:center;
}

.box{
width:350px;
background:white;
padding:25px;
border-radius:8px;
box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

h2{
text-align:center;
color:#0d6efd;
margin-bottom:15px;
}

input,select,button{
width:100%;
padding:10px;
margin-top:12px;
border-radius:5px;
border:1px solid #ccc;
font-size:14px;
}

input:focus,select:focus{
border-color:#0d6efd;
outline:none;
box-shadow:0 0 5px rgba(13,110,253,0.4);
}

button{
background:#0d6efd;
color:white;
border:none;
cursor:pointer;
font-size:15px;
}

button:hover{
background:#084298;
}

a{
text-decoration:none;
color:#0d6efd;
font-weight:bold;
}

a:hover{
text-decoration:underline;
}

.error{
color:red;
text-align:center;
margin-top:10px;
}

</style>

</head>

<body>

<div class="box">

<h2>Login</h2>

<?php
if(isset($msg)){
echo "<p class='error'>$msg</p>";
}
?>

<form method="post">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<select name="role" required>
<option value="">Select Role</option>
<option value="student">Student</option>
<option value="admin">Admin</option>
</select>

<button type="submit" name="login">Login</button>

</form>

<br>

<a href="register.php">Register</a>

</div>

</body>
</html>
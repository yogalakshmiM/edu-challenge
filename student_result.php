<?php
include "db.php";

$score=0;

foreach($_POST['ans'] as $id=>$ans){
$res=$conn->query("SELECT * FROM questions WHERE id=$id");
$row=$res->fetch_assoc();

if($row['answer']==$ans){
$score++;
}
}

echo "Your Score: ".$score;
?>
<a href="dashboard.php">Back</a>
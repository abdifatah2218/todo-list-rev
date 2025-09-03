
<?php

/*$host = 'localhost';
$user = 'root';       // change if needed
$password = '';       // change if needed
$dbname = 'todo_app';
*/
//$conn = new mysqli($host, $user, $password, $dbname);
$conn = new mysqli("localhost", "root","" ,"todolist1" );

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);

    
}
if(isset($_POST["addtask"])){

$task=$_POST["task"];
$conn->query("INSERT INTO tasks(task) VALUES('$task')");

header("location:index.php");


}

if(isset($_GET["delete"])){

    $id=$_GET["delete"];
    $conn->query("DELETE FROM tasks WHERE id ='$id'");
    header("location:index.php");
}
    if(isset($_GET["complete"])){

    $id=$_GET["complete"];
    $conn->query("UPDATE   tasks  SET status ='completed'WHERE id ='$id'");
    header("location:index.php");
}
$result=$conn->query("SELECT *FROM tasks ORDER BY id DESC");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>to dolist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">



<h1>to dolist</h1>
    <form action="index.php" method="post">

<input type="text" name="task" placeholder="enter new task">
<button type="submit" name="addtask">submit</button>

    </form>
<ul>

<?php while( $row=$result->fetch_assoc()):?>

    <li class ="<?php  echo $row["status"]?>">
<strong><?php echo $row["task"]; ?>

<div class="actions">

<a href="index.php?complete=<?php echo$row["id"];?>">complete</a>
<a href="index.php?delete=<?php echo$row["id"];?> ">delete</a>
  



</div>
    </li>
<?php endwhile ?>
</ul>

    </div>
    
</body>
</html>



<?php






// in that li after task add semi colon
// fecth ass :
// php echo id should not outside the href
// no space aftercomple and delete in href
// next to php write = sign before complete or delete
// add task insert to db then fetch
// complete and delete fetch then inset to db
?>
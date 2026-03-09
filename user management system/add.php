<?php
include "db.php";

if(isset($_POST['add'])){

$name = $_POST['name'];
$email = $_POST['email'];

$sql = "INSERT INTO users(name,email) VALUES('$name','$email')";

mysqli_query($conn,$sql);

header("Location: users.php");
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name">

<input type="email" name="email" placeholder="Email">

<button name="add">Add User</button>

</form>
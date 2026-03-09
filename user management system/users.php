<?php
include "db.php";

$sql = "SELECT * FROM users";
$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

echo $row['name']." ";
echo $row['email']." ";

?>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>

<br><br>

<?php
}
?>

<a href="add.php">Add User</a>
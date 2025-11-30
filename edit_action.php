<?php
include 'db.php';
$id = $_POST['id'];
$name = $_POST['name'];
$number = $_POST['number'];
$sql = "UPDATE record SET name = '$name', number = '$number' WHERE id = $id";
$result = mysqli_query($conn, $sql);
if ($result) {
    header('Location:form.php');
}
?>
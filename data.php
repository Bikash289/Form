<?php
$name = $_POST['name'];
$number = $_POST['contact'];

echo "Name is: " . $name . "Contact number is: " . $number;
include 'db.php';
$sql = "INSERT INTO record(name, number) VALUES('$name', '$number')";
$result = mysqli_query($conn, $sql);
if ($result) {
    header('Location:form.php');
}
?>
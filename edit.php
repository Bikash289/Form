<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>Bikash Contact App</h1>
    </header>
    <h2>Update Contact</h2>
    <?php
    include 'db.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM record WHERE id = " . $id;
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        $studentname = $row['name'];
        $studentnumber = $row['number'];
    }
    ?>
    <form action="edit_action.php" method="post">
        <div class="main">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value="<?php global $studentname; echo $studentname ?>" placeholder="Name" required><br><br>
            <label for="contact">Contact:</label><br>
            <input type="number" id="contact" name="contact" value="<?php global $studentnumber; echo $studentnumber ?>" placeholder="Number" required><br><br>
            <input type="hidden" id="id" name="id" value="<?php global $id; echo $id ?>" placeholder="Number" required>
            <input type="submit" value="Update">

        </div>
    </form>
</body>

</html>
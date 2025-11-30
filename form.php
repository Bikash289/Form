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
    <form action="data.php" method="post">
        <div class="main">
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" placeholder="Name" required><br><br>
            <label for="contact">Contact:</label><br>
            <input type="number" id="contact" name="contact" placeholder="Number" required><br><br>
            <input type="submit" value="submit">

        </div>
    </form>
    <hr>
    <h2>List of Contact</h2>
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Contact No</th>
            <th>Action</th>
        </tr>

        <?php
        include 'db.php';
        $sql = "SELECT * FROM record";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $name = $row['name'];
                $number = $row['number'];

                ?>
                <tr>
                    <td><?php echo $name ?></td>
                    <td><?php echo $number ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $id ?>">Update</a>
                        <a href="delete.php?id=<?php echo $id ?>">Delete</a>
                    </td>

                </tr>


                <?php
            }
        }

        ?>

    </table>
</body>

</html>
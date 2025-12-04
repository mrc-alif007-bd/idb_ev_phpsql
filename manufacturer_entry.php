<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "idb_evidance";
$db = new mysqli($host, $user, $password, $database);
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,
        tr,
        th,
        td {
            border: 1px solid #000;
            border-collapse: collapse;
        }

        .data {
            float: left;
            margin-left: 25px;

        }

        iframe {
            float: left;
            margin-left: 25px;

        }
    </style>
</head>



<body>

    <h3>Data Insert Form</h3>
    <form action="" method="post">
        Name : <br>
        <input type="text" name="name" placeholder="Enter your Name"> <br>
        Address : <br>
        <textarea name="address" rows="3" cols="21" placeholder="Enter your Address" id=""></textarea> <br>
        Contact : <br>
        <input type="number" name="contact_no"> <br><br>

        <input type="submit" name="submit" value="SUBMIT"> <br>
    </form>

    <?php
    if (isset($_REQUEST['submit'])) {
        extract($_REQUEST);

        $sql = "CALL Manufacturer_entry('$name','$address','$contact_no')";
        $db->query($sql);

        if ($db->affected_rows) {
            echo "<h3><b>Inserted<b></h3>";
        }
    }

    ?>

    <h3>Menufacturer List</h3>
    <table>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Address</th>
            <th>Contact</th>
            <th>action</th>
        </tr>
        <?php

        $sql = "SELECT * FROM manufacturer";
        $rawData = $db->query($sql);
        while ($row = $rawData->fetch_assoc()):
        ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['address']; ?></td>
                <td><?php echo $row['contact_no']; ?></td>
                <td><a href="delete_manufacturer.php?id=<?php echo $row['id']; ?>" onclick="return confrim('are you sure you want to delete !!')">Delete</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <button><a href="product_list.php">Product list</a></button>
    <button><a href="view.php">View list</a></button>
</body>

</html>
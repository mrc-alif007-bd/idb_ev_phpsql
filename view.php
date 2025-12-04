<?php 
$host="localhost";
$user="root";
$password="";
$database="idb_evidance";
$db= new mysqli($host, $user, $password, $database);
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
            border: 2px solid #000;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <h3>Product List over 5000 taka</h3>
    <table>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>price</th>
            <th>Manufacturer Company</th>
        </tr>
        <?php
        $sql = "SELECT * FROM product_list";
        $rawData = $db->query($sql);
        while($row = $rawData->fetch_assoc()):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td style="text-align: center;"><?php echo $row['Manufacturer Company']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <button><a href="manufacturer_entry.php">Enter New Menufacturer</a></button>
    <button><a href="product_list.php">Product list</a></button>
</body>
</html>
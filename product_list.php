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
            border: 1px solid #000;
            border-collapse: collapse;
        }
        .data{
            float: left;
            margin-left: 25px;
            
        }
        iframe{
            float: left;
             margin-left: 25px;
             
        }
    </style>
</head>
<body>
     <h3>Product List</h3>
         <table>
            <tr>
            <th>Id</th>
            <th>Name</th>
            <th>price</th>
            <th>manufacturer_id</th>
            
        </tr>

        <?php

         $sql = "SELECT * FROM  product";
         $rawData = $db->query($sql);
         while ($row = $rawData->fetch_assoc()):
         ?>
             <tr>
                 <td><?php echo $row['id']; ?></td>
                 <td><?php echo $row['name']; ?></td>
                 <td><?php echo $row['price']; ?></td>
                 <td style="text-align: center;"><?php echo $row['manufacturer_id']; ?></td>
             </tr>
         <?php endwhile; ?>
         </table> 

         <button><a href="manufacturer_entry.php">Manufaturer list</a></button>
         <button><a href="view.php">View list</a></button>
</body>
</html>
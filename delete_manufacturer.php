<?php

$host="localhost";
$user="root";
$password="";
$database="idb_evidance";
$db= new mysqli($host, $user, $password, $database);
if ($db->connect_error) {
     die("Connection failed: " . $db->connect_error);
  }




$id = $_GET['id'];

$sql = "DELETE FROM manufacturer WHERE id=$id"; 
$db->query($sql);

if ($db->affected_rows) {
    echo "<h3><b>Inserted<b></h3>";
}

header("Location:manufacturer_entry.php");

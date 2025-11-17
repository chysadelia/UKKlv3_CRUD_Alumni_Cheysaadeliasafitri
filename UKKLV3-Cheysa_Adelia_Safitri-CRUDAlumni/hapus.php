<?php
include 'koneksi.php';
$Id = $_GET['Id'];
mysqli_query($conn, "DELETE FROM alumni WHERE id=$id");
header("Location: index.php");
?>
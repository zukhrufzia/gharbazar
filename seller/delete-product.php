<?php
session_start();
include('../conn.php');

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'seller') {
    header("location:../login.php");
    exit();
}
if(isset($_GET['id']))
{
    $id=$_GET['id'];
    $delete=mysqli_query($conn, "DELETE FROM `products` WHERE id=$id");
    echo"
    <script>
   alert('record deleted');
   window.location.href=('products.php');
    </script>
";
}
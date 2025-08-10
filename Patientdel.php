<?php
    include '../config.php';
    $Email_Id = $_GET['Email_Id'];
    $result = mysqli_query($conn, "DELETE FROM employee WHERE Emai_Id=$Email_Id");
    header("Location:../adminhome.php");
?>
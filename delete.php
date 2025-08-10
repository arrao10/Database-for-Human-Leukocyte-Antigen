<?php
    include 'config.php';
    $Email_Id = $_GET['Email_Id'];
    $delete= mysqli_query($conn, "DELETE FROM patient WHERE Email_Id='$Email_Id'");
    header("Location:deletepatient.php"); 
?>

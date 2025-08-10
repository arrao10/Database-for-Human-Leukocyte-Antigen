<!DOCTYPE html>
<html lang="en">
<?php
    session_start();
    session_regenerate_id(true);
    if(!isset($_SESSION['AdminLoginId']))
    {
        header("location:admin.php");
    }
?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/adminhome.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>  
    <div class="container">
        <h3>  Welcome Administrator</h3>
            <div class="content">
                <div class="grow pic">
                    <a href="twopatientsearch.php">  
                    <img class="pic" src="Images/Search.png" width="150px" height="150px" alt="Patient Login">
                    </a>
                    <h3>Patient Details</h3>
                </div>
                <div class="grow pic">
                    <a href="deletepatient.php">  
                    <img class="pic" src="Images/Delete.png" width="150px" height="150px"  alt="Appointment">
                    </a>
                    <h3>Delete Patient Details</h3>
                </div>
                <div class="grow pic">
                    <a href="twoUpdates.php">  
                    <img class="pic" src="Images/Update.png" width="150px" height="150px"  alt="View Result">
                    </a>
                    <h3>Update Details</h3>
                </div>
                <div class="grow pic">
                    <a href="donation.php">  
                    <img class="pic" src="Images/Donation.png" width="150px" height="150px" alt="Donation">
                    </a>
                    <h3>Backup For Donator Details</h3>
                </div>
            </div>
    </div>
    <div>
        <form method="post" action="<?php $_SERVER['PHP_SELF'] ?>">
            <div class="text-center">
                <button type="submit" name="Logout" class="btn">Logout</button>
            </div>          
        </form>
    </div>   
    <?php
        if(isset($_POST['Logout']))
        {
            session_destroy();
            header("location:admin.php");
        }
    ?>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
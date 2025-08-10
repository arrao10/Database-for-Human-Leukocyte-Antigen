<!DOCTYPE html>
<?php
    session_start();
    session_regenerate_id(true);
    if(!isset($_SESSION['PatientLoginId']))
    {
        header("location:Patient Login.php");
    }
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/patienthome.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>  
    <?php
        include 'config.php';
    ?>
    <div class="container">
        <h3>Welcome To The Patient Portal </h3>
        <?php 
            if(isset($_POST['Login']))
            {
                $Email_Id=$_POST('Email_Id');
                $query="SELECT * FROM `patient` WHERE Email_Id='$Email_Id'";
                $query_run=mysqli_query($conn,$query);
            }
        ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead></thead>
                <tr>
                    <th scope="col" >First_Name</th>
                    <th scope="col" >Last_Name</th>
                    <th scope="col" >Gender</th>
                    <th scope="col" >Birth_Date</th>
                    <th scope="col" >Contact_Number</th>
                    <th scope="col" >Email_Id</th>
                    <th scope="col" >Address</th>
                    <th scope="col" >Country</th>
                    <th scope="col" >Hospital_Name</th>
                    <th scope="col" >Blood_Group</th>
                    <th scope="col" >Register_Date</th>
                    <th scope="col" >Doctor_Name</th>
                    <th scope="col" >HLA_Type</th>
                </tr>
                </thead>
                <tbody>    
                    <?php
                    if(mysqli_num_rows($query_run)>0)
                    {
                        while($rows = mysqli_fetch_araay($query_run))
                        {
                            ?>
                                <tr> 
                                    <td><?php  echo $row['First_Name']; ?></td>
                                    <td><?php  echo $row['Last_Name']?></td>
                                    <td><?php  echo $row['Gender']; ?></td>
                                    <td><?php  echo $row['Birth_Date']; ?> </td>
                                    <td><?php  echo $row['Contact_Number']; ?></td>
                                    <td><?php  echo $row['Email_Id']; ?> </td>
                                    <td><?php  echo $row['Address']; ?></td>
                                    <td><?php  echo $row['Country']; ?> </td>
                                    <td><?php  echo $row['Hospital_Name']; ?></td>
                                    <td><?php  echo $row['Blood_Group']; ?> </td>
                                    <td><?php  echo $row['Register_Date']; ?> </td>
                                    <td><?php  echo $row['Doctor_Name']; ?> </td>
                                    <td><?php  echo $row['HLA_Type']; ?> </td>
                                </tr>
                            <?php 
                        }
                    }
                    else
                    {
                        ?>
                            <tr>
                                <td colspan="6">No Record Found</td>
                            </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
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
            header("location:Patient Login.php");
        }
    ?>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
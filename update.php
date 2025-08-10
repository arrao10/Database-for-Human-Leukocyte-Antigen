<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/update.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <div class="container">
        <h3>Update Patient Details</h3>
            <form method="post" class="tabletext">
                <?php
                    include 'config.php';
                    $Email_Id = $_GET['Email_Id'];
                    $showdata= mysqli_query($conn, "SELECT * FROM patient WHERE Email_Id='$Email_Id'");
                    $arrdata=mysqli_fetch_array($showdata);
                ?>
                <?php
                    if(isset($_POST['submit']))
                    {
                        $Email_Id_Update = $_GET['Email_Id'];
                        $First_Name = $_POST['First_Name'];
                        $Last_Name = $_POST['Last_Name'];
                        $Gender = $_POST['Gender'];
                        $Birth_Date =$_POST['Birth_Date'];
                        $Contact_Number = $_POST['Contact_Number'];
                        $Email_Id = $_POST['Email_Id'];
                        $Address = $_POST['Address'];
                        $Blood_Group = $_POST['Blood_Group'];
                        $Hospital_Name = $_POST['Hospital_Name'];
                
                        $query="UPDATE patient SET `First_Name`='$First_Name',`Last_Name`='$Last_Name',`Gender`='$Gender',`Birth_Date`='$Birth_Date',`Contact_Number`='$Contact_Number',`Email_Id`='$Email_Id', `Address`='$Address',`Blood_Group`='$Blood_Group',`Hospital_Name`='$Hospital_Name' 
                                WHERE Email_Id='$Email_Id_Update' ";
                        $result =mysqli_query($conn,$query);
                        if($result)
                        {
                            echo '<div class="alert"><strong> Success!</strong> Your have Updated Successfully.</div>';
                            header("location:updatepatient.php");
                        }
                        else
                        {
                            echo '<div class="alert"><strong>Error!</strong> Your Updation Process is not Successful. Please try again once.</div>';
                        }
                    }
                ?>
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" class="form-control" value="<?php echo $arrdata['First_Name']; ?>" name="First_Name" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" class="form-control" value="<?php echo $arrdata['Last_Name']; ?>" name="Last_Name">
                </div>
                <div class="rs-select2 js-select-simple select--no-search form-group">
                    <label>Gender</label>
                        <select class="form-control" value="<?php echo $arrdata['Gender']; ?>" name="Gender">
                            <option hidden selected>-Select-</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="select-dropdown"></div>
                </div>
                <div class="form-group">
                    <label>Birth Date</label>
                    <input type="date" class="form-control" value="<?php echo $arrdata['Birth_Date']; ?>" name="Birth_Date" required>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input class="form-control" type="number" value="<?php echo $arrdata['Contact_Number']; ?>" name="Contact_Number" required>
                </div>
                <div class="form-group">
                    <label>Email Id</label>
                    <input type="email" class="form-control" value="<?php echo $arrdata['Email_Id']; ?>" name="Email_Id" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input class="form-control" type="text" value="<?php echo $arrdata['Address']; ?>" name="Address" required>
                </div>
                <div class="form-group">
                    <label>Blood Group</label>
                    <input class="form-control" type="text" value="<?php echo $arrdata['Blood_Group']; ?>" name="Blood_Group" required>
                </div>
                <div class="form-group">
                    <label>Hospital Name (Near Your Location)</label>
                    <input class="form-control" type="text" value="<?php echo $arrdata['Hospital_Name']; ?>" name="Hospital_Name" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn">Update</button>
                </div>          
            </form>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
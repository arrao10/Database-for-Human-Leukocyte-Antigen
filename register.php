<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/register.css">
</head>
<body>
    <?php
        include 'config.php';
        if(isset($_POST['submit']))
        {
            $First_Name = $_POST['First_Name'];
            $Last_Name = $_POST['Last_Name'];
            $Gender = $_POST['Gender'];
            $Birth_Date =$_POST['Birth_Date'];
            $Contact_Number = $_POST['Contact_Number'];
            $Email_Id = $_POST['Email_Id'];
            $Address = $_POST['Address'];
            $Hospital_Name = $_POST['Hospital_Name'];
            $Blood_Group = $_POST['Blood_Group'];
            $Password = $_POST['Password'];
            
            $query=mysqli_query($conn,"SELECT * FROM `patient` WHERE Email_Id='$Email_Id'");
            if(mysqli_num_rows($query)>0)
            {
                echo '<div class="alert"><strong>Error!</strong> Your Registeration can\'t be Processed. Please try again with different Email Id.</div>';
            }
            else
            {
                $sql = "INSERT INTO `patient`(`First_Name`, `Last_Name`,`Gender`,`Birth_Date`,`Contact_Number`, `Email_Id`,`Address`, `Hospital_Name`, `Blood_Group`, `Password`) VALUES ('$First_Name','$Last_Name','$Gender','$Birth_Date','$Contact_Number','$Email_Id','$Address','$Hospital_Name','$Blood_Group','$Password')";
                $result =mysqli_query($conn,$sql);
                if($result)
                {
                    echo '<div class="alert"><strong> Success!</strong> Your are Registered Successfully.</div>';
                }
                else
                {
                    echo '<div class="alert"><strong>Error!</strong> Your Registeration Process is not Successful. Please try again once.</div>';
                }
            }
        }
    ?>
    <?php
        include 'header.php';
    ?>
    <div class="container">
        <h3>Registeration Portal</h3>
            <form method="post" class="tabletext">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" class="form-control" name="First_Name" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="Last_Name">
                </div>
                <div class="rs-select2 js-select-simple select--no-search form-group">
                    <label>Gender</label>
                        <select class="form-control" name="Gender">
                            <option hidden selected>-Select-</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    <div class="select-dropdown"></div>
                </div>
                <div class="form-group">
                    <label>Birth Date</label>
                    <input type="date" class="form-control" name="Birth_Date" required>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input class="form-control" type="number" name="Contact_Number" required>
                </div>
                <div class="form-group">
                    <label>Email Id</label>
                    <input type="email" class="form-control" name="Email_Id" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input class="form-control" type="text" name="Address" required>
                </div>
                <div class="form-group">
                    <label>Hospital Name (Near Your Location)</label>
                    <input class="form-control" type="text" name="Hospital_Name" required>
                </div>
                <div class="form-group">
                    <label>Blood Group</label>
                    <input class="form-control" type="text" name="Blood_Group" required>
                </div>
                <div class="form-group">
                    <label>Password (Of Your Choice)</label>
                    <input class="form-control" type="Password" name="Password" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn">Register</button>
                </div>          
            </form>
    </div>
    <nav>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/donate.css">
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
            $Amount = $_POST['Amount'];
            
            $sql = "INSERT INTO `donate`(`First_Name`, `Last_Name`,`Gender`,`Birth_Date`,`Contact_Number`, `Email_Id`,`Address`, `Amount`) VALUES ('$First_Name','$Last_Name','$Gender','$Birth_Date','$Contact_Number','$Email_Id','$Address','$Amount')";
            $result =mysqli_query($conn,$sql);
            if($result)
            {
                echo '<div class="alert"><strong> Success!</strong> Your Donation has been Submitted Successfully.</div>';
            }
            else
            {
                echo '<div class="alert"><strong>Error!</strong> Your Donation has not been Submitted.</div>';
            }
        }
    ?>
   <?php
        include 'header.php';
    ?>
    <div class="container">
        <h3>Donation Portal</h3>
            <form method="post" class="tabletext">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" class="form-control" name="First_Name" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="Last_Name" required>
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
                    <label>Amount(in &#8377) you Wish to Donate</label>
                    <input class="form-control" type="number" name="Amount" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn">Donate</button>
                </div>          
            </form>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
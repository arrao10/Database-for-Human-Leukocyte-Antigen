<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/Patient Login.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <?php
        require('config.php');
        function input_filter($data)
        {
            $data=trim($data);
            $data=stripcslashes($data);
            $data=htmlspecialchars($data);
            return $data;
        }
        if(isset($_POST['Login']))
        {
            $Email_Id=input_filter($_POST['Email_Id']);
            $Password=input_filter($_POST['Password']);
            $Email_Id=mysqli_real_escape_string($conn,$Email_Id);
            $Password=mysqli_real_escape_string($conn,$Password);
            $query="SELECT *FROM `patient` WHERE `Email_Id`=? AND `Password`=?";
            if($stmt=mysqli_prepare($conn,$query))
            {
                mysqli_stmt_bind_param($stmt,"ss",$Email_Id,$Password);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt)==1)
                {
                    session_start();
                    $_SESSION['PatientLoginId']=$Email_Id;
                    header("location:resultshla.php");
                }
                else
                {
                    '<div class="alert"><strong> Invalid Email Id or Password!</strong> Please Try Again.</div>';
                }
                mysqli_stmt_close($stmt);
            }
            else
            {
                echo '<div class="alert"><strong> SQL Query cannot be Prepared.</strong></div>';
            }
        }
    ?>  
    <div class="container">
        <h3>Patient Login Portal</h3>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'])?>">
        <div class="form-group">
            <label>Email Id</label>
            <input class="form-control" type="text" name="Email_Id" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input class="form-control" type="Password" name="Password" required>
        </div>
        <div class="text-center">
            <button type="submit" name="Login" class="btn">Login</button>
        </div> 
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
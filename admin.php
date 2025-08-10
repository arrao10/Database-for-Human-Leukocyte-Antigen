<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/admin.css">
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
            $AdminName=input_filter($_POST['AdminName']);
            $AdminPass=input_filter($_POST['AdminPass']);
            $AdminName=mysqli_real_escape_string($conn,$AdminName);
            $AdminPass=mysqli_real_escape_string($conn,$AdminPass);
            $query="SELECT *FROM `admin_login` WHERE `Admin_Name`=? AND `Admin_Password`=?";
            if($stmt=mysqli_prepare($conn,$query))
            {
                mysqli_stmt_bind_param($stmt,"ss",$AdminName,$AdminPass);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt)==1)
                {
                    session_start();
                    $_SESSION['AdminLoginId']=$AdminName;
                    header("location:adminhome.php");
                }
                else
                {
                    '<div class="alert"><strong> Invalid Admin Name or Password!</strong> Please Try Again.</div>';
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
        <h3>Admin Login Portal</h3>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'])?>">
                <div class="form-group">
                    <label>Username</label>
                    <input class="form-control" type="text" name="AdminName" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input class="form-control" type="Password" name="AdminPass" required>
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
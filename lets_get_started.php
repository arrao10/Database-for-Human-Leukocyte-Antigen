<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/lets_get_started.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <div class="container">
        <div class="content">
            <div class="grow pic">
                <a href="register.php">  
                <img class="pic" src="Images/Register.png" width="150px" height="150px"  alt="Register">
                </a>
                <h3>Register Now</h3>
            </div>
            <div class="grow pic">
                <a href="Donate.php">  
                <img class="pic" src="Images/Donate.png" width="150px" height="150px"  alt="Donate">
                </a>
                <h3>Help Us By Donating</h3>
            </div>
            <div class="grow pic">
                <a href="Patient Login.php">  
                <img class="pic" src="Images/Results.png" width="150px" height="150px"  alt="View Result">
                </a>
                <h3>View Your HLA Type</h3>
            </div>
        </div>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
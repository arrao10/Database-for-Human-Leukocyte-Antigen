<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/twopatientsearch.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <div class="container">
        <div class="content">
            <div class="grow pic">
                <a href="searchpatient.php">  
                <img class="pic" src="Images/Search Single Patient Details.png" width="150px" height="150px" alt="Search Single Patient Details">
                </a>
                <h3>Search Single Patient <br> Details</h3>
            </div>
            <div class="grow pic">
                <a href="allpatientsearch.php">  
                <img class="pic" src="Images/Search All Patient Details.png" width="150px" height="150px"  alt="Search All Patient Details">
                </a>
                <h3>Search All Patient <br> Details</h3>                   
            </div>
            <div class="grow pic">
                <a href="genderpatientsearch.php">  
                <img class="pic" src="Images/Gender Icon.png" width="150px" height="150px"  alt="Search Patient Based on Gender">
                </a>
                <h3>Search Patient Details <br> Based on Gender</h3>                   
            </div>
        </div>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/resultshla.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <?php
        include 'config.php';
    ?>
    <div class="container">
        <h3>Search And View The HLA Type Obtained By HLA Test</h3>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" >
                <div class="form-group">
                    <label>Email Id</label>
                    <input class="form-control" type="form-control" name="Email_Id" required>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn">Search</button>
                </div>          
            </form>
            <table class="center"> 
                <tbody>
                    <tr>
                        <th>First_Name</th>
                        <th>Last_Name</th>
                        <th>Email_Id</th>
                        <th>Blood_Group</th>
                        <th>Hospital_Name</th>
                        <th>HLA_Type</th>
                    </tr> 
                    <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") 
                        {
                            $Email_Id = $_POST["Email_Id"];
                            $sql = "SELECT * FROM patient WHERE Email_Id = '$Email_Id'";
                            $result1 = mysqli_query($conn, $sql);
                            while($result=mysqli_fetch_array($result1))
                            {
                                ?>
                                    <tr>
                                        <td><?php echo $result['First_Name']; ?></td>
                                        <td><?php echo $result['Last_Name']; ?></td>  
                                        <td><?php echo $result['Email_Id']; ?></td>    
                                        <td><?php echo $result['Blood_Group']; ?></td>  
                                        <td><?php echo $result['Hospital_Name']; ?></td> 
                                        <td><?php echo $result['HLA_Type']; ?></td>
                                    </tr>
                                <?php 
                            }
                            mysqli_free_result($result1);
                        }
                    ?>
                </tbody>   
            </table>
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
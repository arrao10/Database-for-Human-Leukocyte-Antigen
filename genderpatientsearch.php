<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/genderpatientsearch.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <?php
        include 'config.php';
    ?>
    <div class="container">
    <h3>Search Patient Details Based On Gender</h3>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" >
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
            <div class="text-center">
                <button type="submit" name="submit" class="btn">Search</button>
            </div>          
        </form>
        <br>
        <br>
        <br>
        <table> 
            <tbody>
                <tr>
                    <th>First_Name</th>
                    <th>Last_Name</th>
                    <th>Gender</th>
                    <th>Birth_Date</th>
                    <th>Contact_Number</th>
                    <th>Email_Id</th>
                    <th>Address</th>
                    <th>Blood_Group</th>
                    <th>Hospital_Name</th>
                </tr> 
                <?php
                    if ($_SERVER["REQUEST_METHOD"] == "POST") 
                    {
                        $Gender = $_POST["Gender"];
                        $sql = "SELECT * FROM patient WHERE Gender = '$Gender'";
                        $result1 = mysqli_query($conn, $sql);
                        while($result=mysqli_fetch_array($result1))
                        {
                            ?>
                                <tr>
                                    <td><?php echo $result['First_Name']; ?></td>
                                    <td><?php echo $result['Last_Name']; ?></td>
                                    <td><?php echo $result['Gender']; ?></td>
                                    <td><?php echo $result['Birth_Date']; ?></td>      
                                    <td><?php echo $result['Contact_Number']; ?></td>  
                                    <td><?php echo $result['Email_Id']; ?></td>  
                                    <td><?php echo $result['Address']; ?></td>  
                                    <td><?php echo $result['Blood_Group']; ?></td>  
                                    <td><?php echo $result['Hospital_Name']; ?></td> 
                                </tr>
                            <?php 
                        }
                        mysqli_free_result($result1);
                    }
                ?>
            </tbody>   
        </table>
        <?php
                
        ?>
</body>
</html>
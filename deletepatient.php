<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/deletepatient.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <?php
        include 'config.php';
    ?>
    <div class="container">
        <h3>Delete Patient Details</h3>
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
                        <th>Operation</th>
                    </tr> 
                    <?php
                        $query="SELECT * FROM patient";
                        $records=mysqli_query($conn,$query);
                        while($data=mysqli_fetch_array($records))
                        {
                            ?>
                                <tr>
                                    <td><?php echo $data['First_Name']; ?></td>
                                    <td><?php echo $data['Last_Name']; ?></td>
                                    <td><?php echo $data['Gender']; ?></td>
                                    <td><?php echo $data['Birth_Date']; ?></td>      
                                    <td><?php echo $data['Contact_Number']; ?></td>  
                                    <td><?php echo $data['Email_Id']; ?></td>  
                                    <td><?php echo $data['Address']; ?></td>  
                                    <td><?php echo $data['Blood_Group']; ?></td>  
                                    <td><?php echo $data['Hospital_Name']; ?></td>    
                                    <td><a href="delete.php?Email_Id=<?php echo $data['Email_Id']; ?>"> <button type=button class="btn" onClick="return confirm('Are you sure you want to Delete?')" >Delete</button></a></td>
                                </tr>	
                            <?php
                        }
                    ?>
                </tbody>     
            </table>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
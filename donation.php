<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/donation.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <?php
        include 'config.php';
    ?>
    <div class="container">
        <h3>Backup Details Of Donator</h3>
            <table class="center"> 
                <tbody>
                    <tr>
                        <th>Id</th>
                        <th>Email_Id</th>
                        <th>Amount (in &#8377)</th>
                        <th>Current_Date</th>
                    </tr> 
                    <?php
                        $query="SELECT * FROM logs_donate";
                        $records=mysqli_query($conn,$query);
                        while($data=mysqli_fetch_array($records))
                        {
                            ?>
                                <tr>
                                    <td><?php echo $data['Id']; ?></td> 
                                    <td><?php echo $data['Email_Id']; ?></td>  
                                    <td><?php echo $data['Amount']; ?></td>  
                                    <td><?php echo $data['cdate']; ?></td>    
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>HLA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/update.css">
</head>
<body>
    <?php
        include 'header.php';
    ?>
    <div class="container">
        <h3>HLA Type Of The Patient Is</h3>
            <form method="post" class="tabletext">
                <?php
                    include 'config.php';
                    $Email_Id = $_GET['Email_Id'];
                    $showdata= mysqli_query($conn, "SELECT * FROM patient WHERE Email_Id='$Email_Id'");
                    $arrdata=mysqli_fetch_array($showdata);
                ?>
                <?php
                    if(isset($_POST['submit']))
                    {
                        $Email_Id_Update = $_GET['Email_Id'];
                        $HLA_Type = $_POST['HLA_Type'];
                        $query="UPDATE patient SET `HLA_Type`='$HLA_Type' WHERE Email_Id='$Email_Id_Update' ";
                        $result =mysqli_query($conn,$query);
                        if($result)
                        {
                            echo '<div class="alert"><strong> Success!</strong> Your have Updated Successfully.</div>';
                            header("location:updatehla.php");
                        }
                        else
                        {
                            echo '<div class="alert"><strong>Error!</strong> Your Updation Process is not Successful. Please try again once.</div>';
                        }
                    }
                ?>
                <div class="rs-select2 js-select-simple select--no-search form-group">
                    <label>HLA_Type</label>
                        <select class="form-control" value="<?php echo $arrdata['HLA_Type']; ?>" name="HLA_Type">
                            <option hidden selected>-Select-</option>
                            <option value="HLA-A">HLA-A</option>
                            <option value="HLA-B">HLA-B</option>
                            <option value="HLA-DR">HLA-DR</option>
                        </select>
                        <div class="select-dropdown"></div>
                </div>
                <div class="text-center">
                    <button type="submit" name="submit" class="btn">Update</button>
                </div>          
            </form>
    </div>
    <?php
        include 'footer.php';
    ?>
</body>
</html>
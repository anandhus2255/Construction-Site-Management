<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="loginform">
        <h2>Login</h2>
        <form method="post">
            <label for="name"> Username:</label>
            <input type="text" class="inputbox" name="email" required>
             <label for="name"> Password:</label>
            <input type="text" class="inputbox" name="password" required>
            <!-- <input type="text" class="inputbox" name="email" required> -->
            <button type="submit" class="submitbtn">Login</button>
             <p>New User? <a href="Register.php"> Signup </a> </p>

        </form>
    </div>
</body>
</html>
<?php
include ('db.php');
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $email=$_POST["email"];
    $password=$_POST["password"];
    $sql="SELECT * FROM login WHERE email='$email' AND password='$password'";
    // echo "$sql";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0)
    {
        $data=mysqli_fetch_assoc($result);
        if($data['usertype']=='engineer')
        {
            $sqlusers="select * FROM engineer WHERE email='$email' and password='$password'";
            $resultuser=mysqli_query($sqlusers);
            $datauser=mysqli_fetch_assoc($resultuser);
            if($datauser['status']==='active') {
            header('Location: Site_engineer.php');
            }
            else {
                echo"<script>alert('engineer restricted')</script>";
            }
        }
        elseif($data['usertype']=='supplier')
        {
            $sqlsupplier="select * FROM supplier WHERE email='$email' and password='$password'";
            $resultsupplier=mysqli_query($conn,$sqlsupplier);
            $datasupplier=mysqli_fetch_assoc($resultsupplier);
            if($datasupplier['status']==='active') {
            header('Location:Material_supplier.php');
            }
            else {
                echo"<script>alert('Supplier restricted')</script>";
            }
        }
        else
        {
            header('Location: admin.php');
        }
    }
    else
    {
        echo "<script>alert('login failed')</script>";
    }
}
?>
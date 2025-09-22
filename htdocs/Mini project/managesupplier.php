<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extended Login Form</title>
    <link rel="stylesheet" href="managesupplier.css">
    </head>
<body>
    <nav class="nav1">
            <h2 class="heading">Admin dashboard</h2>
        <h2 class="heading">Construction Site Material Tracker</h2>
        <ul class="ul">
            <li><b>
                <a class="atag" href="manageengineer.php">Manage engineer</a></b>
            </li>
            <li><b>
                <a class="atag" href="admin.php">Home</a></b>
            </li>
            <li><b>
                <a class="atag" href="index.php">Logout</a></b>
            </li>
        </ul>
    </nav>
    <div class="login-container">
        <h2>Create Account for company</h2>
        <form method="post" class="supplier">
            <label for="name"> Name:</label>
            <input  class="box" type="text" name="name" placeholder="name" required>
            <label for="password"> Password:</label>
            <input class="box" type="password" name="password" placeholder="Password" required> 
            <label for="phonenumber"> Phonenumber:</label>
            <input class="box" type="text" name="phonenumber" placeholder="Phone Number" required>
            <label for="email"> Email:</label>
            <input class="box" type="text" name="email" placeholder="Email Address" required>
            <label for="address"> Address:</label>
            <input class="box" type="text" name="address" placeholder="Address" required>
            <button type="submit">Register</button>
        </form>
        <?php
        include('db.php');
        $getsupplier="select * from supplier";
        $resultsupplier=mysqli_query($conn,$getsupplier);
        if(mysqli_num_rows($resultsupplier)>0)
        {
           
            echo"<table>";
            echo"<tr>
            <th>id</th>
            <th>name</th>
            <th>password</th>
            <th>phonenumber</th>
            <th>email</th>
            <th>address</th>
            <th>status</th>
            <th>action</th> 
            </tr>";
            while( $data=mysqli_fetch_assoc($resultsupplier)){
                $id=$data['id'];
            echo"<tr>
            <td>{$data['id']}</td>
            <td>{$data['Name']}</td>
            <td>{$data['password']}</td>
            <td>{$data['phonenumber']}</td>  
            <td>{$data['email']}</td>  
            <td>{$data['address']}</td>
            <td>{$data['status']}</td>
            <td><form method='get'>
            <button type='submit' value='$id' name='block'>BLOCK</button>
            <button type='submit' value='$id' name='unblock'>UNBLOCK</button>
            </tr>";
            }
        }
        else{
            echo"<p>no data</p>";
        }
        ?>
    </div>
</body>
</html>
<?php
include ('db.php');
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $username=$_POST["name"];
    $email=$_POST["email"];
    $phonenumber=$_POST["phonenumber"];
    $password=$_POST["password"];
    $address=$_POST["address"];
    $sql="INSERT INTO `supplier`(`name`, `password`, `phonenumber`, `email`, `address`) VALUES ('$username','$password','$phonenumber','$email','$address')";
    $result=mysqli_query($conn,$sql);
    $sqllogin="INSERT INTO login( email,password, usertype) VALUES ('$email','$password','supplier')";
    $resultlogin=mysqli_query($conn,$sqllogin);
    if($result && $resultlogin)
    {
        echo "<script>alert('registration successfull')</script>";
    }
    else{
           echo "<script>alert('registration failed')</script>";
    }
} 
if(isset($_GET['block'])) {
    $id=$_GET['block'];
    $sql="UPDATE `supplier` SET `status`='blocked' WHERE id='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo"<script> alert('user blocked successfully'); window.location='managesupplier.php'</script>";
    }
}
if(isset($_GET['unblock'])) {
    $id=$_GET['unblock'];
    $sql="UPDATE `supplier` SET `status`='active' WHERE id='$id'";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo"<script> alert('user blocked successfully'); window.location='managesupplier.php'</script>";
    }
}
?>

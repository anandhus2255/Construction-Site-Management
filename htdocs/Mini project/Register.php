<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extended Login Form</title>
    <link rel="stylesheet" href="Register.css">
    <!-- <style>
        body {
            background-color: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }

        .login-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .login-container input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .login-container button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: #0077b6;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-container button:hover {
            background-color: #005f8f;
        }
    </style> -->
</head>
<body>
    <div class="login-container">
        <h2>Create Account for company</h2>
        <form action="" method="post">
            <input type="text" name="username" placeholder="New Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="tel" name="phonenumber" placeholder="Phone Number" required>
            <!-- <input type="text" name="company" placeholder="Company Name" required> -->
            <input type="email" name="email" placeholder="Email Address" required>
            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
<?php
include ('db.php');
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $username=$_POST["username"];
    $email=$_POST["email"];
    $phonenumber=$_POST["phonenumber"];
    $password=$_POST["password"];
    $sql="INSERT INTO `engineer`(`username`, `password`, `phonenumber`, `email`) VALUES ('$username','$password','$phonenumber','$email')";
    $result=mysqli_query($conn,$sql);
    $sqllogin="INSERT INTO login( email,password, usertype) VALUES ('$email','$password','engineeer')";
    $resultlogin=mysqli_query($conn,$sqllogin);
    if($result && $resultlogin)
    {
        echo "<script>alert('registration successfull')</script>";
    }
    else{
           echo "<script>alert('registration failed')</script>";
    }
} 
?>

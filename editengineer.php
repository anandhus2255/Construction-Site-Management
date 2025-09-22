<?php
include('db.php');
if(isset($_POST['edit'])){
    $id=$_POST['edit'];
    $sql="SELECT * FROM engineer WHERE id='$id'";
    $result=mysqli_query($conn,$sql);
    $data=mysqli_fetch_assoc($result);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Extended Login Form</title>
    <link rel="stylesheet" href="editengineer.css">
    </head>
<body>
    <nav class="nav1">
            <h2 class="heading">Admin dashboard</h2>
        <h2 class="heading">Edit Engineer</h2>
        <ul class="ul">
            <li><b>
                <a class="atag" href="manageengineer.php">Manage engineer</a></b>
            </li>
            <li><b>
                <a class="atag" href="admin.php">Home</a></b>
            </li>
            <li><b>
                <a class="atag" href="logout.php">Logout</a></b>
            </li>
        </ul>
    </nav>
    <div class="login-container">
        <h2>Edit Engineer</h2>
        <form method="post" class="supplier">
            <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">
            <input type="hidden" name="old" value="<?= htmlspecialchars($data['email']) ?>">
            <label for="name"> Name:</label>
            <input  class="box" value="<?= htmlspecialchars($data['username']) ?>" type="text"  name="name" placeholder="username" required>
            <label for="password"> Password:</label>
            <input class="box" value="<?= htmlspecialchars($data['password']) ?>" type="password" name="password" placeholder="Password" required> 
            <label for="phonenumber"> Phonenumber:</label>
            <input class="box" value="<?= htmlspecialchars($data['phonenumber']) ?>" type="text" name="phonenumber" placeholder="Phone Number" required>
            <label for="email"> Email:</label>
            <input class="box" value="<?= htmlspecialchars($data['email']) ?>" type="text" name="email" placeholder="Email Address" required>
            <button type="submit" name="submit">Update</button>
        </form>
</body>
</html>

<?php
include ('db.php');
if(isset($_POST['submit'])) {
    $id = $_POST['id'];
    $username = $_POST["name"];
    $email = $_POST["email"];
    $phonenumber = $_POST["phonenumber"];
    $password = $_POST["password"];
    $oldemail = $_POST["old"];

    $sqlupdates = "UPDATE `engineer` SET `username`='$username', `password`='$password', `phonenumber`='$phonenumber', `email`='$email' WHERE id='$id'";
    $resultupdate = mysqli_query($conn, $sqlupdates);

    $sqllogin = "UPDATE `login` SET `email`='$email', `password`='$password' WHERE email='$oldemail'";
    $resultlogin = mysqli_query($conn, $sqllogin);

    if($resultupdate && $resultlogin) {
        echo "<script>alert('Engineer updated successfully'); window.location.href='manageengineer.php';</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>

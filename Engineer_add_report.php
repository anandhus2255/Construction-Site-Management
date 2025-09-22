<?php
session_start();
include('db.php');
$engineerid = $_SESSION['engineerid'];

$sqlsite = "SELECT * FROM site WHERE engineerid = '$engineerid'";
$resultsite = mysqli_query($conn, $sqlsite);
$datasite = mysqli_fetch_assoc($resultsite);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="Engineer_add_report.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Report</title>
</head>
<body>
    <nav class="sidebar">
        <h2 class="heading">Site Engineer</h2>
        <ul>
            <li><a href="Site_engineer.php">Dashboard</a></li>
            <li><a href="engineer_manage_site.php">Manage Site</a></li>
            <li><a href="Engineer_add_report.php">Add Report</a></li>
            <li><a href="engineer_manage_report.php">View Report</a></li>
            <li><a href="Engineer_add_request.php">Manage Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="content">
        <h1 class="page-title">Add New Report</h1>
        <form method="post" class="add_report">
            <label for="title">Report Title:</label>
            <input class="box" type="text" name="title" placeholder="Enter report title" required>

            <label for="description">Description:</label>
            <input class="box" type="text" name="description" placeholder="Enter description" required> 

            <label for="date">Date:</label>
            <input class="box" type="date" name="date" required>

            <button class="report" type="submit" name="submit">Add</button>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $reporttitle = $_POST["title"];
    $description = $_POST["description"];
    $date = $_POST["date"];
    $siteid = $datasite["id"];

    $sql = "INSERT INTO `report`(`report title`, `description`, `date`, `engineerid`, `Site id`) 
            VALUES ('$reporttitle', '$description', '$date', '$engineerid', '$siteid')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Registration successful')</script>";
    } else {
        echo "<script>alert('Registration failed')</script>";
    }
}
?>

<?php
session_start();
include('db.php');
$engineerid = $_SESSION['engineerid'];
$sqlsite = "SELECT * FROM site WHERE engineerid = '$engineerid'";
$resultsite = mysqli_query($conn, $sqlsite);
$datasite = mysqli_fetch_assoc($resultsite);
$siteid = $datasite['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="engineer_manage_site.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    
    <title>Site Engineer</title>
</head>
<body>
    <nav class="sidebar">
        <h2 class="heading">Site Engineer</h2>
        <ul>
            <li><a href="Site_engineer.php">Dashboard</a></li>
            <li><a href="engineer_manage_site.php">Manage Site</a></li>
            <li><a href="Engineer_add_report.php">Add Report</a></li>
            <li><a href="engineer_manage_report.php">Manage Report</a></li>
            <li><a href="Engineer_add_request.php">Manage Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="content">
        <h1 class="page-title">Report Details</h1>
        <?php
        $sql = "SELECT * FROM materials WHERE siteid='$siteid'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr>
                <th>id</th>
                <th>item</th>
                <th>quantity</th>
                <th>total_amount</th>
                <th>status</th>
                <th>expected</th>
                <th>requested_date</th>
            </tr>";
            while ($data = mysqli_fetch_assoc($result)) {
                $id = $data['id'];
                echo "<tr>
                    <td>{$data['id']}</td>
                    <td>{$data['item']}</td>
                    <td>{$data['quantity']}</td>
                    <td>{$data['total_amount']}</td>
                    <td>{$data['status']}</td>
                    <td>{$data['expected']}</td>
                    <td>{$data['requested_date']}</td>

                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p class='nodata'>No reports available.</p>";
        }
        ?>
    </div>
</body>
</html>

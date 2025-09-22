<?php
session_start();
include('db.php');

if (!isset($_SESSION['engineerid'])) {
    header('Location: login.php');
    exit;
}

$engineerid = $_SESSION['engineerid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="engineer_manage_site.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Engineer - Manage Site</title>
</head>
<body>

<nav class="sidebar">
    <h2 class="heading">Site Engineer</h2>
    <ul>
        <li><a href="Site_engineer.php">Dashboard</a></li>
        <!-- <li><a class="active" href="engineer_manage_site.php">Manage Site</a></li> -->
        <li><a href="Engineer_add_report.php">Add Report</a></li>
        <li><a href="engineer_manage_report.php">Manage Report</a></li>
        <li><a href="Engineer_add_request.php">Manage Stock</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="content">
    <h1 class="page-title">My Assigned Site(s)</h1>

    <?php
    $sql = "SELECT * FROM site WHERE engineerid = '$engineerid'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>Site ID</th>
                <th>Site Name</th>
                <th>Location</th>
                <th>Status</th>
              </tr>";

        while ($data = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$data['id']}</td>
                    <td>" . htmlspecialchars($data['sitename']) . "</td>
                    <td>" . htmlspecialchars($data['location']) . "</td>
                    <td>" . htmlspecialchars($data['status']) . "</td>
                  </tr>";
        }

        echo "</table>";
    } else {
        echo "<p class='nodata'>No site assigned to you.</p>";
    }
    ?>
</div>

</body>
</html>

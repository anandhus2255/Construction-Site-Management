<?php
include('db.php');

// Fetch counts
$engineer_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM login WHERE usertype='engineer'"))['total'];
$supplier_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM login WHERE usertype='supplier'"))['total'];
$site_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM site"))['total'];
$material_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM materials"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <nav class="nav1">
        <h2 class="heading">Admin Dashboard</h2>
        <nav class="nav">
            <h2 class="heading">Construction Site Material Tracker</h2>
            <ul class="ul">
                <li><a class="atag" href="manageengineer.php"><b>Manage Engineer</b></a></li>
                <li><a class="atag" href="managesupplier.php"><b>Manage Supplier</b></a></li>
                <li><a class="atag" href="managesite.php"><b>Manage Site</b></a></li>
                <li><a class="atag" href="managematerials.php"><b>Manage Materials </b></a></li>
                <li><a class="atag" href="logout.php"><b>Log Out</b></a></li>
            </ul>
        </nav>
    </nav>

    <div class="dashboard-container">
        <div class="card">
            <h3>Total Engineers</h3>
            <p><?php echo $engineer_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Suppliers</h3>
            <p><?php echo $supplier_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Sites</h3>
            <p><?php echo $site_count; ?></p>
        </div>
        <div class="card">
            <h3>Total Materials Requests
            </h3>
            <p><?php echo $material_count; ?></p>
        </div>
    </div>
</body>
</html>

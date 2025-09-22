<?php
session_start();
include('db.php');

if (!isset($_SESSION['supplier_id'])) {
    echo "<script>alert('Please login first'); window.location='index.php';</script>";
    exit;
}

$supplierId = $_SESSION['supplier_id'];
$query = "SELECT id FROM materials WHERE supplier_id = '$supplierId'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Supplier Dashboard</title>
    <link rel="stylesheet" href="managematerials.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px;
            justify-content: center;
            color:black;
        }
        .card {
            background-color: #f1f1f1;
            padding: 20px;
            border-radius: 10px;
            width: 200px;
            text-align: center;
            box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            background-color: #e0e0e0;
            cursor: pointer;
        }
        .nav1 {
            background-color: #333;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
        }
        .nav1 .ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }
        .nav1 .ul li {
            display: inline;
        }
        .nav1 .ul li a {
            color: white;
            text-decoration: none;
        }
        .heading {
            font-size: 22px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="nav1">
    <div class="heading">Supplier Dashboard</div>
    <ul class="ul">
        <li><a href="suppliermanagereqdetail.php">Manage Requests</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="card-container">
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<a href='suppliermanagereqdetail.php?id={$row['id']}' style='text-decoration: none; color: inherit;'>
                    <div class='card'>
                        <h3>Request #{$row['id']}</h3>
                        <p>Click to view/update</p>
                    </div>
                  </a>";
        }
    } else {
        echo "<p>No requests assigned to you yet.</p>";
    }
    ?>
</div>

</body>
</html>

<?php
session_start();
include('db.php');

$engineerid = $_SESSION['engineerid'];

// Fetch reports for the logged-in engineer
$sql = "SELECT * FROM report WHERE engineerid = '$engineerid' ORDER BY Date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports</title>
    <link rel="stylesheet" href="Engineer_add_report.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(0,0,0,0.4);
        }
        th, td {
            padding: 10px;
            border: 1px solid white;
            text-align: left;
            color: white;
        }
        th {
            background: rgba(255,255,255,0.2);
        }
        .action-btn {
            background: #007bff;
            color: white;
            padding: 4px 8px;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }
        .delete-btn {
            background: #dc3545;
        }
        .action-btn:hover {
            opacity: 0.8;
        }
    </style>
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
        <h1 class="page-title">My Reports</h1>
        <div class="add_report" style="width:90%; max-width:900px;">
            <table>
                <tr>
                    <th>Report Title</th>
                    <th>Description</th>
                    <th>Site ID</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['Report title']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Description']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Site id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['Date']) . "</td>";
                        echo "<td>
                                <a class='action-btn' href='edit_report.php?id=" . $row['id'] . "'>Edit</a>
                                <a class='action-btn delete-btn' href='delete_report.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this report?');\">Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No reports found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</body>
</html>

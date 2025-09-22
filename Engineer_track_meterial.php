<?php
session_start();
include('db.php');

if (!isset($_SESSION['engineerid'])) {
    echo "<script>alert('Please login'); window.location='index.php'</script>";
    exit;
}

$engineerid = $_SESSION['engineerid'];

// Get site id for logged-in engineer
$sqlsite = "SELECT id FROM site WHERE engineerid = '$engineerid'";
$resultsite = mysqli_query($conn, $sqlsite);
$datasite = mysqli_fetch_assoc($resultsite);
$siteid = $datasite['id'] ?? null;

if (!$siteid) {
    echo "<script>alert('No site assigned to this engineer'); window.location='Site_engineer.php'</script>";
    exit;
}

// Fetch all assigned materials for this site with supplier details
$sql = "
SELECT m.*, 
       s.Name AS supplier_name, 
       s.email AS supplier_email, 
       s.phonenumber AS supplier_phone
FROM materials m
LEFT JOIN supplier s ON m.supplier_id = s.id
WHERE m.siteid = '$siteid' AND m.status = 'completed'
ORDER BY m.id DESC;

";
$result = mysqli_query($conn, $sql);
$materials = [];
while ($row = mysqli_fetch_assoc($result)) {
    $materials[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Track Materials</title>
    <style>
        /* Basic Reset */
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('./image.png') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            height: 100vh;
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.85);
            padding: 30px 20px;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 2px 0 8px rgba(0,0,0,0.5);
        }

        .sidebar .heading {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: 1.2px;
        }

        .sidebar ul {
            list-style: none;
            width: 100%;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: 20px;
        }

        .sidebar ul li a {
            color: #ffffffcc;
            text-decoration: none;
            padding: 12px 18px;
            display: block;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a:focus {
            background-color: #007bff;
            color: #fff;
            outline: none;
        }

        /* Main content wrapper */
        .main-content {
            margin-left: 225px; /* sidebar width + gap */
            padding: 40px 30px;
            flex: 1;
            overflow-y: auto;
        }

        h2 {
            margin-top: 0;
            font-weight: 700;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 0.05em;
            color: #e1e1e1;
            text-shadow: 1px 1px 3px #000;
        }

.table-wrapper {
    width: 90%;
    overflow-x: auto; /* horizontal scroll if needed */
    -webkit-overflow-scrolling: touch; /* smooth scrolling on iOS */
    margin: 0 auto 20px auto; /* center and spacing */
}

table {
    width: 90% !important; /* full width of wrapper */
    min-width: 600px; /* optional, prevent too small */
    border-collapse: collapse;
    color: #fff;
    font-size: 1rem;
    background: rgba(0,0,0,0.65);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 25px rgba(0,0,0,0.5);
}


        thead tr {
            background-color: #007bff;
        }

        thead th {
            padding: 12px 15px;
            font-weight: 700;
            text-align: left;
            border-bottom: 3px solid #0056b3;
        }

        tbody tr {
            background-color: rgba(255, 255, 255, 0.1);
            transition: background-color 0.3s ease;
        }

        tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.4);
        }

        tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            vertical-align: middle;
        }

        /* Responsive: smaller font on small screens */
        @media (max-width: 900px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }
            tbody tr {
                margin-bottom: 25px;
                background: rgba(0,0,0,0.7);
                border-radius: 10px;
                padding: 15px;
            }
            tbody td {
                border: none;
                position: relative;
                padding-left: 50%;
                text-align: right;
            }
            tbody td::before {
                position: absolute;
                left: 15px;
                top: 12px;
                white-space: nowrap;
                font-weight: 700;
                content: attr(data-label);
                color: #aaa;
                text-align: left;
                width: 45%;
            }
        }
    </style>
</head>
<body>
    <nav class="sidebar">
        <h2 class="heading">Site Engineer</h2>
        <ul>
            <li><a href="Site_engineer.php">Dashboard</a></li>
            <li><a href="Engineer_add_report.php">Add Report</a></li>
            <li><a href="engineer_manage_site.php">Manage Report</a></li>
            <li><a href="Engineer_add_request.php">Manage Stock</a></li>
            <li><a href="Engineer_track_material.php">Track Materials</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="main-content">
        <h2>Track Assigned Materials</h2>

        <?php if (count($materials) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Urgency</th>
                    <th>Status</th>
                    <th>Total Amount</th>
                    <th>Expected Delivery</th>
                    <th>Requested Date</th>
                    <th>Payment Status</th>
                    <th>Supplier Name</th>
                    <th>Supplier Email</th>
                    <th>Supplier Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materials as $m): ?>
                <tr>
                    <td data-label="ID"><?= htmlspecialchars($m['id']) ?></td>
                    <td data-label="Item"><?= htmlspecialchars($m['item']) ?></td>
                    <td data-label="Quantity"><?= htmlspecialchars($m['quantity']) ?></td>
                    <td data-label="Urgency"><?= htmlspecialchars($m['urgency']) ?></td>
                    <td data-label="Status"><?= htmlspecialchars($m['status']) ?></td>
                    <td data-label="Total Amount"><?= htmlspecialchars($m['total_amount'] ?: 'N/A') ?></td>
                    <td data-label="Expected Delivery"><?= htmlspecialchars($m['expected'] ?: 'N/A') ?></td>
                    <td data-label="Requested Date"><?= htmlspecialchars($m['requested_date']) ?></td>
                    <td data-label="Payment Status"><?= htmlspecialchars($m['payment_status'] ?: 'Pending') ?></td>
                    <td data-label="Supplier Name"><?= htmlspecialchars($m['supplier_name']) ?></td>
                    <td data-label="Supplier Email"><?= htmlspecialchars($m['supplier_email']) ?></td>
                    <td data-label="Supplier Phone"><?= htmlspecialchars($m['supplier_phone']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p>No assigned materials found for your site.</p>
        <?php endif; ?>
    </div>
</body>
</html>

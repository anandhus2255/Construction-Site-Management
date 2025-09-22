<?php
session_start();
include('db.php');

if (!isset($_SESSION['supplier_id'])) {
    echo "<script>alert('Please login first'); window.location='index.php';</script>";
    exit;
}

$supplierId = $_SESSION['supplier_id'];

// Handle updates for total_amount and expected
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['material_id'])) {
    $materialId = $_POST['material_id'];
    $totalAmount = $_POST['total_amount'] ?? null;
    $expected = $_POST['expected'] ?? null;

    if ($totalAmount !== null && $expected !== null) {
        $updateQuery = "UPDATE materials SET total_amount='$totalAmount', expected='$expected' WHERE id='$materialId' AND supplier_id='$supplierId'";
        mysqli_query($conn, $updateQuery);
    }
}

// Fetch assigned requests
$query = "SELECT * FROM materials WHERE supplier_id = '$supplierId'";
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

        .nav1 {
            background-color: #333;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            color: white;
        }

        .nav1 .heading {
            font-size: 22px;
        }

        .nav1 .ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav1 .ul li a {
            color: white;
            text-decoration: none;
        }

        .table-container {
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #444;
            color: white;
        }

        input[type="number"],
        input[type="date"] {
            padding: 6px;
            width: 120px;
        }

        button {
            padding: 5px 10px;
        }

        form {
            display: inline-block;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="nav1">
    <div class="heading">Supplier Dashboard</div>
    <ul class="ul">
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="table-container">
    <h2>Your Assigned Material Requests</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Site ID</th>
                <th>Item</th>
                <th>Quantity</th>
                <th>Total Amount</th>
                <th>Expected Delivery</th>
                <th>Requested Date</th>
                <th>Urgency</th>
                <th>Status</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['siteid']; ?></td>
                    <td><?= $row['item']; ?></td>
                    <td><?= $row['quantity']; ?></td>

                    <!-- Total Amount Column -->
                    <td>
                        <?php if (empty($row['total_amount']) || empty($row['expected'])): ?>
                            <form method="post">
                                <input type="hidden" name="material_id" value="<?= $row['id']; ?>">
                                <input type="number" name="total_amount" placeholder="Amount" required>
                        <?php else: ?>
                            <?= $row['total_amount']; ?>
                        <?php endif; ?>
                    </td>

                    <!-- Expected Delivery Date Column -->
                    <td>
                        <?php if (empty($row['total_amount']) || empty($row['expected'])): ?>
                                <input type="date" name="expected" required>
                                <button type="submit">Save</button>
                            </form>
                        <?php else: ?>
                            <?= $row['expected']; ?>
                        <?php endif; ?>
                    </td>

                    <td><?= $row['requested_date']; ?></td>
                    <td><?= $row['urgency']; ?></td>
                    <td><?= $row['status']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No requests assigned to you.</p>
    <?php endif; ?>
</div>

</body>
</html>

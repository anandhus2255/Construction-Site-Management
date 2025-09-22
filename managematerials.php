<?php
session_start();
include('db.php');

// Handle POST actions first (assign, accept, reject)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Assign supplier -> status = 'assigned'
    if (isset($_POST['assign'])) {
        $material_id = $_POST['material_id'];
        $supplier_id = $_POST['supplier_id'];

        $sql = "UPDATE materials SET supplier_id='$supplier_id', status='assigned' WHERE id='$material_id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('Supplier assigned successfully'); window.location='managematerials.php'</script>";
            exit;
        } else {
            echo "<script>alert('Failed to assign supplier'); window.location='managematerials.php'</script>";
            exit;
        }
    }

    // Reject: status = pending, reset amount & expected, supplier_id NULL
    if (isset($_POST['reject'])) {
        $material_id = $_POST['material_id'];
        $sql = "UPDATE materials SET status='pending', total_amount=0, expected=NULL, supplier_id=NULL WHERE id='$material_id'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            echo "<script>alert('Request rejected, supplier unassigned'); window.location='managematerials.php'</script>";
            exit;
        }
    }
}

// Handle GET accept action -> redirect to payment page with material id
if (isset($_GET['accept'])) {
    $material_id = $_GET['accept'];
    header("Location: payment.php?id=$material_id");
    exit;
}

// Fetch suppliers for dropdown
$suppliersQuery = "SELECT * FROM supplier";
$suppliersResult = mysqli_query($conn, $suppliersQuery);
$supplierMap = [];
while ($supplier = mysqli_fetch_assoc($suppliersResult)) {
    $supplierMap[$supplier['id']] = $supplier['Name'];
}

// Fetch all materials
$getmaterials = "SELECT * FROM materials";
$resultmaterials = mysqli_query($conn, $getmaterials);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Materials</title>
    <link rel="stylesheet" href="managematerials.css" />
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        form { margin: 0; }
        button { padding: 6px 12px; cursor: pointer; }
    </style>
</head>
<body>
    <nav class="nav1">
        <h2 class="heading">Admin Dashboard</h2>
        <h2 class="heading">Construction Site Material Tracker</h2>
        <ul class="ul">
            <li><a class="atag" href="manageengineer.php">Manage Engineer</a></li>
            <li><a class="atag" href="admin.php">Home</a></li>
            <li><a class="atag" href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="login-container">
        <?php
        if (mysqli_num_rows($resultmaterials) > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th>
                        <th>Site ID</th>
                        <th>Item</th>
                        <th>Quantity</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Expected</th>
                        <th>Requested Date</th>
                        <th>Urgency</th>
                        <th>Supplier</th>
                        <th>Payment Status</th>
                        <th>Actions</th>
                    </tr>";

            while ($data = mysqli_fetch_assoc($resultmaterials)) {
                $materialId = $data['id'];
                $assignedSupplierId = $data['supplier_id'];
                $supplierName = $assignedSupplierId && isset($supplierMap[$assignedSupplierId]) ? $supplierMap[$assignedSupplierId] : null;
                $paymentStatus = $data['payment_status'] ?? 'pending';

                echo "<tr>
                        <td>{$data['id']}</td>
                        <td>{$data['siteid']}</td>
                        <td>{$data['item']}</td>
                        <td>{$data['quantity']}</td>
                        <td>{$data['total_amount']}</td>
                        <td>{$data['status']}</td>
                        <td>{$data['expected']}</td>
                        <td>{$data['requested_date']}</td>
                        <td>{$data['urgency']}</td>
                        <td>";

                // Supplier column: assign or show name
                if ($supplierName) {
                    echo $supplierName;
                } else {
                    echo "<form method='post' style='display:flex; gap: 8px; justify-content: center;'>
                            <input type='hidden' name='material_id' value='{$materialId}'>
                            <select name='supplier_id' required>";
                    foreach ($supplierMap as $id => $name) {
                        echo "<option value='$id'>$name</option>";
                    }
                    echo    "</select>
                            <button type='submit' name='assign'>Assign</button>
                        </form>";
                }

                echo "</td>
                      <td>{$paymentStatus}</td>
                      <td>";

                // Action buttons only if supplier assigned (status = assigned)
                if ($data['status'] === 'assigned') {
                    echo "<form method='post' style='display:inline-block; margin-right:5px;'>
                            <input type='hidden' name='material_id' value='{$materialId}'>
                            <button type='submit' name='reject' style='background-color:#e74c3c; color:white;'>Reject</button>
                          </form>";

                    echo "<a href='managematerials.php?accept=$materialId' style='padding:6px 12px; background-color:#27ae60; color:white; text-decoration:none;'>Accept</a>";
                } else {
                    echo "-";
                }

                echo "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No materials found.</p>";
        }
        ?>
    </div>
</body>
</html>

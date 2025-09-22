<?php
session_start();
include('db.php');

// Get site data for logged-in engineer
$engineerid = $_SESSION['engineerid'];
$sqlsite = "SELECT * FROM site WHERE engineerid = '$engineerid'";
$resultsite = mysqli_query($conn, $sqlsite);
$datasite = mysqli_fetch_assoc($resultsite);
$siteid = $datasite['id'] ?? null;

// Insert new request
if (isset($_POST['submit']) && $siteid) {
    $item = mysqli_real_escape_string($conn, $_POST["item"]);
    $quantity = mysqli_real_escape_string($conn, $_POST["quantity"]);
    $urgency = mysqli_real_escape_string($conn, $_POST["urgency"]);
    $requested_date = date('Y-m-d');


$sql = "INSERT INTO `materials` (`item`, `quantity`, `urgency`, `requested_date`, `siteid`) 
        VALUES ('$item', '$quantity', '$urgency', '$requested_date', '$siteid')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Request added successfully');</script>";
    } else {
        echo "<script>alert('Failed to add request');</script>";
    }
}

// Fetch existing requests for this site (always after insert)
$requests = [];
if ($siteid) {
    $sql_requests = "SELECT * FROM materials WHERE siteid = '$siteid' ORDER BY id DESC";
    $result_requests = mysqli_query($conn, $sql_requests);
    while ($row = mysqli_fetch_assoc($result_requests)) {
        $requests[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="Engineer_add_request.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Engineer Request</title>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <h2 class="heading">Site Engineer</h2>
        <ul>
            <li><a href="Site_engineer.php">Dashboard</a></li>
            <li><a href="Engineer_add_report.php">Add Report</a></li>
            <li><a href="engineer_manage_site.php">Manage Report</a></li>
            <li><a href="Engineer_add_request.php">Manage Stock</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <!-- Form Container -->
    <div class="form-container">
        <h3>Add New Request</h3>
        <form method="post" class="add_request">
            <label>Item:</label>
            <input class="box" type="text" name="item" placeholder="Item" required>
            
            <label>Quantity:</label>
            <input class="box" type="number" name="quantity" placeholder="Quantity" required> 
            
            <label>Urgency:</label>
            <select name="urgency" required>
                <option value="" selected disabled>Select Urgency</option>
                <option value="Moderate">Moderate</option>
                <option value="Urgent">Urgent</option>
                <option value="Very Urgent">Very Urgent</option>
            </select>
            
            <button class="report" type="submit" name="submit">Register</button>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="table-container">
        <h3>Existing Requests</h3>
        <?php if (!empty($requests)) { ?>
        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Urgency</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $req) { ?>
                <tr>
                    <td><?= $req['id'] ?></td>
                    <td><?= htmlspecialchars($req['item']) ?></td>
                    <td><?= htmlspecialchars($req['quantity']) ?></td>
                    <td><?= htmlspecialchars($req['urgency']) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <p>No requests found.</p>
        <?php } ?>
    </div>
</body>
</html>

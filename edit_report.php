<?php
session_start();
include('db.php');

if (!isset($_SESSION['engineerid'])) {
    header("Location: login.php");
    exit();
}

$engineerid = $_SESSION['engineerid'];

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid request!";
    exit();
}

$id = $_GET['id'];

// Fetch the report details
$sql = "SELECT * FROM report WHERE id = '$id' AND engineerid = '$engineerid'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Report not found or you are not authorized to edit this report!";
    exit();
}

$row = mysqli_fetch_assoc($result);

// Update report if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $update_sql = "UPDATE report 
                   SET `Report title` = '$title', 
                       `Description` = '$description'
                   WHERE id = '$id' AND engineerid = '$engineerid'";
    
    if (mysqli_query($conn, $update_sql)) {
        header("Location: engineer_manage_report.php");
        exit();
    } else {
        echo "Error updating report: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 500px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[readonly] {
            background: #e9ecef;
            cursor: not-allowed;
        }
        button {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.8;
        }
        a {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Report</h2>
    <form method="POST">
        <label>Report Title</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($row['Report title']); ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4" required><?php echo htmlspecialchars($row['Description']); ?></textarea>

        <label>Site ID</label>
        <input type="text" value="<?php echo htmlspecialchars($row['Site id']); ?>" readonly>

        <label>Date</label>
        <input type="text" value="<?php echo htmlspecialchars($row['Date']); ?>" readonly>

        <button type="submit">Update Report</button>
    </form>
    <a href="engineer_manage_report.php">Back to Manage Reports</a>
</div>

</body>
</html>

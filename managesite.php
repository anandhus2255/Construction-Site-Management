<?php
include('db.php');

$errors = [];
$success = '';

// Handle block/unblock actions
if (isset($_GET['block'])) {
    $id = intval($_GET['block']);
    $update = "UPDATE site SET status = 'blocked' WHERE id = $id";
    if (mysqli_query($conn, $update)) {
        header("Location: managesite.php");
        exit();
    } else {
        $errors[] = "Failed to block the site.";
    }
}

if (isset($_GET['unblock'])) {
    $id = intval($_GET['unblock']);
    $update = "UPDATE site SET status = 'active' WHERE id = $id";
    if (mysqli_query($conn, $update)) {
        header("Location: managesite.php");
        exit();
    } else {
        $errors[] = "Failed to unblock the site.";
    }
}

// Handle form submission
if (isset($_POST['submit'])) {
    $sitename = trim($_POST['sitename'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $engineerid = intval($_POST['engid'] ?? 0);

    // Validation
    if ($sitename === '') {
        $errors[] = "Site name is required.";
    } elseif (strlen($sitename) > 100) {
        $errors[] = "Site name is too long (max 100 characters).";
    }

    if ($location === '') {
        $errors[] = "Location is required.";
    } elseif (strlen($location) > 100) {
        $errors[] = "Location is too long (max 100 characters).";
    }

    if ($engineerid <= 0) {
        $errors[] = "Please select a valid engineer.";
    } else {
        // Optionally, check if engineer exists in DB
        $checkEngineer = mysqli_query($conn, "SELECT id FROM engineer WHERE id = $engineerid LIMIT 1");
        if (mysqli_num_rows($checkEngineer) === 0) {
            $errors[] = "Selected engineer does not exist.";
        }
    }

    // If no errors, insert the site
    if (empty($errors)) {
        $sitename_safe = mysqli_real_escape_string($conn, $sitename);
        $location_safe = mysqli_real_escape_string($conn, $location);

        $insertSql = "INSERT INTO site (sitename, location, engineerid, status) VALUES ('$sitename_safe', '$location_safe', $engineerid, 'active')";
        if (mysqli_query($conn, $insertSql)) {
            $success = "Site added successfully.";
            // Clear POST values after success to avoid resubmission
            $_POST = [];
        } else {
            $errors[] = "Failed to add site due to database error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Sites</title>
    <link rel="stylesheet" href="managesite.css" />
    <style>
        /* Simple table styling */
        table { border-collapse: collapse; width: 100%; margin-top: 20px;}
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left;}
        th { background-color: #f4f4f4; }
        .error { color: red; }
        .success { color: green; }
        form { margin-top: 20px; }
        .box, select { display: block; margin-bottom: 10px; padding: 6px; width: 300px; }
        button { padding: 6px 12px; }
        .action-btn { margin-right: 5px; }
    </style>
</head>
<body>
    <nav class="nav1">
        <h2 class="heading">Admin dashboard</h2>
        <h2 class="heading">Construction Site Material Tracker</h2>
        <ul class="ul">
            <li><b><a class="atag" href="managesite.php">Manage site</a></b></li>
            <li><b><a class="atag" href="admin.php">Home</a></b></li>
            <li><b><a class="atag" href="logout.php">Logout</a></b></li>
        </ul>
    </nav>

    <div class="login-container">
        <h2>Create Account for Site</h2>

        <!-- Show errors -->
        <?php if (!empty($errors)): ?>
            <div class="error">
                <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Show success -->
        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="post" class="supplier">
            <label for="sitename">Site Name:</label>
            <input class="box" type="text" id="sitename" name="sitename" placeholder="Site name" required value="<?= htmlspecialchars($_POST['sitename'] ?? '') ?>">

            <label for="location">Location:</label>
            <input class="box" type="text" id="location" name="location" placeholder="Location" required value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">

            <label for="engid">Assign Engineer:</label>
            <select name="engid" id="engid" required>
                <option value="" disabled <?= empty($_POST['engid']) ? 'selected' : '' ?>>Select Engineer</option>
                <?php
                $sqlengineer = "SELECT * FROM engineer WHERE status = 'active'";
                $resultengineer = mysqli_query($conn, $sqlengineer);
                while ($dataengineer = mysqli_fetch_assoc($resultengineer)) {
                    $selected = (isset($_POST['engid']) && $_POST['engid'] == $dataengineer['id']) ? 'selected' : '';
                    echo "<option value='" . $dataengineer['id'] . "' $selected>" . htmlspecialchars($dataengineer['username']) . "</option>";
                }
                ?>
            </select>

            <button name="submit" type="submit">Register</button>
        </form>

        <h2>Existing Sites</h2>
        <?php
        $getsite = "SELECT s.*, e.username FROM site s LEFT JOIN engineer e ON s.engineerid = e.id";
        $resultsite = mysqli_query($conn, $getsite);

        if (mysqli_num_rows($resultsite) > 0) {
            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Site Name</th>
                    <th>Location</th>
                    <th>Engineer Name</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>";
            while ($data = mysqli_fetch_assoc($resultsite)) {
                $id = $data['id'];
                echo "<tr>
                        <td>{$data['id']}</td>
                        <td>" . htmlspecialchars($data['sitename']) . "</td>
                        <td>" . htmlspecialchars($data['location']) . "</td>
                        <td>" . htmlspecialchars($data['username'] ?? 'N/A') . "</td>
                        <td>" . htmlspecialchars($data['status']) . "</td>
                        <td>
                            <form method='get' style='display:inline-block;'>
                                <button class='action-btn' type='submit' value='$id' name='block'>Block</button>
                            </form>
                            <form method='get' style='display:inline-block;'>
                                <button class='action-btn' type='submit' value='$id' name='unblock'>Unblock</button>
                            </form>
                            <form method='post' action='editesite.php' style='display:inline-block;'>
                                <button class='action-btn' type='submit' value='$id' name='edit'>Edit</button>
                            </form>
                        </td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No sites found.</p>";
        }
        ?>
    </div>
</body>
</html>

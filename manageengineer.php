<?php
include('db.php');

// Handle block/unblock actions
if (isset($_GET['block'])) {
    $id = intval($_GET['block']);
    $update = "UPDATE engineer SET status = 'blocked' WHERE id = $id";
    mysqli_query($conn, $update);
    header("Location: manageengineer.php"); // Redirect to avoid resubmission
    exit();
}

if (isset($_GET['unblock'])) {
    $id = intval($_GET['unblock']);
    $update = "UPDATE engineer SET status = 'active' WHERE id = $id";
    mysqli_query($conn, $update);
    header("Location: manageengineer.php");
    exit();
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and trim inputs
    $name = trim($_POST['name'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $phonenumber = trim($_POST['phonenumber'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validate Name
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (strlen($name) > 100) {
        $errors[] = "Name is too long (max 100 characters).";
    }

    // Validate Password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Validate Phone Number (simple digit check)
    if (empty($phonenumber)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^\+?[0-9]{7,15}$/', $phonenumber)) {
        $errors[] = "Phone number format is invalid.";
    }

    // Validate Email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (strlen($email) > 100) {
        $errors[] = "Email is too long (max 100 characters).";
    }

    // If no validation errors, proceed
    if (empty($errors)) {
        // Check if email already exists
        $email_safe = mysqli_real_escape_string($conn, $email);
        $checkEmailSql = "SELECT id FROM engineer WHERE email='$email_safe' LIMIT 1";
        $checkResult = mysqli_query($conn, $checkEmailSql);

        if ($checkResult && mysqli_num_rows($checkResult) > 0) {
            $errors[] = "Email is already registered.";
        } else {
            // Escape inputs before insert
            $name_safe = mysqli_real_escape_string($conn, $name);
            $phonenumber_safe = mysqli_real_escape_string($conn, $phonenumber);

            // Insert into engineer table
            $insertSql = "INSERT INTO engineer (username, password, phonenumber, email) 
                          VALUES ('$name_safe', '$password', '$phonenumber_safe', '$email_safe')";

            if (mysqli_query($conn, $insertSql)) {
                // Get inserted engineer id (optional)
                $engineerId = mysqli_insert_id($conn);

                // Insert into login table
                $loginSql = "INSERT INTO login (email, password, usertype) 
                             VALUES ('$email_safe', '$password', 'engineer')";
                mysqli_query($conn, $loginSql);

                $success = "Engineer account created successfully!";
            } else {
                $errors[] = "Database error: Could not register engineer.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Engineer</title>
    <link rel="stylesheet" href="manageengineer.css" />
    <style>
      .action-btn { margin: 0 2px; cursor: pointer; }
      .block { color: red; }
      .unblock { color: green; }
      .edit { color: blue; }
      table.data-table { border-collapse: collapse; width: 100%; }
      table.data-table th, table.data-table td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="site-nav">
        <div class="nav-inner">
            <div class="brand">🛠️ Admin Dashboard</div>
            <ul class="nav-list">
                <li><a class="nav-link active" href="manageengineer.php">Manage Engineer</a></li>
                <li><a class="nav-link" href="admin.php">🏠 Home</a></li>
                <li><a class="nav-link" href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="loginform">
        <h2>Create Account for Engineer</h2>

        <!-- Show error/success messages -->
        <?php if (!empty($errors)): ?>
            <div style="color: red; margin-bottom: 1em;">
                <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div style="color: green; margin-bottom: 1em;">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form method="post" class="supplier">
            <label for="name">Name:</label>
            <input class="inputbox" type="text" name="name" placeholder="Name" value="<?php echo htmlspecialchars($_POST['name'] ?? '') ?>" required />

            <label for="password">Password:</label>
            <input class="inputbox" type="password" name="password" placeholder="Password" required />

            <label for="phonenumber">Phone Number:</label>
            <input class="inputbox" type="text" name="phonenumber" placeholder="Phone Number" value="<?php echo htmlspecialchars($_POST['phonenumber'] ?? '') ?>" required />

            <label for="email">Email:</label>
            <input class="inputbox" type="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($_POST['email'] ?? '') ?>" required />

            <button type="submit" class="submitbtn">Register</button>
        </form>

        <?php
        $getsupplier = "SELECT * FROM engineer";
        $resultsupplier = mysqli_query($conn, $getsupplier);

        if(mysqli_num_rows($resultsupplier) > 0) {
            echo "<table class='data-table'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>";

            while($data = mysqli_fetch_assoc($resultsupplier)){
                $id = $data['id'];
                echo "<tr>
                    <td>{$data['id']}</td>
                    <td>".htmlspecialchars($data['username'])."</td>
                    <td>".htmlspecialchars($data['phonenumber'])."</td>
                    <td>".htmlspecialchars($data['email'])."</td>
                    <td>".htmlspecialchars($data['status'])."</td>
                    <td>
                        <form method='get' style='display:inline-block; margin-right:4px;'>
                            <button class='action-btn block' type='submit' value='$id' name='block' title='Block Engineer'>🚫</button>
                        </form>
                        <form method='get' style='display:inline-block; margin-right:4px;'>
                            <button class='action-btn unblock' type='submit' value='$id' name='unblock' title='Unblock Engineer'>✅</button>
                        </form>
                        <form method='post' action='editengineer.php' style='display:inline-block;'>
                            <button class='action-btn edit' type='submit' value='$id' name='edit' title='Edit Engineer'>✏️</button>
                        </form>
                    </td>
                </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No data found</p>";
        }
        ?>
    </div>
</body>
</html>

<?php
include('db.php');

$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Trim inputs
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $phonenumber = trim($_POST["phonenumber"] ?? '');
    $password = trim($_POST["password"] ?? '');
    $address = trim($_POST["address"] ?? '');

    // Validation

    // Username
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) > 100) {
        $errors[] = "Username too long (max 100 chars).";
    }

    // Password
    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Phone number (simple regex)
    if (empty($phonenumber)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match('/^\+?[0-9]{7,15}$/', $phonenumber)) {
        $errors[] = "Invalid phone number format.";
    }

    // Email
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif (strlen($email) > 100) {
        $errors[] = "Email too long (max 100 chars).";
    } else {
        // Check if email already exists in supplier table
        $email_safe = mysqli_real_escape_string($conn, $email);
        $checkEmailSql = "SELECT id FROM supplier WHERE email = '$email_safe' LIMIT 1";
        $res = mysqli_query($conn, $checkEmailSql);
        if ($res && mysqli_num_rows($res) > 0) {
            $errors[] = "Email is already registered.";
        }
    }

    // Address
    if (empty($address)) {
        $errors[] = "Address is required.";
    } elseif (strlen($address) > 255) {
        $errors[] = "Address is too long (max 255 chars).";
    }

    // If no errors, proceed
    if (empty($errors)) {
        // Hash password securely

        // Escape inputs
        $username_safe = mysqli_real_escape_string($conn, $username);
        $phonenumber_safe = mysqli_real_escape_string($conn, $phonenumber);
        $address_safe = mysqli_real_escape_string($conn, $address);

        // Insert supplier
        $sql = "INSERT INTO supplier (Name, password, phonenumber, email, address) 
                VALUES ('$username_safe', '$password', '$phonenumber_safe', '$email_safe', '$address_safe')";
        $result = mysqli_query($conn, $sql);

        // Insert login (email, hashed password, usertype)
        $sqllogin = "INSERT INTO login (email, password, usertype) 
                     VALUES ('$email_safe', '$password', 'supplier')";
        $resultlogin = mysqli_query($conn, $sqllogin);

        if ($result && $resultlogin) {
            $success = "Registration successful!";
            // Clear POST data after success
            $_POST = [];
        } else {
            $errors[] = "Database error: Registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Supplier Registration</title>
  <link rel="stylesheet" href="Register.css" />
</head>
<body>

  <header class="site-nav">
    <div class="container nav-inner">
      <h1 class="brand">Construction Site Material Tracker</h1>
      <nav>
        <ul class="nav-list">
          <li><a class="nav-link" href="index.php">Home</a></li>
          <li><a class="nav-link active" href="Register.php">Register</a></li>
          <li><a class="nav-link" href="login.php">Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="form-container">
    <h2>Supplier Registration</h2>

    <!-- Display errors -->
    <?php if (!empty($errors)): ?>
      <div class="error-messages" style="color:red;">
        <ul>
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Display success -->
    <?php if ($success): ?>
      <div class="success-message" style="color:green;">
        <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <form action="" method="post" novalidate>
      <input type="text" name="username" placeholder="New Username" required 
        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      <input type="password" name="password" placeholder="Password" required>
      <input type="tel" name="phonenumber" placeholder="Phone Number" required 
        value="<?= htmlspecialchars($_POST['phonenumber'] ?? '') ?>">
      <input type="email" name="email" placeholder="Email Address" required 
        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      <input type="text" name="address" placeholder="Address" required 
        value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
      <button type="submit">Register</button>
    </form>
  </div>

</body>
</html>

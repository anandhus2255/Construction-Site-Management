<?php
session_start();
include('db.php');

$error_message = "";
$success_message = "";

// Check if user is already logged in
if (isset($_SESSION['user_type'])) {
    // Redirect based on user type
    switch ($_SESSION['user_type']) {
        case 'admin':
            header('Location: admin.php');
            exit;
        case 'engineer':
            header('Location: Site_engineer.php');
            exit;
        case 'supplier':
            header('Location: Material_supplier.php');
            exit;
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if (empty($email) || empty($password)) {
        $error_message = "Please fill in all fields.";
    } else {
        // Escape input to prevent SQL injection
        $email_safe = mysqli_real_escape_string($conn, $email);
        
        // Query the login table
        $sql = "SELECT * FROM login WHERE email = '$email_safe'";
        $result = mysqli_query($conn, $sql);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);
            
            // Verify password (plain text comparison as per current DB structure)
            if ($password === $user['password']) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_type'] = $user['usertype'];
                
                // Set additional session variables based on user type
                if ($user['usertype'] == 'engineer') {
                    // Get engineer ID from engineer table
                    $engineer_sql = "SELECT id FROM engineer WHERE email = '$email_safe'";
                    $engineer_result = mysqli_query($conn, $engineer_sql);
                    if ($engineer_result && mysqli_num_rows($engineer_result) > 0) {
                        $engineer_data = mysqli_fetch_assoc($engineer_result);
                        $_SESSION['engineerid'] = $engineer_data['id'];
                    }
                } elseif ($user['usertype'] == 'supplier') {
                    // Get supplier ID from supplier table
                    $supplier_sql = "SELECT id FROM supplier WHERE email = '$email_safe'";
                    $supplier_result = mysqli_query($conn, $supplier_sql);
                    if ($supplier_result && mysqli_num_rows($supplier_result) > 0) {
                        $supplier_data = mysqli_fetch_assoc($supplier_result);
                        $_SESSION['supplier_id'] = $supplier_data['id'];
                    }
                }
                
                // Redirect based on user type
                switch ($user['usertype']) {
                    case 'admin':
                        header('Location: admin.php');
                        exit;
                    case 'engineer':
                        header('Location: Site_engineer.php');
                        exit;
                    case 'supplier':
                        header('Location: Material_supplier.php');
                        exit;
                    default:
                        $error_message = "Invalid user type.";
                }
            } else {
                $error_message = "Invalid email or password.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>
  <link rel="stylesheet" href="login.css"/>
</head>
<body>
  <header class="site-nav">
    <div class="container nav-inner">
      <h1 class="brand">Construction Site Material Tracker</h1>
      <nav>
        <ul class="nav-list">
          <li><a class="nav-link" href="index.php">Home</a></li>
          <li><a class="nav-link" href="Register.php">Register</a></li>
          <li><a class="nav-link active" href="login.php">Login</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="loginform">
    <h2>Login</h2>
    
    <?php if (!empty($error_message)): ?>
      <div class="error-message" style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #ff9999;">
        <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php endif; ?>
    
    <?php if (!empty($success_message)): ?>
      <div class="success-message" style="color: green; background: #e6ffe6; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid #99ff99;">
        <?php echo htmlspecialchars($success_message); ?>
      </div>
    <?php endif; ?>
    
    <form method="post">
      <label for="email">Email:</label>
      <input type="email" class="inputbox" name="email" id="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

      <label for="password">Password:</label>
      <input type="password" class="inputbox" id="password" name="password" placeholder="Enter password" required>

      <!-- Show password checkbox -->
     <div class="show-pass">
  <label class="switch">
    <input type="checkbox" id="showPassword" onclick="togglePassword()">
    <span class="slider"></span>
  </label>
  <span class="show-label">Show Password</span>
</div>

      <button type="submit" class="submitbtn">Login</button>
      <p class="signup-text">New User? <a href="Register.php">Signup</a></p>
    </form>
  </div>

  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      if (passwordField.type === "password") {
        passwordField.type = "text";
      } else {
        passwordField.type = "password";
      }
    }
  </script>

</body>
</html>

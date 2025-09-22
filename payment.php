<?php
session_start();
include('db.php');

if (!isset($_GET['id'])) {
    echo "<script>alert('No material selected'); window.location='managematerials.php'</script>";
    exit;
}

$materialId = $_GET['id'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentType = $_POST['payment_type'] ?? '';

    if ($paymentType === 'pod') {
        // Pay on Delivery - update payment_status = pod
        $sql = "UPDATE materials SET payment_status='pod', status='completed' WHERE id='$materialId'";
        mysqli_query($conn, $sql);

        echo "<script>alert('Payment status updated: Pay on Delivery'); window.location='managematerials.php'</script>";
        exit;
    } elseif ($paymentType === 'paid') {
        // Validate card details (simple example, improve in real app)
        $cardNumber = $_POST['card_number'] ?? '';
        $expiry = $_POST['expiry'] ?? '';
        $cvv = $_POST['cvv'] ?? '';

        if (empty($cardNumber) || empty($expiry) || empty($cvv)) {
            $error = "Please fill all card details.";
        } else {
            // Simulate successful payment
            $sql = "UPDATE materials SET payment_status='paid', status='completed' WHERE id='$materialId'";
            mysqli_query($conn, $sql);

            echo "<script>alert('Payment successful'); window.location='managematerials.php'</script>";
            exit;
        }
    } else {
        $error = "Invalid payment option.";
    }
}

// Fetch material info (optional)
$sql = "SELECT * FROM materials WHERE id='$materialId'";
$result = mysqli_query($conn, $sql);
$material = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment for Material #<?php echo $materialId; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f4f7f8;
            color: #333;
        }
        .container {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 25px 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        form > div {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        input[type="text"], input[type="radio"], input[type="month"], input[type="number"], input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .card-details {
            display: none;
            margin-top: 15px;
        }
        button {
            background: #27ae60;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #219150;
        }
        p.error {
            color: red;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
        }
        a.back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #555;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Payment Options for Material #<?php echo $materialId; ?></h2>

        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="post" id="paymentForm">
            <div>
                <label>
                    <input type="radio" name="payment_type" value="paid" required> Pay Now (Card Payment)
                </label>
                <label>
                    <input type="radio" name="payment_type" value="pod" required> Pay on Delivery
                </label>
            </div>

            <div class="card-details" id="cardDetails">
                <div>
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" maxlength="19" placeholder="1234 5678 9012 3456" pattern="\d{13,19}" title="Enter valid card number" />
                </div>
                <div>
                    <label for="expiry">Expiry Date</label>
                    <input type="month" id="expiry" name="expiry" min="<?php echo date('Y-m'); ?>" />
                </div>
                <div>
                    <label for="cvv">CVV</label>
                    <input type="password" id="cvv" name="cvv" maxlength="4" pattern="\d{3,4}" placeholder="123" />
                </div>
            </div>

            <button type="submit">Submit Payment</button>
        </form>

        <p><a href="managematerials.php" class="back-link">Back to Materials</a></p>
    </div>

    <script>
        const payNowRadio = document.querySelector('input[value="paid"]');
        const payOnDeliveryRadio = document.querySelector('input[value="pod"]');
        const cardDetails = document.getElementById('cardDetails');
        const form = document.getElementById('paymentForm');

        function toggleCardDetails() {
            if (payNowRadio.checked) {
                cardDetails.style.display = 'block';
                // Make card inputs required
                cardDetails.querySelectorAll('input').forEach(input => {
                    input.required = true;
                });
            } else {
                cardDetails.style.display = 'none';
                // Remove required from card inputs
                cardDetails.querySelectorAll('input').forEach(input => {
                    input.required = false;
                });
            }
        }

        payNowRadio.addEventListener('change', toggleCardDetails);
        payOnDeliveryRadio.addEventListener('change', toggleCardDetails);

        // Initialize on page load
        toggleCardDetails();
    </script>
</body>
</html>

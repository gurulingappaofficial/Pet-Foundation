<?php
// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'bharat_pets_foundation';

// Create database connection
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$success_message = '';
$error_message = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input
    $first_name = sanitize_input($_POST['first_name']);
    $last_name = sanitize_input($_POST['last_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $address = sanitize_input($_POST['address']);
    $city = sanitize_input($_POST['city']);
    $state = sanitize_input($_POST['state']);
    $pincode = sanitize_input($_POST['pincode']);
    $amount = sanitize_input($_POST['amount']);
    $donation_type = sanitize_input($_POST['donation_type']);
    $payment_method = sanitize_input($_POST['payment_method']);
    
    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
        empty($address) || empty($city) || empty($state) || empty($pincode) || 
        empty($amount) || empty($donation_type) || empty($payment_method)) {
        $error_message = "All fields are required. Please fill in the complete form.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address.";
    } elseif (!preg_match('/^[6-9]\d{9}$/', preg_replace('/\s/', '', $phone))) {
        $error_message = "Please enter a valid 10-digit mobile number.";
    } elseif (!preg_match('/^\d{6}$/', $pincode)) {
        $error_message = "Please enter a valid 6-digit PIN code.";
    } elseif (!is_numeric($amount) || $amount < 100) {
        $error_message = "Minimum donation amount is ₹100.";
    } else {
        // Generate transaction ID
        $transaction_id = 'BPF' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 8));
        
        // Insert donation record
        $sql = "INSERT INTO donations (
            transaction_id, first_name, last_name, email, phone, address, 
            city, state, pincode, amount, donation_type, payment_method, 
            status, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssiss", 
            $transaction_id, $first_name, $last_name, $email, $phone, 
            $address, $city, $state, $pincode, $amount, $donation_type, 
            $payment_method
        );
        
        if ($stmt->execute()) {
            $donation_id = $stmt->insert_id;
            $success_message = "Thank you for your donation! Your transaction ID is: " . $transaction_id;
            
            // Send confirmation email (in a real application)
            // send_donation_confirmation($email, $first_name, $amount, $transaction_id);
            
            // Redirect to payment gateway based on payment method
            redirect_to_payment_gateway($payment_method, $donation_id, $amount, $transaction_id);
        } else {
            $error_message = "Error processing donation. Please try again.";
        }
        
        $stmt->close();
    }
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect_to_payment_gateway($payment_method, $donation_id, $amount, $transaction_id) {
    // In a real application, this would redirect to actual payment gateways
    switch ($payment_method) {
        case 'upi':
            // Redirect to UPI payment page
            header("Location: payment_upi.php?donation_id=$donation_id&amount=$amount&transaction_id=$transaction_id");
            break;
        case 'card':
            // Redirect to card payment page
            header("Location: payment_card.php?donation_id=$donation_id&amount=$amount&transaction_id=$transaction_id");
            break;
        case 'netbanking':
            // Redirect to net banking page
            header("Location: payment_netbanking.php?donation_id=$donation_id&amount=$amount&transaction_id=$transaction_id");
            break;
        default:
            header("Location: index.php?error=invalid_payment_method");
    }
    exit();
}

function send_donation_confirmation($email, $first_name, $amount, $transaction_id) {
    $to = $email;
    $subject = "Thank You for Your Donation - Bharat Pets Foundation";
    $message = "
    Dear $first_name,
    
    Thank you for your generous donation of ₹$amount to Bharat Pets Foundation.
    
    Transaction ID: $transaction_id
    
    Your contribution will help us continue our mission to create a better world for pets and the people who love them across India.
    
    With gratitude,
    Bharat Pets Foundation Team
    ";
    
    $headers = "From: info@bharatpets.org\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    mail($to, $subject, $message, $headers);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Donation - Bharat Pets Foundation</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
        <div class="processing-container" style="text-align: center; max-width: 500px; padding: 40px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <?php if ($error_message): ?>
                <div style="color: #e74c3c; margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h2>Payment Error</h2>
                    <p><?php echo $error_message; ?></p>
                </div>
                <a href="index.php#donate" class="btn btn-primary">Try Again</a>
            <?php elseif ($success_message): ?>
                <div style="color: #27ae60; margin-bottom: 20px;">
                    <i class="fas fa-check-circle" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h2>Thank You!</h2>
                    <p><?php echo $success_message; ?></p>
                    <p>Redirecting to payment gateway...</p>
                </div>
                <div class="spinner" style="margin: 20px auto; border: 4px solid #f3f3f3; border-top: 4px solid #2c5aa0; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite;"></div>
            <?php else: ?>
                <div style="color: #2c5aa0;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 48px; margin-bottom: 20px;"></i>
                    <h2>Processing Your Donation</h2>
                    <p>Please wait while we process your donation...</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <?php if ($success_message): ?>
    <script>
        setTimeout(function() {
            // This will be handled by the redirect_to_payment_gateway function
            window.location.href = 'index.php';
        }, 3000);
    </script>
    <?php endif; ?>
</body>
</html>

<?php
$conn->close();
?>

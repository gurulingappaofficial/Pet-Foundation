<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bharat_pets_foundation";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // For demo purposes, continue without database
    // In production, you would handle this error properly
    error_log("Database connection failed: " . $conn->connect_error);
    $conn = null;
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);
    $payment_method = filter_var($_POST['payment_method'], FILTER_SANITIZE_STRING);
    $phone = isset($_POST['phone']) ? filter_var($_POST['phone'], FILTER_SANITIZE_STRING) : '';
    
    // Additional payment method specific data
    $payment_data = [];
    
    if ($payment_method === 'upi') {
        $payment_data['upi_id'] = filter_var($_POST['upi_id'], FILTER_SANITIZE_STRING);
    } elseif ($payment_method === 'netbanking') {
        $payment_data['bank_name'] = filter_var($_POST['bank_name'], FILTER_SANITIZE_STRING);
        $payment_data['account_number'] = filter_var($_POST['account_number'], FILTER_SANITIZE_STRING);
    } elseif ($payment_method === 'card') {
        $payment_data['card_number'] = filter_var($_POST['card_number'], FILTER_SANITIZE_STRING);
        $payment_data['expiry_date'] = filter_var($_POST['expiry_date'], FILTER_SANITIZE_STRING);
        $payment_data['cvv'] = filter_var($_POST['cvv'], FILTER_SANITIZE_STRING);
        $payment_data['card_holder'] = filter_var($_POST['card_holder'], FILTER_SANITIZE_STRING);
    }

    // Insert into database (if available)
    $donation_id = null;
    if ($conn) {
        $stmt = $conn->prepare("INSERT INTO donations (name, email, amount, payment_method, payment_data, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $payment_data_json = json_encode($payment_data);
        $stmt->bind_param("ssdss", $name, $email, $amount, $payment_method, $payment_data_json);
        
        if ($stmt->execute()) {
            $donation_id = $stmt->insert_id;
        }
    }
    
    // Process payment regardless of database status
    if ($conn && $donation_id || !$conn) {
        // Process payment through payment gateway (this is a simulation)
        // In a real application, you would integrate with a payment gateway like Razorpay, PayU, or Stripe here
        
        // For demo purposes, we'll simulate a successful payment
        $payment_successful = true;
        
        if ($payment_successful) {
            // Update payment status in database (if available)
            if ($conn && $donation_id) {
                $update = $conn->prepare("UPDATE donations SET status = 'completed' WHERE id = ?");
                $update->bind_param("i", $donation_id);
                $update->execute();
            }
            
            // Send confirmation email (you would implement this function)
            // send_confirmation_email($email, $name, $amount, $donation_id);
            
            // Redirect to success page
            $param_id = $donation_id ? $donation_id : time(); // Use timestamp as fallback ID
            header("Location: payment_success.php?donation_id=" . $param_id);
            exit();
        } else {
            // Handle payment failure
            header("Location: payment_failed.php?error=payment_failed");
            exit();
        }
    } else {
        // Database error - still process payment for demo
        $payment_successful = true;
        if ($payment_successful) {
            header("Location: payment_success.php?donation_id=" . time());
            exit();
        } else {
            header("Location: payment_failed.php?error=processing_error");
            exit();
        }
    }
}

$conn->close();
?>

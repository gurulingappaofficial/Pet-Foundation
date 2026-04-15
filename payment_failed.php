<?php
// Get error message from URL
$error = isset($_GET['error']) ? $_GET['error'] : 'unknown';
$error_messages = [
    'payment_failed' => 'The payment could not be processed. Please try again or use a different payment method.',
    'database_error' => 'There was an error processing your donation. Please try again later.',
    'invalid_input' => 'The information you provided is invalid. Please check and try again.',
    'unknown' => 'An unknown error occurred. Please try again later.'
];
$error_message = $error_messages[$error] ?? $error_messages['unknown'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - FurryFamily Care</title>
    <link rel="stylesheet" href="style-new.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .error-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            text-align: center;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .error-icon {
            font-size: 80px;
            color: #f44336;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #f44336;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px;
            transition: background 0.3s;
        }
        .btn-outline {
            background: white;
            color: #f44336;
            border: 1px solid #f44336;
        }
        .btn:hover {
            background: #d32f2f;
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="error-container">
        <div class="error-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        <h1>Payment Failed</h1>
        <p><?php echo htmlspecialchars($error_message); ?></p>
        <div>
            <a href="#" onclick="history.back()" class="btn">Try Again</a>
            <a href="contact.php" class="btn btn-outline">Contact Support</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

<?php
// Get donation ID from URL
$donation_id = isset($_GET['donation_id']) ? intval($_GET['donation_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - FurryFamily Care</title>
    <link rel="stylesheet" href="style-new.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .success-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 40px;
            text-align: center;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .success-icon {
            font-size: 80px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Payment Successful!</h1>
        <p>Thank you for your generous donation to FurryFamily Care.</p>
        <?php if ($donation_id): ?>
        <p>Your donation ID is: <strong>#<?php echo $donation_id; ?></strong></p>
        <?php endif; ?>
        <p>We've sent a confirmation email with your donation details.</p>
        <p>Your support helps us continue our mission of rescuing and caring for animals in need.</p>
        <a href="index.php" class="btn">Return to Home</a>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>

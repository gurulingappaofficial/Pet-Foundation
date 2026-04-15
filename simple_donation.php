<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $amount = htmlspecialchars($_POST['amount'] ?? '');
    $payment_method = htmlspecialchars($_POST['payment_method'] ?? '');
    
    if ($name && $email && $phone && $amount && $payment_method) {
        $message = "Thank you $name! Your donation of $amount has been processed successfully via $payment_method.";
    } else {
        $message = "Please fill all required fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Donation Form</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .message { padding: 10px; margin: 10px 0; background: #d4edda; border: 1px solid #c3e6cb; }
        .payment-options { display: flex; gap: 10px; }
        .payment-options label { display: flex; align-items: center; gap: 5px; }
    </style>
</head>
<body>
    <h2>Make a Donation</h2>
    
    <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone Number:</label>
            <input type="tel" name="phone" required>
        </div>
        <div class="form-group">
            <label>Donation Amount (INR):</label>
            <input type="number" name="amount" min="10" required>
        </div>
        <div class="form-group">
            <label>Payment Method:</label>
            <div class="payment-options">
                <label><input type="radio" name="payment_method" value="upi" required> UPI</label>
                <label><input type="radio" name="payment_method" value="card"> Card</label>
                <label><input type="radio" name="payment_method" value="netbanking"> Net Banking</label>
            </div>
        </div>
        <button type="submit">Donate Now</button>
    </form>
</body>
</html>

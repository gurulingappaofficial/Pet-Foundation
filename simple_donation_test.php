<!DOCTYPE html>
<html>
<head>
    <title>Simple Donation Test</title>
</head>
<body>
    <h2>Simple Donation Form Test</h2>
    
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<h3>Form Submitted Successfully!</h3>";
        echo "<pre>";
        echo "Name: " . htmlspecialchars($_POST['name'] ?? '') . "\n";
        echo "Email: " . htmlspecialchars($_POST['email'] ?? '') . "\n";
        echo "Amount: " . htmlspecialchars($_POST['amount'] ?? '') . "\n";
        echo "Payment Method: " . htmlspecialchars($_POST['payment_method'] ?? '') . "\n";
        echo "</pre>";
        echo "<p><a href='simple_donation_test.php'>Submit another</a></p>";
    } else {
    ?>
    
    <form method="POST" action="">
        <div>
            <label>Name:</label>
            <input type="text" name="name" required>
        </div>
        <br>
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label>Amount:</label>
            <input type="number" name="amount" min="10" required>
        </div>
        <br>
        <div>
            <label>Payment Method:</label>
            <select name="payment_method" required>
                <option value="">Select</option>
                <option value="upi">UPI</option>
                <option value="card">Card</option>
                <option value="netbanking">Net Banking</option>
            </select>
        </div>
        <br>
        <button type="submit">Submit Donation</button>
    </form>
    
    <?php } ?>
</body>
</html>

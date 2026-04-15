<!DOCTYPE html>
<html>
<head>
    <title>Test Page</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .test { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Test Page - If you see this, server is working</h1>
    <div class="test">This should have a purple gradient background</div>
    <p>Time: <?php echo date('Y-m-d H:i:s'); ?></p>
    <p><a href="index.php">Go to main site</a></p>
</body>
</html>

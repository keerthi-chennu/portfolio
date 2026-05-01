<?php
// =============================================
// hello.php - Your First PHP File!
// This demonstrates basic PHP syntax
// Run this at: http://localhost/portfolio/hello.php
// =============================================

// PHP code is written between <?php and ? > tags
// echo is used to output/print text to the browser
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello PHP!</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #0a0a1a; color: #e8e8f0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: #1a1a3e; padding: 40px; border-radius: 16px; text-align: center; max-width: 500px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
        h1 { background: linear-gradient(135deg, #e94560, #6c63ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 16px; }
        p { color: #a0a0c0; margin: 8px 0; }
        .highlight { color: #4ade80; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🐘 Hello from PHP!</h1>

        <!-- Using echo to print PHP variables -->
        <p>Current Date: <span class="highlight"><?php echo date("F j, Y"); ?></span></p>
        <p>Current Time: <span class="highlight"><?php echo date("h:i:s A"); ?></span></p>
        <p>PHP Version: <span class="highlight"><?php echo phpversion(); ?></span></p>
        <p>Server: <span class="highlight"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span></p>

        <?php
        // Variables in PHP start with $
        $name = "Student";
        $course = "Full Stack Web Development";
        echo "<p style='margin-top:20px; color:#e94560; font-size:1.1rem;'>Welcome, <strong>$name</strong>!</p>";
        echo "<p>You are learning: <strong>$course</strong></p>";
        ?>

        <p style="margin-top: 20px; color: #6c63ff;">✅ If you can see this, PHP is working!</p>
    </div>
</body>
</html>

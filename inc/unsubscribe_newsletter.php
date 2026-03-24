<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db.php';

$email = trim($_GET['email'] ?? '');
$success = false;
$message = '';

if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
        // Check if the email exists in the subscribers table
        $checkStmt = $conn->prepare("SELECT id, status FROM newsletter_subscribers WHERE email = ?");
        $checkStmt->execute([$email]);
        $row = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            if ($row['status'] == 0) {
                $success = true;
                $message = "This email ($email) is already unsubscribed.";
            }
            else {
                // Update status to 0 (unsubscribed)
                $stmt = $conn->prepare("UPDATE newsletter_subscribers SET status = 0 WHERE email = ?");
                if ($stmt->execute([$email])) {
                    $success = true;
                    $message = "The email <strong>$email</strong> has been successfully unsubscribed from our newsletter.";
                }
                else {
                    $message = "Something went wrong while updating your status in the database.";
                }
            }
        }
        else {
            $message = "The email <strong>$email</strong> was not found in our subscriber list.";
        }
    }
    catch (PDOException $e) {
        $message = "A database error occurred: " . $e->getMessage();
        error_log("Unsubscribe error: " . $e->getMessage());
    }
}
else {
    $message = !empty($email) ? "The email address <strong>$email</strong> is invalid." : "No email address was provided in the link.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribe - Amit Dairy & Sweets</title>
    <!-- Bootstrap -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff9f2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .unsubscribe-card {
            max-width: 550px;
            width: 100%;
            padding: 40px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(211, 84, 0, 0.1);
            text-align: center;
            border: 1px solid #f0e5d8;
        }
        .icon {
            font-size: 40px;
            margin-bottom: 20px;
        }
        .btn-home {
            background-color: #d35400;
            color: white;
            border-radius: 30px;
            padding: 10px 30px;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
            border: none;
        }
        .btn-home:hover {
            background-color: #c0392b;
            color: white;
        }
    </style>
</head>
<body>

    <div class="unsubscribe-card">
        <div class="icon">
            <?php if ($success): ?>
                <span class="text-success">✅</span>
            <?php
else: ?>
                <span class="text-danger">❌</span>
            <?php
endif; ?>
        </div>
        <h2 class="mb-4" style="color: #d35400;">
            <?php echo $success ? 'Unsubscription Confirmed' : 'Unsubscribe Problem'; ?>
        </h2>
        <div class="lead text-muted mb-4">
            <?php echo $message; ?>
        </div>
        <a href="../index" class="btn-home">Go Back to Home</a>
    </div>

</body>
</html>

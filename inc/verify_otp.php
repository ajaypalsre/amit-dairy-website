<?php
session_start();
require 'db.php'; // Ensure path is correct

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entered_otp'])) {
    $enteredOtp = $_POST['entered_otp'];

    if ($enteredOtp == $_SESSION['otp']) {
        $fullname = $_SESSION['fullname'] ?? '';
        $phone = $_SESSION['phone'] ?? '';
        $email = $_SESSION['email'] ?? '';
        $hashedPassword = $_SESSION['password'] ?? '';
        // $textPassword variable hata diya kyunki DB me column nahi hai

        try {
            // ✅ FIX: Query se 'text_password' hata diya
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, status) VALUES (?, ?, ?, ?, 'active')");

            // ✅ FIX: Execute array se bhi hata diya
            $stmt->execute([$fullname, $email, $phone, $hashedPassword]);

            $_SESSION['user_id'] = $conn->lastInsertId();
            $_SESSION['fullname'] = $fullname;
            $_SESSION['email'] = $email;
            $_SESSION['phone'] = $phone;

            // Clear session
            unset($_SESSION['otp'], $_SESSION['password'], $_SESSION['fullname'], $_SESSION['email'], $_SESSION['phone']);

            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Account Created!',
                        text: 'Welcome, {$fullname} 🎉',
                        confirmButtonText: 'Go to Home Page'
                    }).then(() => {
                        window.location.href = '../index';
                    });
                });
            </script>
            ";

        } catch (PDOException $e) {
            error_log('Insert Error: ' . $e->getMessage());
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Database Error',
                        // Ye error message aapko dikhayega ki kya dikkat hai agar abhi bhi error aaya to
                        text: '" . addslashes($e->getMessage()) . "',
                        confirmButtonText: 'Back'
                    }).then(() => {
                         window.location.href = '../register';
                    });
                });
            </script>
            ";
        }

    } else {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid OTP',
                    text: 'Please try again.',
                    confirmButtonText: 'Retry'
                }).then(() => {
                    window.location.href = '../register?otp=retry';
                });
            });
        </script>
        ";
    }

} else {
    // Invalid Access logic...
    header("Location: ../register");
    exit;
}
?>
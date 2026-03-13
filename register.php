<?php
session_start();

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Amit Dairy & Sweets</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/img/logo.webp" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .form-container {
      max-width: 480px;
      margin: 40px auto;
      /* top & bottom spacing */
      padding: 30px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .form-title {
      font-size: 1.8rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 10px;
    }

    .breadcrumb {
      background: none;
      padding: 0;
      justify-content: center;
      font-size: 0.9rem;
    }

    .form-control {
      background-color: #eee;
      border: none;
      border-radius: 12px;
      padding: 14px 18px;
      font-size: 1rem;
    }

    .form-control:focus {
      box-shadow: 0 0 0 2px #007bff;
    }

    .form-check-label {
      font-size: 0.95rem;
    }

    .btn-submit {
      background-color: #d4af66;
      color: #000;
      font-weight: 600;
      border-radius: 12px;
      padding: 12px;
      width: 100%;
      border: none;
    }

    .btn-submit:hover {
      background-color: #c59b40;
    }

    .btn-login {
      background-color: #fff;
      border: 1px solid #d4af66;
      color: #000;
      font-weight: 500;
      border-radius: 12px;
      padding: 12px;
      width: 100%;
      margin-top: 10px;
    }

    .btn-login:hover {
      background-color: #f9f9f9;
    }

    .btn-verify {
      background-color: #c59b40;
    }
  </style>


</head>

<body class="index-page">

  <?php include('inc/header.php'); ?>
  <?php

  if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['fullname'], $_POST['phone'], $_POST['email'], $_POST['password'])
  ) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    // ✅ EMAIL VALIDATION
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email)) {
      echo "
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
          icon: 'error',
          title: 'Invalid Email',
          text: 'Please enter a valid email like name@gmail.com'
        });
      });
    </script>
    ";
      exit;
    }


    // ✅ PASSWORD HASH
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 🔥 FIX: EMAIL OR PHONE already exists check
    $stmt = $conn->prepare("
        SELECT id 
        FROM users 
        WHERE phone = :phone 
        OR email = :email
        LIMIT 1
    ");
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

      // ❌ EMAIL ya PHONE already registered
      echo "
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
              icon: 'error',
              title: 'Account Already Exists',
              text: 'This email or phone number is already registered. Please login instead.',
              confirmButtonText: 'Create Account'
            }).then(() => {
              window.location.href = 'register';
            });
          });
        </script>
        ";
      exit;

    } else {

      // ✅ OTP GENERATE
      $otp = rand(100000, 999999);

      // ✅ SESSION STORE
      $_SESSION['otp'] = $otp;
      $_SESSION['fullname'] = $fullname;
      $_SESSION['phone'] = $phone;
      $_SESSION['email'] = $email;
      $_SESSION['password'] = $hashedPassword;

      echo "
        <script>
          document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
              icon: 'success',
              title: 'OTP Sent!',
              text: 'OTP sent to $phone (demo: $otp)',
              confirmButtonText: 'OK'
            }).then(() => {
              let otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
              otpModal.show();
            });
          });
        </script>
        ";
    }
  }
  ?>




  <main class="main">




    <div class="container form-container">
      <div class="form-title">Create Account</div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Home</a></li>
          <li class="breadcrumb-item active" aria-current="page">Create Account</li>
        </ol>
      </nav>

      <form method="POST">
        <!-- Full Name -->
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter Your Name" required
            oninput="capitalizeFirstLetter(this)">
        </div>

        <script>
          function capitalizeFirstLetter(input) {

            // Allow only letters and spaces
            let value = input.value.replace(/[^a-zA-Z\s]/g, '');

            // Make every word first letter capital
            value = value.toLowerCase().split(" ").map(function (word) {
              if (word.length > 0) {
                return word.charAt(0).toUpperCase() + word.slice(1);
              }
              return "";
            }).join(" ");

            input.value = value;
          }
        </script>



        <!-- Email -->
        <!-- <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" placeholder="Enter Your Email" required
            pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.[a-zA-Z]{2,}$" oninput="this.value = this.value.replace(/\s/g,'')">
        </div> -->

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" placeholder="Enter Your Email" required
            pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.[a-zA-Z]{2,}$" oninput="validateEmailInput(this)">

        </div>
        <script>
          function validateEmailInput(input) {
            // remove spaces
            let value = input.value.replace(/\s/g, '');

            // split before and after @
            const parts = value.split('@');

            if (parts.length > 1) {
              // after @ → allow only letters and dot
              parts[1] = parts[1].replace(/[^a-zA-Z.]/g, '');
              value = parts[0] + '@' + parts[1];
            }

            input.value = value;
          }
        </script>



        <!-- Phone -->
        <div class="mb-3">
          <label class="form-label">Phone Number</label>

          <div class="input-group">
            <span class="input-group-text">+91</span>
            <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter 10 digit mobile number"
              required maxlength="10" inputmode="numeric">
          </div>


        </div>
        <script>
          document.getElementById("phone").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);

            // first digit 6–9 hona chahiye
            if (this.value.length === 1 && !/[6-9]/.test(this.value)) {
              this.value = '';
            }
          });
        </script>


        <!-- Password -->
        <div class="mb-3 position-relative">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" minlength="6" maxlength="8" required
            placeholder="Enter Password">

          <i class="bi bi-eye-slash" id="togglePassword"
            style="position:absolute; right:15px; top:42px; cursor:pointer;"></i>
        </div>

        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" required>
          <label class="form-check-label">Agree to <a href="terms-and-conditions">terms & Condition</a> & <a
              href="privacy-policy">Privacy Policy </a> </label>
        </div>
        <button type="submit" class="btn btn-submit">Create Account</button>
        <button type="button" onclick="redirectToLogin()" class="btn btn-login">Login</button>

        <script>
          function redirectToLogin() {
            window.location.href = 'login';
          }
        </script>
        <script>
          document.getElementById("phone").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10); // Remove non-digits and limit to 10
          });
        </script>










        <script>
          // Phone validation (Indian numbers only)
          document.getElementById("phone").addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);

            // Remove leading 0
            if (this.value.startsWith("0")) {
              this.value = "";
            }
          });

          // Final form validation
          function validateForm() {
            const phone = document.getElementById("phone").value;
            // const email = document.getElementById("email").value;

            const phoneRegex = /^[6-9]\d{9}$/;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!phoneRegex.test(phone)) {
              Swal.fire("Invalid Phone", "Enter valid 10-digit Indian mobile number", "error");
              return false;
            }

            // if (!emailRegex.test(email)) {
            //   Swal.fire("Invalid Email", "Enter a valid email without spaces", "error");
            //   return false;
            // }

            return true;
          }

          // Show / Hide password
          document.getElementById("togglePassword").addEventListener("click", function () {
            const pass = document.getElementById("password");
            if (pass.type === "password") {
              pass.type = "text";
              this.classList.replace("bi-eye-slash", "bi-eye");
            } else {
              pass.type = "password";
              this.classList.replace("bi-eye", "bi-eye-slash");
            }
          });
        </script>


      </form>

      <!-- OTP Modal -->
      <div class="modal fade" id="otpModal">
        <div class="modal-dialog">
          <form method="POST" action="inc/verify_otp" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Verify OTP</h5>
            </div>
            <div class="modal-body">
              <input type="text" name="entered_otp" class="form-control" placeholder="Enter OTP" maxlength="6"
                pattern="\d{6}" inputmode="numeric" required>
            </div>
            <div class="modal-footer">
              <button style="text-decoration: none; color: #000;" type="button" class="btn btn-link p-0"
                onclick="resendOtp()">Resend OTP</button>
              <button type="submit" class="btn btn-verify">Verify</button>
            </div>
          </form>
        </div>
      </div>






      <script>
        document.querySelectorAll('.otp-inputs input').forEach((input, index, arr) => {
          input.addEventListener('input', () => {
            if (input.value.length === 1 && arr[index + 1]) {
              arr[index + 1].focus();
            }
          });

          input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && arr[index - 1]) {
              arr[index - 1].focus();
            }
          });
        });

        document.getElementById('otpForm').addEventListener('submit', function (e) {
          const inputs = document.querySelectorAll('.otp-inputs input');
          let otp = '';
          inputs.forEach(input => otp += input.value);
          document.getElementById('entered_otp').value = otp;

          // Optionally validate OTP length before submitting
          if (otp.length !== inputs.length) {
            e.preventDefault();
            Swal.fire({
              icon: 'warning',
              title: 'Incomplete OTP',
              text: 'Please enter the full OTP sent to your phone.',
            });
          }
        });

        function closeOtpModal() {
          let otpModalEl = document.getElementById('otpModal');
          let modal = bootstrap.Modal.getInstance(otpModalEl);
          modal.hide();
        }

      </script>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
        function resendOtp() {
          fetch('inc/resend_otp', {
            method: 'POST',
            credentials: 'same-origin'
          })
            .then(response => response.json())
            .then(data => {
              if (data.status === 'success') {
                Swal.fire({
                  icon: 'success',
                  title: 'OTP Resent!',
                  text: `A new OTP has been sent to ${data.phone} (demo: ${data.otp})`,
                  confirmButtonText: 'OK'
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: data.message || 'Failed to resend OTP.',
                  confirmButtonText: 'Retry'
                });
              }
            });
        }
      </script>






  </main>

  <?php include('inc/footer.php'); ?>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const params = new URLSearchParams(window.location.search);
      if (params.get('otp') === 'retry') {
        const otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
        otpModal.show();
      }
    });
  </script>

</body>

</html>
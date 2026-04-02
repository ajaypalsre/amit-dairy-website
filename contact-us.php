<?php
session_start();
include('inc/header.php');
include_once('inc/contact_data.php');
require_once 'inc/db.php';

/* Banner image */
$contactImage = '';
try {
  $stmt = $conn->prepare("SELECT image FROM banners WHERE page_name = ?");
  $stmt->execute(['contact']);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($row && !empty($row['image']) && file_exists("admin/" . $row['image'])) {
    $contactImage = $row['image'];
  }
} catch (PDOException $e) {
}
?>

<?php
// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $description = trim($_POST['description'] ?? ''); // spelling fixed

  $error = '';
  $success = '';

  // Backend validation
  if (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $error = "Invalid name format.";
  } elseif (!preg_match('/^(?!.*\.\.)[A-Za-z0-9_%+\-](?:[A-Za-z0-9._%+\-]*[A-Za-z0-9_%+\-])?@(?:[A-Za-z0-9](?:[A-Za-z0-9\-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,}$/', $email)) {
    $error = "Invalid email format.";
  } elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $error = "Invalid phone number.";
  } elseif (empty($description)) {
    $error = "Message is required.";
  } else {
    try {
      $stmt = $conn->prepare(
        "INSERT INTO contact (name, email, phone, description) VALUES (?, ?, ?, ?)"
      );
      $stmt->execute([$name, $email, $phone, $description]);
      $_SESSION['success_msg'] = "Thank you! Your message has been submitted successfully.";
      header("Location: contact-us"); // ✅ PRG pattern
      exit;
    } catch (PDOException $e) {
      $_SESSION['error_msg'] = "Error submitting form.";
      header("Location: contact-us");
      exit;
    }
  }

  // If validation fails, store error and redirect
  if ($error) {
    $_SESSION['error_msg'] = $error;
    header("Location: contact");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Amit Dairy & Sweets</title>

  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/img/logo.webp" rel="apple-touch-icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    /* HERO */
    .contact-hero {

      background: linear-gradient(rgba(0, 0, 0, .1), rgba(0, 0, 0, .1)),
        url('<?= $contactImage ? "admin/$contactImage" : "assets/img/contact-banner.png" ?>') center/cover no-repeat;
      padding: 120px 0 90px;
      color: #fff;
    }

    .contact-hero .glass {
      /* background: rgba(255, 255, 255, .18); */
      backdrop-filter: blur(14px);
      border-radius: 26px;
      padding: 40px;
      max-width: 780px;
      margin: auto;
      box-shadow: 0 25px 60px rgba(0, 0, 0, .35);
    }

    /* CONTENT */
    .contact-wrapper {
      margin-top: -80px;
      position: relative;
      z-index: 2;
    }

    .info-card,
    .form-card {
      background: #fff;
      border-radius: 26px;
      padding: 40px;
      box-shadow: 0 25px 70px rgba(0, 0, 0, .08);
      height: 100%;
    }

    .info-card h4 {
      font-weight: 700;
      margin-bottom: 12px;
    }

    .info-list li {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
      font-size: 15px;
      color: #444;
    }

    .info-list i {
      width: 42px;
      height: 42px;
      background: #fdf3dc;
      color: #a1782a;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 14px;
      font-size: 18px;
    }

    .form-control {
      border-radius: 14px;
      padding: 12px 14px;
    }

    .btn-submit {
      background: linear-gradient(135deg, #d4b158, #a1782a);
      border: none;
      color: #fff;
      padding: 12px;
      border-radius: 14px;
      font-weight: 600;
      width: 100%;
    }

    .btn-submit:hover {
      opacity: .9;
    }

    @media(max-width:576px) {

      .info-card,
      .form-card {
        padding: 25px;
      }

      .contact-hero {
        padding: 90px 0 70px;
      }
    }

    .contact-hero .glass h1,
    .contact-hero .glass p {
      color: #fff;
      /* pure white */
    }

    /* Modern Card Styling */
    .modern-card {
      background: linear-gradient(135deg, #fff, #fdf6e3);
      /* subtle gradient */
      border-radius: 30px;
      padding: 50px 40px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .modern-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
    }

    .info-list li {
      display: flex;
      align-items: flex-start;
      margin-bottom: 25px;
      font-size: 16px;
      color: #333;
    }

    .info-list li i {
      width: 55px;
      height: 55px;
      background: #f8e9c2;
      color: #a1782a;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 18px;
      font-size: 22px;
      flex-shrink: 0;
    }

    .info-list li div {
      line-height: 1.7;
    }

    .info-card h4 {
      font-size: 1.8rem;
      color: #5a4b2b;
    }

    .info-card p {
      font-size: 1rem;
      color: #5a4b2b;
    }

    @media(max-width:992px) {
      .modern-card {
        padding: 35px 25px;
      }
    }

    @media(max-width:576px) {
      .modern-card {
        padding: 25px 15px;
      }

      .info-list li {
        font-size: 14px;
        margin-bottom: 20px;
      }

      .info-list li i {
        width: 45px;
        height: 45px;
        font-size: 18px;
      }
    }
  </style>
</head>

<body>
  <main>
    <!-- HERO -->
    <section class="contact-hero text-center">
      <div class="container">
        <div class="glass">
          <h1 class="fw-bold mb-2">Contact Us</h1>
          <p class="mb-0 opacity-75">“From farm-fresh milk to delightful sweets — Amit Dairy is always just a message
            away.” 🥛🍬</p>
        </div>
      </div>
    </section>

    <!-- CONTENT -->
    <section class="contact-wrapper pb-5">
      <div class="container">
        <div class="row g-4">
          <!-- LEFT INFO -->
          <!-- LEFT INFO (Enhanced Modern Look) -->
          <div class="col-lg-6">
            <div class="info-card modern-card p-5">
              <h4 class="fw-bold mb-4">Get in Touch with Amit Dairy & Sweets</h4>
              <p class="text-muted mb-5" style="line-height:1.8;">
                Feel free to reach out to us for <strong>orders</strong>, <strong>feedback</strong>, or any
                <strong>queries</strong>.
                Our friendly team is always happy to assist you and make your experience delightful.
              </p>

              <ul class="list-unstyled info-list mb-0">
                <li>
                  <i class="bi bi-house"></i>
                  <div>
                    <strong>Address:</strong><br>
                    <?= htmlspecialchars($contact['address']) ?>
                  </div>
                </li>

                <li>
                  <i class="bi bi-telephone-fill"></i>
                  <div>
                    <strong>Phone:</strong><br>
                    <?= htmlspecialchars($contact['phone']) ?>
                  </div>
                </li>

                <li>
                  <i class="bi bi-envelope-fill"></i>
                  <div>
                    <strong>Email:</strong><br>
                    <?= htmlspecialchars($contact['email']) ?>
                  </div>
                </li>
              </ul>
            </div>
          </div>


          <!-- RIGHT FORM -->
          <div iv class="col-lg-6">
            <div class="form-card">

              <?php if (!empty($_SESSION['success_msg'])): ?>
                <div class="alert alert-success">
                  <?= htmlspecialchars($_SESSION['success_msg']); ?>
                </div>
                <?php unset($_SESSION['success_msg']); ?>
              <?php elseif (!empty($_SESSION['error_msg'])): ?>
                <div class="alert alert-danger">
                  <?= htmlspecialchars($_SESSION['error_msg']); ?>
                </div>
                <?php unset($_SESSION['error_msg']); ?>
              <?php endif; ?>
              <form method="POST" id="contactForm" novalidate>
                <div class="mb-3">
                  <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required
                    oninput="clearError('nameErr'); formatName(this)">
                  <div id="nameErr" class="text-danger small mt-1"></div>
                </div>

                <div class="mb-3">
                  <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required
                    oninput="clearError('emailErr');">
                  <div id="emailErr" class="text-danger small mt-1"></div>
                </div>

                <div class="mb-3">
                  <input type="tel" name="phone" id="phone" class="form-control" placeholder="Phone Number"
                    maxlength="10" required oninput="clearError('phoneErr');">
                  <div id="phoneErr" class="text-danger small mt-1"></div>
                </div>

                <div class="mb-3">
                  <textarea name="description" rows="5" class="form-control" placeholder="Your Message" required
                    oninput="clearError('descErr');"></textarea>
                  <div id="descErr" class="text-danger small mt-1"></div>
                </div>

                <button type="submit" class="btn btn-submit">Send Message</button>
              </form>

            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <?php include('inc/footer.php'); ?>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    function formatName(input) {
      // Only letters + capitalize first letter of each word
      input.value = input.value.replace(/[^a-zA-Z ]/g, '')
        .replace(/\b\w/g, char => char.toUpperCase());
    }

    function clearError(id) {
      document.getElementById(id).innerText = '';
    }

    document.getElementById('contactForm').addEventListener('submit', function (e) {
      let valid = true;

      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const desc = document.querySelector('textarea[name="description"]').value.trim();

      const nameRegex = /^[A-Za-z ]+$/;
      // Strict client-side email validation matching server rules
      const emailPattern = /^(?!.*\.\.)[A-Za-z0-9_%+\-](?:[A-Za-z0-9._%+\-]*[A-Za-z0-9_%+\-])?@(?:[A-Za-z0-9](?:[A-Za-z0-9\-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z]{2,}$/;
      const phoneRegex = /^[6-9]\d{9}$/;

      if (!nameRegex.test(name)) {
        document.getElementById('nameErr').innerText = "Name should contain only letters and spaces.";
        valid = false;
      }

      if (email === '') {
        document.getElementById('emailErr').innerText = 'Please enter your email address';
        valid = false;
      } else if (!emailPattern.test(email)) {
        document.getElementById('emailErr').innerText = 'Please enter a valid email (e.g., name@gmail.com)';
        valid = false;
      }

      if (!phoneRegex.test(phone)) {
        document.getElementById('phoneErr').innerText = "Enter a valid 10-digit Indian phone number.";
        valid = false;
      }

      if (desc.length < 5) {
        document.getElementById('descErr').innerText = "Message should be at least 5 characters.";
        valid = false;
      }

      if (!valid) {
        e.preventDefault(); // prevent submission if invalid
      }
    });
  </script>

  <script>
    // Name formatting: only letters + capitalize
    function formatName(input) {
      input.value = input.value.replace(/[^a-zA-Z ]/g, '').replace(/\b\w/g, char => char.toUpperCase());
    }

    function validateForm() {
      const name = document.getElementById("name").value.trim();
      const email = document.getElementById("email").value.trim();
      const phone = document.getElementById("phone").value.trim();

      const nameRegex = /^[A-Za-z ]+$/;
      const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
      const phoneRegex = /^[6-9]\d{9}$/;

      if (!nameRegex.test(name)) { alert("Name should contain only letters."); return false; }
      if (email === '') { alert('Please enter your email address.'); return false; }
      if (!emailPattern.test(email)) { alert('Please enter a valid email (e.g., name@gmail.com).'); return false; }
      if (!phoneRegex.test(phone)) { alert("Please enter a valid 10-digit Indian phone number."); return false; }

      return true;
    }
  </script>

</body>

</html>
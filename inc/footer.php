<?php include_once('contact_data.php'); ?>
<footer id="footer" class="footer position-relative light-background">

  <div class="container footer-top">
    <div class="row gy-4">
      <div class="col-lg-3 col-md-6 footer-about text-center">
        <a href="index" class="logo d-flex flex-column align-items-center">
          <img src="assets/img/logo2.webp" alt="" class="footer-logo">
          <span class="footer-logo-text mt-2">Amit Dairy & Sweets</span>
        </a>
        <!-- <img src="assets/img/logo.png"> -->
        <div class="footer-contact mt-3">
          <p>
            Amit Dairy & Sweets proudly serves fresh, pure and high-quality dairy products made with care and tradition.
          </p>
        </div>
        <div class="social-links d-flex justify-content-center mt-3 gap-3">
          <a href="<?= htmlspecialchars($contact['twitter'] ?? '') ?>" target="_blank" class="social-link twitter">
            <i class="bi bi-twitter-x"></i>
          </a>

          <a href="<?= htmlspecialchars($contact['facebook']) ?>" target="_blank" class="social-link facebook">
            <i class="bi bi-facebook"></i>
          </a>

          <a href="<?= htmlspecialchars($contact['instagram']) ?>" target="_blank" class="social-link instagram">
            <i class="bi bi-instagram"></i>
          </a>
        </div>

      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="index">Home</a></li>
          <li><a href="about">About us</a></li>
          <li><a href="faq">FAQs</a></li>
          <li><a href="contact-us">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Categories</h4>
        <ul>
          <?php
          require_once 'db.php';
          try {
            $stmt = $conn->query("SELECT id, name FROM categories WHERE status = 1 ORDER BY name ASC");
            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($categories) {
              $visibleCount = 6;
              $count = 0;
              foreach ($categories as $cat) {
                $hiddenClass = ($count >= $visibleCount) ? ' class="hidden-category" style="display:none;"' : '';
                echo '<li' . $hiddenClass . '><a href="product?category_id=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                $count++;
              }
              if (count($categories) > $visibleCount) {
                echo '<li id="showMoreBtn"><a href="javascript:void(0);" onclick="showMoreCategories()">Show More</a></li>';
              }
            } else {
              echo '<li>No active categories found.</li>';
            }
          } catch (PDOException $e) {
            echo '<li>Error fetching categories.</li>';
          }
          ?>
        </ul>
        <script>
          function showMoreCategories() {
            const hidden = document.querySelectorAll('.hidden-category');
            hidden.forEach(el => el.style.display = 'flex');
            document.getElementById('showMoreBtn').style.display = 'none';
          }
        </script>
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Others</h4>
        <ul>
          <li><a href="privacy-policy">Privacy Policy</a></li>
          <li><a href="terms-and-conditions">Terms & Conditions</a></li>
          <li><a href="return-policy">Return Policy</a></li>
          <li><a href="desclaimer">Desclaimer</a></li>
          <li><a href="refund-policy">Refund Policy</a></li>
        </ul>
      </div>

      <div class="col-lg-3 col-md-3 footer-links text-center">
        <h4>Download Our App</h4>
        <div class="app-images mt-2">
          <img src="assets/img/qr.png" alt="QR Code" class="footer-app">
          <img src="assets/img/gs.png" class="mt-2 footer-app" alt="Google Store">
          <img src="assets/img/ps.png" class="mt-2 footer-app" alt="Play Store">
        </div>
      </div>

    </div>

    <div class="row justify-content-center mt-5">
      <div class="col-lg-6">
        <div class="newsletter-box text-center">
          <h3 class="mb-3">Subscribe to Our Newsletter</h3>
          <form id="newsletter-form" class="newsletter-form">
            <div class="newsletter-input-group">
              <input type="email" id="newsletter-email" class="form-control" placeholder="Enter your email address" required>
              <button type="submit" class="btn btn-primary newsletter-submit-btn" id="subscribeBtn">
                <span>Subscribe</span> <i class="bi bi-send ms-2"></i>
              </button>
            </div>
            <small id="emailError" style="color:red; display:none; margin-top:5px; text-align: left; padding-left: 15px;">
              Please enter a valid email address
            </small>
          </form>

          <!-- Message Display Area -->
          <div id="newsletter-message" class="mt-3" style="display: none;"></div>
        </div>
      </div>
    </div>

  </div>



  <script>
    document.getElementById('newsletter-form').addEventListener('submit', function (e) {
      e.preventDefault();

      const emailInput = document.getElementById('newsletter-email');
      const errorMsg = document.getElementById('emailError');
      const messageDiv = document.getElementById('newsletter-message');
      const submitBtn = document.getElementById('subscribeBtn');

      const email = emailInput.value.trim();
      emailInput.value = email;

      // Industry-standard email validation regex
      const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

      if (email === '') {
        errorMsg.style.display = 'block';
        errorMsg.innerText = 'Please enter your email address';
        emailInput.focus();
        return;
      }

      if (!emailPattern.test(email)) {
        errorMsg.style.display = 'block';
        errorMsg.innerText = 'Please enter a valid email (e.g., name@gmail.com)';
        emailInput.focus();
        return;
      }

      errorMsg.style.display = 'none';

      // Disable button and show loading
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Subscribing...';
      messageDiv.style.display = 'none';

      // Send to server
      fetch('inc/subscribe_newsletter', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'email=' + encodeURIComponent(email)
      })
        .then(response => response.json())
        .then(data => {
          // Re-enable button
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'Subscribe <i class="bi bi-send ms-2"></i>';

          // Show message
          messageDiv.style.display = 'block';

          if (data.status === 'success') {
            // Success - green message
            messageDiv.className = 'alert alert-success mt-3';
            messageDiv.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>' + data.message;
            emailInput.value = ''; // Clear input

            // Auto hide after 5 seconds
            setTimeout(() => {
              messageDiv.style.display = 'none';
            }, 5000);
          } else {
            // Error - red message
            messageDiv.className = 'alert alert-danger mt-3';
            messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>' + data.message;
          }
        })
        .catch(error => {
          console.error('Error:', error);
          submitBtn.disabled = false;
          submitBtn.innerHTML = 'Subscribe <i class="bi bi-send ms-2"></i>';

          messageDiv.style.display = 'block';
          messageDiv.className = 'alert alert-danger mt-3';
          messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>Network error. Please try again.';
        });
    });
    // Add input event to clear error message
    document.getElementById('newsletter-email').addEventListener('input', function() {
      document.getElementById('emailError').style.display = 'none';
      document.getElementById('newsletter-message').style.display = 'none';
    });
  </script>


  <div class="container copyright text-center mt-4">
    <p>All Rights Reserved @ Amit Dairy & Sweets</p>
  </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<style>
  /* Newsletter Styles */
  .newsletter-box {
    background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 100%);
    padding: 30px;
    border-radius: 15px;
    border: 2px solid #d1a94a;
    box-shadow: 0 5px 15px rgba(209, 169, 74, 0.1);
  }

  .newsletter-box h3 {
    color: #333;
    font-weight: 600;
  }

  .newsletter-form {
    max-width: 500px;
    margin: 0 auto;
  }

  .newsletter-input-group {
    position: relative;
    display: flex;
    align-items: center;
    background: #fff;
    border-radius: 30px;
    padding: 5px;
    border: 2px solid #d1a94a;
    transition: all 0.3s ease;
  }

  .newsletter-input-group:focus-within {
    border-color: #b38f3c;
    box-shadow: 0 0 0 0.2rem rgba(209, 169, 74, 0.25);
  }

  #newsletter-form input {
    width: 100%;
    height: 44px;
    border: none !important;
    background: transparent !important;
    padding: 0 20px;
    font-size: 1rem;
    box-shadow: none !important;
    outline: none !important;
  }

  .newsletter-submit-btn {
    background: linear-gradient(135deg, #d1a94a 0%, #c19a3a 100%);
    border: none;
    padding: 10px 25px;
    border-radius: 25px;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(209, 169, 74, 0.3);
    white-space: nowrap;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .newsletter-submit-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #c19a3a 0%, #b08a2a 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(209, 169, 74, 0.4);
  }

  /* Responsive Newsletter */
  @media (max-width: 575.98px) {
    .newsletter-input-group {
      flex-direction: column;
      background: transparent;
      border: none;
      padding: 0;
      gap: 12px;
    }

    .newsletter-input-group:focus-within {
      box-shadow: none;
    }

    #newsletter-form input {
      background: #fff !important;
      border: 2px solid #d1a94a !important;
      border-radius: 25px;
      height: 50px;
      text-align: center;
    }

    .newsletter-submit-btn {
      width: 100%;
      height: 50px;
      border-radius: 25px;
    }
  }

  .subscribe-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
  }

  #newsletter-message {
    border-radius: 10px;
    padding: 12px;
    font-size: 0.95rem;
    animation: fadeIn 0.5s;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .alert-success {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
  }

  .alert-danger {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
  }

  /* Footer headings black only */
  .footer h4 {
    color: #000 !important;
  }

  /* Products section bottom gap */
  .product.section {
    margin-bottom: 1px;
    /* default zyada ho to kam karo */
  }

  /* Testimonials section top gap */
  .testimonials.section {
    margin-top: 1px;
    /* default zyada ho to kam karo */
  }


  /* Base social icon */
  .footer-about .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #fff;
    color: #333;
    font-size: 18px;
    transition: all 0.35s ease;
  }

  /* Instagram hover */
  .footer-about .social-links a.instagram:hover {
    background: radial-gradient(circle at 30% 107%,
        #fdf497 0%, #fdf497 5%,
        #fd5949 45%, #d6249f 60%, #285AEB 90%);
    color: #fff;
    transform: scale(1.12);
  }

  /* Facebook hover */
  .footer-about .social-links a.facebook:hover {
    background: #1877f2;
    color: #fff;
    transform: scale(1.12);
  }

  /* Twitter (X) hover */
  .footer-about .social-links a.twitter:hover {
    background: #000;
    color: #fff;
    transform: scale(1.12);
  }












  /* Footer UI Enhancements */
  .footer-about .footer-logo {
    width: 80px;
    margin-right: 10px;
    /* margin: 0 auto; */
  }

  .footer-about .footer-logo-text {
    font-weight: 600;
    font-size: 16px;
    display: block;
  }

  .footer-about .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #fff;
    color: #333;
    font-size: 18px;
    transition: all 0.3s ease;
  }

  .footer-about .social-links a:hover {
    background: #77f1fa;
    color: #fff;
    transform: scale(1.1);
  }

  .footer-links ul li a {
    transition: all 0.3s ease;
  }

  .footer-links ul li a:hover {
    color: #000;
    text-decoration: underline;
  }

  .footer-links h4 {
    font-weight: 700;
    margin-bottom: 15px;
  }

  /* Footer links base style */
  .footer-links ul li a {
    display: inline-block;
    color: #555;
    text-decoration: none;
    transition: all 0.3s ease;
    /* smooth animation */
    position: relative;
    text-decoration: none;
  }

  /* Hover effect: text lifts and color changes */
  .footer-links ul li a:hover {
    color: #000;
    /* text color on hover */
    transform: translateY(-4px);
    /* lifts 4px upwards */
    font-weight: 600;
    text-decoration: none;
    /* optional: make text slightly bolder */
  }

  /* .footer .app-images img {
    width: 100px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }

  .footer .app-images img:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
  } */

  /* Newsletter button hover */
  .subscribe-btn:hover {
    background: #28a745 !important;
    color: #fff !important;
    transition: all 0.3s ease;
  }

  /* Responsive tweaks */
  @media (max-width: 991px) {

    .footer-about,
    .footer-links.text-center {
      text-align: center !important;
    }

    .footer-about .social-links {
      justify-content: center !important;
    }
  }


  /* App Download */
  .app-download .store-buttons {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
  }

  .app-download img.qr {
    width: 100px;
    margin-bottom: 10px;
  }

  .app-download a img {
    width: 120px;
    height: auto;
  }
</style>
<?php
session_start();
require_once __DIR__ . '/inc/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>About - Amit Dairy & Sweets</title>

  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .gradient-overlay {
      position: absolute;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 45%;
      background: linear-gradient(to top, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.35) 40%, rgba(0, 0, 0, 0) 100%);
      z-index: 1;
      pointer-events: none;
    }

    .testimonial-img {
      width: 90px;
      border-radius: 50%;
      border: 4px solid #fff;
      margin-right: 15px;
    }

    .contact-info li {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: -20px;
      line-height: 1.4;
    }

    .contact-info li i {
      font-size: 18px;
      min-width: 22px;
      color: #8b6b2f;
    }

    .contact-info {
      padding-left: 0;
      margin-top: 15px;
    }

    .heritage .col-lg-6:first-child {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .breadcrumbs img {
  width: 100%;
  height: 520px;   /* yaha height control kar sakte ho */
  object-fit: cover;
}
.breadcrumbs h2 {
  font-size: 38px;     /* pehle ~28-32px hota hai */
  line-height: 1.3;
}

.breadcrumbs p {
  font-size: 18px;
}
@media (max-width: 768px) {
  .breadcrumbs h2 {
    font-size: 26px;
  }

  .breadcrumbs p {
    font-size: 16px;
  }
}

.breadcrumbs .hero-text {
  font-size: 18px;
  line-height: 1.7;
  color: #444;
  max-width: 520px;
}

@media (max-width: 768px) {
  .breadcrumbs .hero-text {
    font-size: 16px;
  }
}
.about-content {
  max-width: 800px;
  margin: auto;
}

.about-subtitle {
  font-size: 20px;
  font-weight: 600;
  letter-spacing: 1px;
  color: #d6b669;
  margin-bottom: 10px;
  text-transform: uppercase;
}



.about-title {
  font-size: 40px;
  font-weight: 700;
  margin-bottom: 20px;
  color: #222;
}

.about-text {
  font-size: 18px;
  line-height: 1.8;
  color: #555;
}

/* Responsive */
@media (max-width: 768px) {
  .about-title {
    font-size: 28px;
  }

  .about-text {
    font-size: 16px;
  }
}

.heritage-content h1 {
  font-size: 38px;
  font-weight: 700;
  margin-bottom: 20px;
  color: #222;
}

.heritage-text {
  font-size: 19px;       /* text bada kiya */
  line-height: 1.8;      /* readability improve */
  color: #555;
  max-width: 550px;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .heritage-content h1 {
    font-size: 28px;
  }

  .heritage-text {
    font-size: 16px;
  }
}
.heritage .heritage-text {
  font-size: 18px !important;   /* force bigger */
  line-height: 1.9 !important;
  color: #444;
  font-weight: 400;
}

.about-text, .heritage-text {
  font-size: 18px;
  line-height: 1.8;
  color: #555;
  font-family: "Open Sans", sans-serif;  /* Yeh important */
  font-weight: 400;
}


/* Dark style for info card in About Us page */
.about-info-card {
  background: linear-gradient(135deg, #fff, #fdf6e3);
  border-radius: 30px;
  padding: 50px 40px;
  box-shadow: 0 20px 50px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-info-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}

.about-info-card .info-list li {
  display: flex;
  align-items: flex-start;
  margin-bottom: 25px;
  font-size: 16px;
  color: #333;
}

.about-info-card .info-list li i {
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
}

.about-info-card .info-list li div {
  line-height: 1.7;
  color: #222;
}



/* Product section aur Testimonials ke beech gap kam karna */
section.product {
    margin-bottom: 40px; /* pehle 60px ya zyada ho sakta tha */
    padding-bottom: 0;   /* agar extra padding hai to remove */
}

#testimonials {
    margin-top: 20px;    /* pehle zyada ho sakta tha */
    padding-top: 20px;   /* agar extra padding hai to remove */
}

#testimonials .section-title-2 p {
    text-align: center;
    margin-top: 5px;   /* upar se gap kam */
    margin-bottom: 15px; /* neeche se gap kam */
    font-size: 16px;    /* agar chahiye to size adjust */
    color: #444;        /* optional color */
}
  </style>
</head>

<body class="index-page">

  <?php
  include('inc/header.php');
  include_once('inc/contact_data.php');
  ?>

  <?php
  // Banner Logic
  $aboutImage = '';
  try {
    $stmt = $conn->prepare("SELECT image FROM banners WHERE page_name = ?");
    $stmt->execute(['about']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['image'])) {
      $aboutImage = $row['image'];
    }
  } catch (PDOException $e) {
  }

  $heroBanner = !empty($aboutImage)
    ? $base_url . "storage/" . $aboutImage
    : $base_url . "assets/img/bread.png";
  ?>

  <main class="main">

    <!-- Section 1: Breadcrumbs -->
    <section class="breadcrumbs" style="background-color: #D6B66933; padding: 0;">
      <div class="row align-items-center">
        <div class="col-lg-7 text-center">
          <img src="<?= htmlspecialchars($heroBanner) ?>" alt="Banner" class="img-fluid">
        </div>
        <div class="col-lg-5 text-center text-lg-start">
          <h2 class="fw-bold mb-3">Preserving Sweet Traditions: The Story of Amit Dairy & Sweets</h2>
<p class="mb-4 hero-text">
  Amit Dairy & Sweets brings you fresh, pure and premium-quality dairy products, 
  crafted with care and a commitment to excellence. 
  Experience the richness of authentic taste in every bite.
</p>        </div>
      </div>
    </section>

    <!-- Section 2: Welcome/About (REPLACED FROM ORIGINAL) -->
    <section class="about2 section">
      <div class="container text-center">
        <h3  class="about-subtitle">About Amit Dairy & Sweets</h3>
        <h1>Welcome to Amit Dairy & Sweets</h1>
       <p class="about-text">
Amit Dairy & Sweets is dedicated to delivering fresh, pure and high-quality dairy products along with a wide range of traditional sweets...
</p>
        <div class="container d-flex justify-content-center align-items-center">
          <img src="assets/img/about/about1.png" alt="About" class="img-fluid">
        </div>
      </div>
    </section>


    <!-- Section 3: Heritage (REPLACED FROM ORIGINAL) -->
    <section class="heritage section">
      <div class="container justify-content-center">
        <div class="row">
          <div class="col-lg-6">
            <div class="heritage-content">
              <h3  class="about-subtitle">Our Heritage & Values</h3>
              <h1>Rooted in Tradition, Guided by Values</h1>
          <p class="heritage-text">
  Amit Dairy & Sweets is committed to offering fresh, pure and premium-quality dairy products along with
  a wide variety of traditional sweets...
</p>
            </div>
          </div>
          <div class="col-lg-6">
            <img src="assets/img/about/about2.png" alt="Heritage" class="img-fluid">
          </div>
        </div>
      </div>
    </section>

    <!-- Section 4: What We Offers (Categories) -->
    <?php
    $stmt = $conn->prepare("SELECT c.id, c.title, c.category_image, COUNT(p.id) AS total_products FROM categories c LEFT JOIN products p ON p.category_id = c.id AND p.status = 1 WHERE c.status = 1 GROUP BY c.id");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <section class="product section mt-3">
      <div class="section-title-3 text-center">
       <h3 class="about-subtitle" style="font-size: 24px; letter-spacing: 1px; font-weight: 600;">OUR PRODUCTS</h3>
        <h1>What We Offers</h1>
      </div>
      <div class="container mt-5">
        <div class="row gx-0 gy-0">
          <?php foreach ($categories as $category):
            $catImg = !empty($category['category_image']) ? $base_url . "storage/" . $category['category_image'] : $base_url . "assets/img/no-image.png";
            ?>
            <div class="col-lg-4">
              <div class="container">
                <div class="card product-card text-center text-white overflow-hidden">
                  <div class="position-relative h-100">
                    <img src="<?= htmlspecialchars($catImg) ?>" class="card-img"
                      alt="<?= htmlspecialchars($category['title']) ?>">
                    <div class="gradient-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                    <div class="card-content position-absolute bottom-0 start-0 w-100 p-4">
                      <h5 class="card-title">
                        <?= htmlspecialchars($category['title']) ?> (
                        <?= $category['total_products'] ?> Products)
                      </h5>
                      <a href="product?category_id=<?= urlencode($category['id']) ?>"
                        class="btn btn-outline-light mt-1">View Products</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Section 5: Testimonials (FIXED SLIDER) -->
    <?php
    $stmt = $conn->query("SELECT customer_name AS name, customer_image AS image, rating, testimonial AS comment FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <section id="testimonials" class="testimonials section">
      <div class="container section-title-2">
        <h2 style="text-align: center; color: #d6b669; font-weight: 700; margin-bottom: 30px;">Testimonials</h2>
         <p style="text-align: center;">Hear from our happy customers and their experiences</p>
      </div><!-- End Section Title -->
      <div class="container">
        <div class="swiper init-swiper">
          <!-- ✅ Fixed Swiper Config exactly like index.php -->
          <script type="application/json" class="swiper-config">
          {
            "loop": true, "speed": 600, "autoplay": { "delay": 5000 },
            "slidesPerView": 1, "spaceBetween": 30,
            "pagination": { "el": ".swiper-pagination", "type": "bullets", "clickable": true },
            "breakpoints": {
              "768": { "slidesPerView": 2 },
              "1200": { "slidesPerView": 3 }
            }
          }
          </script>
          <div class="swiper-wrapper">
            <?php foreach ($testimonials as $testimonial):
              $testImg = !empty($testimonial['image']) ? $base_url . "storage/" . $testimonial['image'] : $base_url . "assets/img/no-image.png";
              ?>
              <div class="swiper-slide">
                <div class="testimonial-item">
                  <p><span>
                      <?= htmlspecialchars($testimonial['comment']) ?>
                    </span></p>
                  <div class="d-flex align-items-center">
                    <img src="<?= htmlspecialchars($testImg) ?>" class="testimonial-img" alt="User">
                    <div>
                      <h3>
                        <?= htmlspecialchars($testimonial['name']) ?>
                      </h3>
                      <div class="stars d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <h5 class="mb-0">
                          <?= number_format($testimonial['rating'], 1) ?>
                        </h5>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>

    <!-- Section 6: Contact Section (REPLACED FROM ORIGINAL) -->
    <!-- Section 6: Contact Section (Improved Design) -->
    <section class="contact section bg-light py-5">
        <div class="container">
    <div class="row g-4">

      <!-- Left Info Card -->
      <div class="col-lg-6">
        <div class="info-card modern-card p-5">
          <h4 class="fw-bold mb-4">Get in Touch with Amit Dairy & Sweets</h4>
          <p class="text-muted mb-5" style="line-height:1.8;">
           At Amit Dairy & Sweets, we take pride in delivering fresh, pure, and premium-quality dairy products along with a wide variety of traditional sweets. Our dedication to quality and authentic taste ensures every bite is a delightful experience.
          </p>
          <ul class="list-unstyled info-list mb-0">
            <li>
              <i class="bi bi-house"></i>
              <div>
                <strong>Address:</strong><br> G-29A, street no.10 shiv ram park nangloi Delhi
              </div>
            </li>
            <li>
              <i class="bi bi-telephone-fill"></i>
              <div><strong>Phone:</strong><br> +91 9898989898</div>
            </li>
            <li>
              <i class="bi bi-envelope-fill"></i>
              <div><strong>Email:</strong><br> amit-dairy@gmail.com</div>
            </li>
          </ul>
        </div>
      </div>

          <!-- Right Column: Contact Form Card -->
          <div class="col-lg-6">
            <div class="contact-card p-5 rounded shadow-sm h-100" style="background:#fff;">
              <h4 class="mb-4" style="color:black;">Send Us a Message</h4>
              <form id="contactForm">
                  <div class="mb-3">
                       <label for="name" class="form-label">Name</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required
                    oninput="clearError('nameErr'); formatName(this)">
                  <div id="nameErr" class="text-danger small mt-1"></div>
                </div>
                <div class="mb-3">
                   <label for="email" class="form-label">Email</label>
                  <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required
                    oninput="clearError('emailErr');">
                  <div id="emailErr" class="text-danger small mt-1"></div>
                </div>

               
                <div class="mb-3">
                  <label for="message" class="form-label">Message</label>
                  <textarea class="form-control" id="message" rows="5" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Message</button>
              </form>
            </div>
          </div>

        </div>
      </div>

      <style>







        @media(max-width:576px) {
  .info-card, .form-card {
    padding: 25px;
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
        .info-list li {
  display: flex;
  align-items: flex-start;
  margin-bottom: 25px; /* adjust for spacing */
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
        .info-card, .form-card {
  background: #fff;
  border-radius: 26px;
  padding: 40px;
  box-shadow: 0 25px 70px rgba(0,0,0,0.08);
  height: 100%;
}

.modern-card {
  background: linear-gradient(135deg, #fff, #fdf6e3);
  border-radius: 30px;
  padding: 50px 40px;
  box-shadow: 0 20px 50px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.modern-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 30px 60px rgba(0,0,0,0.15);
}
        .contact-card {
          border: none;
          transition: all 0.3s ease;
        }

        .contact-card:hover {
          transform: translateY(-5px);
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .contact-info li {
          display: flex;
          align-items: flex-start;
          gap: 15px;
          font-size: 16px;
          margin-bottom: 20px;
          color: #333;
        }

        .contact-info li i {
          font-size: 22px;
          color: #5a4b2b; 
          min-width: 28px;
          text-align: center;
          margin-top: 3px;
          /* align with text */
        }

        .contact-info li div {
          line-height: 1.4;
        }

        .contact-card h2,
        .contact-card h4 {
          font-weight: 700;
        }

        .contact-card .form-control {
          border-radius: 8px;
          border: 1px solid #ccc;
          padding: 10px 15px;
        }

        .contact-card button.btn {
          background-color: #d6b669;
          border-color: #d6b669;
          font-weight: 600;
          padding: 10px;
          border-radius: 6px;
        }

        .contact-card button.btn:hover {
          background-color: #bfa14f;
          border-color: #bfa14f;
        }

        @media (max-width: 991px) {
          .contact-card {
            text-align: center;
          }

          .contact-info li {
            flex-direction: column;
            align-items: center;
          }

          .contact-info li div {
            text-align: center;
          }

          .contact-info li i {
            margin-top: 0;
          }
        }
      </style>

      <script>
        document.getElementById('contactForm').addEventListener('submit', function (e) {
          e.preventDefault();
          Swal.fire({
            icon: 'success',
            title: 'Message Sent!',
            text: 'Thank you for contacting us. We will get back to you soon.'
          });
          this.reset();
        });
      </script>



<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault(); // stop actual form submission

        // Get input values
        let name = document.getElementById('name').value.trim();
        let email = document.getElementById('email').value.trim();
        let message = document.getElementById('message').value.trim();

        // Name validation: letters + spaces only
        const nameRegex = /^[A-Za-z]+(?: [A-Za-z]+)*$/;
     

        // Capitalize first letter of each word
        name = name.replace(/\b\w/g, char => char.toUpperCase());
        document.getElementById('name').value = name;

        // Email validation
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
       
        }

        // Message validation
        if(message.length < 5) {
            Swal.fire({
                icon: 'error',
                title: 'Message too short',
                text: 'Message should be at least 5 characters.'
            });
            return;
        }

        // ✅ All validation passed
        Swal.fire({
            icon: 'success',
            title: 'Message Sent!',
            text: 'Thank you for contacting us. We will get back to you soon.'
        });

        // Reset form
        contactForm.reset();
    });

</script>\
    </section>



    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const swiperEl = document.querySelector('.init-swiper');
        if (swiperEl) {
          const config = JSON.parse(swiperEl.querySelector('.swiper-config').textContent);
          new Swiper(swiperEl, config);
        }
      });
    </script>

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
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      const phoneRegex = /^[6-9]\d{9}$/;

      if (!nameRegex.test(name)) {
        document.getElementById('nameErr').innerText = "Name should contain only letters and spaces.";
        valid = false;
      }

      if (!emailRegex.test(email)) {
        document.getElementById('emailErr').innerText = "Please enter a valid email address.";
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








  </main>

  <?php include('inc/footer.php'); ?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>
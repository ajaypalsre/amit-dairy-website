<?php
session_start();
require_once __DIR__ . '/inc/config.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Home - Amit Dairy & Sweets</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Favicons -->
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/img/logo.webp" rel="apple-touch-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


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
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">


</head>

<body class="index-page">


  <?php include('inc/header.php');
  include_once('inc/contact_data.php');
  ?>
  <?php

  $stmt = $conn->prepare("
    SELECT 
        c.id, 
        c. name as title, 
        c.category_image, 
        COUNT(p.id) AS total_products
    FROM 
        categories c
    LEFT JOIN 
        products p ON p.category_id = c.id AND p.status = 1
    WHERE 
        c.status = 1
    GROUP BY 
        c.id
");
  $stmt->execute();
  $categories = $stmt->fetchAll();

  ?>




  <main class="main">


    <!-- Pincode Ticker -->
    <!-- <div class="pincode-ticker-container">
      <div class="ticker-label">
        Available Locations:
      </div>
      <div class="ticker-wrap">
        <div class="ticker" id="pincodeTicker">
          <?php
          try {
            // Fetch all active addresses from pincodes table
            $stmt = $conn->query("SELECT address FROM pincodes WHERE status = 'active'");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)) {
              echo '<span class="pincode-item">No addresses available at the moment</span>';
            } else {
              // Loop through addresses twice for seamless ticker
              foreach ($rows as $row) {
                echo '<span class="pincode-item">' . htmlspecialchars($row['address']) . '</span>';
              }
              foreach ($rows as $row) {
                echo '<span class="pincode-item">' . htmlspecialchars($row['address']) . '</span>';
              }
            }
          } catch (PDOException $e) {
            error_log("Address fetch failed: " . $e->getMessage());
            echo '<span class="error-message">Error loading addresses. Please try again later.</span>';
          }
          ?>
        </div>


      </div>
    </div> -->


    <style>
      /* About Section adjustments */
      #about .content {
        position: relative;
        top: -20px;
        /* Text and button ko 20px upar shift kar diya */
      }

      /* Optional: agar button thoda aur upar chahiye */
      #about .read-more {
        margin-top: 15px;
        /* Default margin se thoda kam karke upar laaye */
      }




      /* Pincode Ticker Styles */
      .pincode-ticker-container {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background-color: rgba(214, 181, 105, 0.5);
        border-top: 1px solid #dee2e6;
        padding: 20px 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
      }

      .ticker-label {
        padding: 0 15px;
        font-weight: bold;
        color: #000;
        white-space: nowrap;
        background-color: #e9ecef;
        height: 100%;
        display: flex;
        align-items: center;
        border-right: 1px solid #dee2e6;
      }

      .ticker-wrap {
        overflow: hidden;
        flex-grow: 1;
        height: 24px;
        position: relative;
      }

      .ticker {
        display: inline-block;
        white-space: nowrap;
        position: absolute;
        padding-right: 100%;
        will-change: transform;
      }

      .ticker:hover {
        animation-play-state: paused;
      }

      /* Individual pincode items */
      .pincode-item {
        display: inline-block;
        margin: 0 15px;
        color: rgb(0, 0, 0);
        font-weight: 500;
      }

      /* Responsive adjustments */
      @media (max-width: 768px) {
        .pincode-ticker-container {
          flex-direction: column;
          padding: 5px 0;
        }

        .ticker-label {
          padding: 5px 10px;
          border-right: none;
          border-bottom: 1px solid #dee2e6;
          width: 100%;
          justify-content: center;
        }

        .ticker-wrap {
          width: 100%;
        }
      }
    </style>


    <?php
    $heroImage = '';

    try {
      $stmt = $conn->prepare("SELECT image FROM banners WHERE page_name = ?");
      $stmt->execute(['home']);
      $row = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($row && !empty($row['image']) && file_exists("storage/" . $row['image'])) {
        $heroImage = $row['image'];
      }
    } catch (PDOException $e) {
      // echo "Error: " . $e->getMessage(); // optional for debugging
    }
    ?>
    <style>
      #hero {
        position: relative;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 88vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 60px 20px;
      }

      #hero .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
      }

      .hero-content {
        position: relative;
        z-index: 2;
        color: #fff;
        max-width: 800px;
        margin: 0 auto;
      }

      @media (max-width: 768px) {
        #hero {
          min-height: 50vh;
          padding: 30px 15px;
        }

        .hero-content h1 {
          font-size: 1.8rem;
        }

        .hero-content p {
          font-size: 1rem;
        }
      }


      .team-carousel {
        position: relative;
      }

      /* Common arrow style */
      .team-nav-prev,
      .team-nav-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        width: 45px;
        height: 45px;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
      }

      /* Left arrow */
      .team-nav-prev {
        left: 10px;
      }

      /* Right arrow */
      .team-nav-next {
        right: 10px;
      }

      /* Hover effect */
      .team-nav-prev:hover,
      .team-nav-next:hover {
        background: #000;
        transform: translateY(-50%) scale(1.1);
      }

      .team-nav-prev i,
      .team-nav-next i {
        font-size: 22px;
      }

      .gradient-overlay {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 45%;
        background: linear-gradient(to top,
            rgba(0, 0, 0, 0.65) 0%,
            rgba(0, 0, 0, 0.35) 40%,
            rgba(0, 0, 0, 0) 100%);
        z-index: 1;
        pointer-events: none;
      }

      .sweet-card h5,
      .sweet-card .price-text,
      .sweet-card .d-flex {
        margin-top: 25px;


      }

      /* Sweet Card Height Adjustment */
      .sweet-card {
        height: 470px;
        /* default se chhota value, adjust kar sakte ho */
        padding: 10px;
        /* optional: thoda padding kam */
      }

      .sweet-card .sweet-img {
        height: 150px;
        /* image ka height thoda kam */
        object-fit: cover;
        /* image properly fit ho jaye */
      }

      /* Best Seller Sweet Card Image Adjustment */
      .sweet-card .sweet-img {
        margin-top: 15px;
        /* jitna niche chahiye adjust karo, e.g., 10px ya 15px */
      }

      /* Gap kam karne ke liye */
      #team {
        padding-bottom: 20px;
        /* pehle zyada ho sakta tha */
      }

      #testimonials {
        padding-top: 20px;
        /* pehle zyada ho sakta tha */
      }

      /* Agar section-title ki bhi margin hai to */
      #team .section-title,
      #testimonials .section-title-2 {
        margin-bottom: 40px;
        /* ya jitna gap chahiye utna */
        margin-top: 10px;
        /* optional */
      }
    </style>
    <?php
    $heroPath = !empty($heroImage)
      ? $base_url . "storage/" . $heroImage
      : $base_url . "assets/img/cat-banner.png";
    ?>

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background"
      style="background-image: url('storage/<?= htmlspecialchars($heroImage ?: 'assets/img/cat-banner.png') ?>');">
      <div class="overlay"></div>
      <div class="container hero-content" data-aos="fade-up">
      </div>
    </section>
    <section class="product section">
      <div class="section-title">
        <span class="line"></span>
        <h2>Our Featured Categories</h2>
        <span class="line"></span>
      </div>
      <div class="container">
        <div class="row gx-0 gy-0">
          <?php foreach ($categories as $category): ?>
            <div class="col-lg-4">
              <div class="container">
                <div class="card product-card text-center text-white overflow-hidden">
                  <div class="position-relative h-100">
                    <!-- Category Image -->
                    <?php
                    $catImg = !empty($category['category_image'])
                      ? $base_url . "storage/" . $category['category_image']
                      : $base_url . "assets/img/no-image.png";
                    ?>

                    <img src="<?= htmlspecialchars($catImg) ?>" class="card-img" class="card-img"
                      alt="<?= htmlspecialchars($category['title']) ?>">

                    <!-- Gradient Overlay -->
                    <div class="gradient-overlay position-absolute top-0 start-0 w-100 h-100"></div>

                    <!-- Content -->
                    <div class="card-content position-absolute bottom-0 start-0 w-100 p-4">
                      <h5 class="card-title">
                        <?= htmlspecialchars($category['title']) ?> (<?= $category['total_products'] ?> Products)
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
    <div class="view-more-btn text-center mt-2 mb-2">
      <a href="category" class="view-more"><span>View All Categories</span><i class="bi bi-arrow-right"></i></a>
    </div>

    <style>
      /* View More Button */
      .view-more-btn .view-more {
        background-color: #D6B669;
        color: white;
        padding: 10px 25px;
        border-radius: 5px;
        margin-top: 50px;
        /* Reduced gap from above */
        margin-bottom: -10px;
        /* Reduced gap below */
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
      }

      .view-more-btn .view-more:hover {
        background-color: #c1a65a;
        text-decoration: none;
      }

      /* Section Title spacing */
      .section-title {
        margin-top: 10px;
        /* Reduced top margin */
        margin-bottom: 20px;
        /* Reduced bottom margin */
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
      }

      .section-title h2 {
        font-size: 24px;
        margin: 0;
      }

      .section-title .line {
        flex: 1;
        height: 1px;
        background-color: #D6B669;
      }

      #hero {
        position: relative;
        min-height: 88vh;
        overflow: hidden;
      }

      .hero-img {
        position: absolute;
        width: 100%;
        height: 100%;
        object-fit: cover;
        top: 0;
        left: 0;
        z-index: 0;
      }

      #hero .overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
      }

      .hero-content {
        position: relative;
        z-index: 2;
      }

      /* Product section aur Testimonials ke beech gap kam karna */
      section.product {
        margin-bottom: 30px;
        /* pehle 60px ya zyada ho sakta tha */
        padding-bottom: 0;
        /* agar extra padding hai to remove */
      }

      #testimonials {
        margin-top: 20px;
        /* pehle zyada ho sakta tha */
        padding-top: 20px;
        /* agar extra padding hai to remove */
      }

      /* ✅ Pincode Check Styles */
      .pincode-check-container {
        background: #fdfaf0;
        border: 1px solid #d1a94a66;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
      }

      .pincode-input-group {
        display: flex;
        gap: 10px;
        margin-bottom: 8px;
      }

      .pincode-input {
        flex: 1;
        border: 1px solid #d1a94a;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 14px;
        outline: none;
      }

      .pincode-input:focus {
        box-shadow: 0 0 0 2px rgba(209, 169, 74, 0.2);
      }

      .btn-check-pincode {
        background: #d1a94a;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
      }

      .btn-check-pincode:hover {
        background: #b08a2a;
      }

      .pincode-status {
        font-size: 13px;
        margin-top: 5px;
        display: none;
      }

      .pincode-status.success {
        color: #198754;
        display: block;
      }

      .pincode-status.error {
        color: #dc3545;
        display: block;
      }
    </style>


    <!-- Team Section -->
    <section id="team" class="team section">

      <!-- Section Title -->
      <div class="section-title">
        <span class="line"></span>
        <h2>Our Best Seller Sweets</h2>
        <span class="line"></span>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- ✅ Persistent Pincode Delivery Availability Check -->
        <div class="pincode-check-container shadow-sm mb-5">
          <label class="form-label fw-bold mb-2 small text-muted text-center d-block">Check Delivery
            Availability</label>
          <div class="pincode-input-group">
            <input type="text" class="pincode-input text-center" id="deliveryPincode" placeholder="Enter Pincode"
              maxlength="6" value="<?= $_SESSION['delivery_pincode'] ?? '' ?>">
            <button type="button" class="btn-check-pincode" id="checkPincodeBtn">Check</button>
          </div>
          <div id="pincodeStatusMsg"
            class="pincode-status text-center <?= isset($_SESSION['delivery_pincode']) ? 'success' : '' ?>">
            <?php if (isset($_SESSION['delivery_pincode'])): ?>
              <i class="bi bi-check-circle-fill me-1"></i>Delivery available to <?= $_SESSION['delivery_pincode'] ?>
            <?php endif; ?>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12 team-carousel-wrap">

            <!-- SINGLE SWIPER START -->
            <div class="team-carousel swiper init-swiper">

              <!-- Swiper Config -->
              <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 800,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": 1,
            "spaceBetween": 20,
            "navigation": {
              "nextEl": ".team-nav-next",
              "prevEl": ".team-nav-prev"
            },
            "breakpoints": {
              "576": {
                "slidesPerView": 2,
                "spaceBetween": 20
              },
              "992": {
                "slidesPerView": 2.5,
                "spaceBetween": 10
              }
            }
          }
          </script>

              <!-- Navigation Arrows -->
              <div class="team-nav-prev">
                <i class="bi bi-chevron-left"></i>
              </div>
              <div class="team-nav-next">
                <i class="bi bi-chevron-right"></i>
              </div>

              <!-- Slides -->
              <div class="swiper-wrapper mt-1">

                <?php
                $isPincodeVerified = isset($_SESSION['delivery_pincode']) ? 'true' : 'false';
                $verifiedPincode = $_SESSION['delivery_pincode'] ?? '';
                ?>
                <script>
                  window.isPincodeVerified = <?= $isPincodeVerified ?>;
                  window.verifiedPincode = "<?= $verifiedPincode ?>";
                </script>

                <?php
                $stmt = $conn->prepare("SELECT * FROM products WHERE best_seller = 1 AND status = 1 ORDER BY id DESC");
                $stmt->execute();
                $bestSellers = $stmt->fetchAll();
                ?>

                <?php foreach ($bestSellers as $product): ?>
                  <div class="swiper-slide">
                    <div class="sweet-card text-center p-2">

                      <!-- Badge -->
                      <div class="text-dark mt-3">
                        <span class="title">✨ Best Seller</span>
                      </div>

                      <!-- Image -->
                      <?php
                      $productImg = !empty($product['product_image'])
                        ? $base_url . "storage/" . $product['product_image']
                        : $base_url . "assets/img/no-image.png";
                      ?>

                      <img src="<?= htmlspecialchars($productImg) ?>" class="sweet-img mb-3"
                        alt="<?= htmlspecialchars($product['name']) ?>">

                      <!-- Title & Price -->
                      <h5 class="mb-2"><?= htmlspecialchars($product['name']) ?></h5>
                      <p class="price-text">
                        ₹ <?= htmlspecialchars($product['discount_price']) ?> /
                        <?= htmlspecialchars($product['weight']); ?>-g
                      </p>

                      <!-- Tags -->
                      <!-- <div class="d-flex justify-content-center gap-3 mb-3">
                        <div class="feature-box">
                          .✨Amit-Dairy <?= htmlspecialchars($product['tags']) ?>
                        </div>
                      </div> -->

                      <!-- Buttons -->
                      <div class="d-flex justify-content-center gap-9">
                        <button class="btn btn-outline-dark px-4 rounded-3 add-to-cart-btn"
                          data-product-id="<?= $product['id']; ?>" data-category-id="<?= $product['category_id']; ?>">
                          Add to Cart
                        </button>

                        <!-- <button class="btn btn-outline-dark px-4 rounded-3 buy-now-btn"
                          data-product-id="<?= $product['id']; ?>" data-category-id="<?= $product['category_id']; ?>">
                          Buy Now
                        </button> -->
                      </div>

                    </div>
                  </div>
                <?php endforeach; ?>

              </div>
            </div>
            <!-- SINGLE SWIPER END -->

          </div>
        </div>
      </div>

    </section>
    <!-- /Team Section -->


    <section class="cta section py-5">
      <div class="container d-flex justify-content-center align-items-center">
        <img src="assets/img/cta-banner.png" alt="CTA Banner" class="img-fluid">
      </div>
    </section>


    <section class="feature section">
      <div class="section-title">
        <span class="line"></span>
        <h2>Our Sweet Gift Boxes Collection</h2>
        <span class="line"></span>
      </div>
      <div class="container justify-content-center">
        <div class="row">
          <div class="col-lg-4">
            <img src="assets/img/feature/1.png" alt="">
            <div class="fea-content text-center">
              <h2>Dry Fruit Gift Box</h2>
              <p>"Experience the richness of nature with our carefully curated Dry Fruit Gift Box, offering a healthy
                and delicious treat for your family and friends on every special occasion."</p>
              <!-- <button class="btn btn-outline-dark px-5 rounded-3">View Collection</button> -->
            </div>
          </div>
          <div class="col-lg-4">
            <img src="assets/img/feature/2.png" alt="">
            <div class="fea-content text-center">
              <h2>Wedding Sweets Gift Boxes</h2>
              <p>"Delight your guests with our luxurious Wedding Sweets Gift Boxes, featuring a selection of traditional
                and modern sweets crafted with love."</p>
              <!-- <button class="btn btn-outline-dark px-5 rounded-3">View Collection</button> -->
            </div>
          </div>
          <div class="col-lg-4">
            <img src="assets/img/feature/3.png" alt="">
            <div class="fea-content text-center">
              <h2>Corporate Sweets Gift Boxes</h2>
              <p>"Impress your clients and colleagues with our premium Corporate Sweets Gift Boxes, thoughtfully curated
                to convey appreciation and goodwill."</p>
              <!-- <button class="btn btn-outline-dark px-5 rounded-3">View Collection</button> -->
            </div>
          </div>
        </div>
      </div>

    </section>


    <section class="stats section">
      <div class="container">
        <div class="row text-center">
          <div class="col-lg-3 d-flex flex-column align-items-center justify-content-center">
            <img src="assets/img/icon/1.png" alt="">
            <div class="stat-content">
              <h2>Trusted By Indians</h2>
              <p>Loved by 5 Lac + Customers</p>
            </div>
          </div>
          <div class="col-lg-3 d-flex flex-column align-items-center justify-content-center">
            <img src="assets/img/icon/2.png" alt="">
            <div class="stat-content">
              <h2>Trusted By Indians</h2>
              <p>Every Piece is made with love</p>
            </div>
          </div>
          <div class="col-lg-3 d-flex flex-column align-items-center justify-content-center">
            <img src="assets/img/icon/3.png" alt="">
            <div class="stat-content">
              <h2>Ships In 1-2 Days</h2>
              <p>Every Piece is made with love</p>
            </div>
          </div>
          <div class="col-lg-3 d-flex flex-column align-items-center justify-content-center">
            <img src="assets/img/icon/4.png" alt="">
            <div class="stat-content">
              <h2>No Preservations</h2>
              <p>Pure test, Natural fresh</p>
            </div>
          </div>
        </div>
      </div>
    </section>


    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">



          <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">
                    <img src="assets/img/about/2.png" class="img-fluid" alt="">
                  </div>
                  <div class="col-lg-12">
                    <img src="assets/img/about/3.png" class="img-fluid" alt="">
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">
                    <img src="assets/img/about/3.png" class="img-fluid" alt="">
                  </div>
                  <div class="col-lg-12">
                    <img src="assets/img/about/2.png" class="img-fluid" alt="">
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p class="who-we-are">About Our Traditional Sweets</p>
            <h3>Our Story</h3>
            <p class="para">
              Amit Dairy & Sweets has been serving fresh, pure and delicious dairy products for years.
              We take pride in offering premium-quality milk, paneer, ghee and a wide range of traditional
              Indian sweets made with authentic ingredients. Our commitment to purity and great taste
              ensures that every product reflects our dedication to freshness and customer satisfaction.
              Whether it's everyday dairy needs or special occasion sweets, Amit Dairy & Sweets always
              delivers unmatched quality with a touch of tradition.
            </p>


            <a href="about" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a>
          </div>

        </div>

      </div>
    </section><!-- /About Section -->

    <section class="specialties-section">
      <div class="container">

        <!-- Background Wrapper with Text -->
        <div class="specialties-wrapper">
          <div class="specialties-text">
            <div class="vertical-line"></div>
            <div class="text-content">
              <h2><span class="leaf-icon">🍁</span> Our Specialties</h2>
              <p>
                Amit Dairy & Sweets is committed to delivering fresh, pure and authentic dairy products every day.
                From high-quality milk to traditionally crafted sweets, we ensure unmatched taste and trust in every
                bite.
              </p>

            </div>
          </div>
        </div>

        <!-- Cards Overflowing the Wrapper -->
        <?php
        // Assuming $conn is your PDO connection
        
        $sql = "SELECT * FROM products WHERE specialities = 1 AND status = 1 LIMIT 2";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $specialProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="specialties-cards">
          <?php foreach ($specialProducts as $product): ?>
            <div class="card">
              <?php
              $specialImg = !empty($product['product_image'])
                ? $base_url . "storage/" . $product['product_image']
                : $base_url . "assets/img/no-image.png";
              ?>

              <img src="<?= htmlspecialchars($specialImg) ?>" style="width:225px; height:225px; object-fit:cover;"
                alt="<?php echo htmlspecialchars($product['name']); ?>">
              <div class="card-overlay">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>₹ <?php echo number_format($product['discount_price'], 2); ?> /
                  <?php echo htmlspecialchars($product['weight']); ?>
                </p>
                <a href="javascript:void(0);" class="btn btn-outline-light mt-1 add-to-cart-btn"
                  data-product-id="<?php echo $product['id']; ?>"
                  data-category-id="<?php echo $product['category_id']; ?>">
                  Add to Cart
                </a>

              </div>
            </div>
          <?php endforeach; ?>
        </div>


      </div>
    </section>
    <?php
    $stmt = $conn->query("SELECT customer_name AS name, customer_image AS image, rating, testimonial AS comment FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>



    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title-2" data-aos="fade-up">
        <h2 style="text-align: center; color: #D6B669;">Testimonials</h2>
        <p style="text-align: center;">Hear from our happy customers and their experiences</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
{
  "loop": true,
  "speed": 600,
  "autoplay": {
    "delay": 5000
  },
  "slidesPerView": 1,
  "spaceBetween": 30,
  "pagination": {
    "el": ".swiper-pagination",
    "type": "bullets",
    "clickable": true
  },
  "breakpoints": {
    "768": {
      "slidesPerView": 2
    },
    "1200": {
      "slidesPerView": 3
    }
  }
}
</script>

          <div class="swiper-wrapper">

            <?php foreach ($testimonials as $testimonial): ?>
              <div class="swiper-slide">
                <div class="testimonial-item">
                  <p>
                    <span><?= htmlspecialchars($testimonial['comment']) ?></span>
                  </p>
                  <div class="d-flex align-items-center">
                    <!-- Image -->
                    <?php
                    $testimonialImg = !empty($testimonial['image'])
                      ? $base_url . "storage/" . $testimonial['image']
                      : $base_url . "assets/img/no-image.png";
                    ?>

                    <img src="<?= htmlspecialchars($testimonialImg) ?>" class="testimonial-img" class="testimonial-img"
                      alt="<?= htmlspecialchars($testimonial['name']) ?>">

                    <!-- Name and rating -->
                    <div>
                      <h3><?= htmlspecialchars($testimonial['name']) ?></h3>
                      <div class="stars d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <h5 class="mb-0"><?= number_format($testimonial['rating'], 1) ?></h5>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

          </div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->
    <!-- Modal -->
    <div class="modal fade" id="boxSelectModal" tabindex="-1" aria-labelledby="boxSelectModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-2 rounded-4">
          <div class="modal-header">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="box-options">
            <!-- Box options will be injected here -->
          </div>
        </div>
      </div>
    </div>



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
  <script>
    document.querySelectorAll('.add-to-cart-btn').forEach(function (addToCartBtn) {
      addToCartBtn.addEventListener('click', () => {
        const productId = addToCartBtn.dataset.productId;
        const categoryId = addToCartBtn.dataset.categoryId;
        const qty = 1;

        if (!window.isPincodeVerified) {
          const pinModal = new bootstrap.Modal(document.getElementById('pincodeModal'));
          window.pendingCartAction = { productId, categoryId, qty };
          pinModal.show();
          return;
        }

        fetch('inc/fetch_boxes', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: `category_id=${categoryId}`

        })
          .then(res => res.json())
          //     .then(boxes => {
          //       const boxOptions = document.getElementById('box-options');
          //       boxOptions.innerHTML = `
          //   <h5 class="text-center fw-semibold mb-4">Select a Sweet Box</h5>
          //   <div class="d-flex flex-wrap justify-content-center gap-3">
          //     ${boxes.map(box => `
          //       <div class="box-card text-center rounded" style="width: 140px; cursor: pointer;" data-box-id="${box.id}">
          //         <img src="admin/uploads/${box.box_image}" alt="${box.box_name}" class="img-fluid rounded" style="height: 100px; width: 100px; object-fit: cover;">
          //         <div class="mt-2 box_title" title="${box.box_name}">${box.box_name}</div>
          //         <div class="mt-1 box_price" style="background-color: #fef3c7; border-radius: 6px; padding: 2px 8px; display: inline-block;">₹ ${box.box_price}</div>
          //       </div>
          //     `).join('')}
          //   </div>
          //   <div class="text-center mt-4">
          //     <button id="confirmBoxBtn" class="btn btn-warning px-5 py-2 fw-semibold me-3" disabled>Continue Shipping</button>
          //     <button id="skipBoxBtn" class="btn btn-outline-secondary px-4 py-2">Skip</button>
          //   </div>
          // `;

          //       const modal = new bootstrap.Modal(document.getElementById('boxSelectModal'));
          //       modal.show();

          //       let selectedBoxId = null;
          //       setTimeout(() => {
          //         document.querySelectorAll('.box-card').forEach(option => {
          //           option.addEventListener('click', () => {
          //             document.querySelectorAll('.box-card').forEach(o => o.classList.remove('border-primary', 'border', 'shadow'));
          //             option.classList.add('border', 'border-primary', 'shadow');
          //             selectedBoxId = option.dataset.boxId;
          //             document.getElementById('confirmBoxBtn').disabled = false;
          //           });
          //         });

          //         document.getElementById('confirmBoxBtn').onclick = () => {
          //           submitToCart(productId, qty, selectedBoxId, modal);
          //         };

          //         document.getElementById('skipBoxBtn').onclick = () => {
          //           submitToCart(productId, qty, 'none', modal);
          //         };
          //       }, 100);
          //     });


          .then(boxes => {

            // ✅ agar boxes array nahi hai ya empty hai
            if (!Array.isArray(boxes) || boxes.length === 0) {
              Swal.fire({
                icon: 'info',
                title: 'No Gift Box',
                text: 'This product does not require a gift box.',
                confirmButtonText: 'Continue'
              }).then(() => {
                submitToCart(productId, qty, 'none', null);
              });
              return;
            }

            const boxOptions = document.getElementById('box-options');

            boxOptions.innerHTML = `
    <h5 class="text-center fw-semibold mb-1">Select a Sweet Box</h5>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      ${boxes.map(box => `
        <div class="box-card text-center rounded border p-2"
             style="width:140px; cursor:pointer"
             data-box-id="${box.id}">
       
          <img src="${BASE_URL}storage/${box.box_image}"

               style="height:100px;width:100px;object-fit:cover"
               class="rounded">
          <div class="mt-2">${box.box_name}</div>
          <div class="mt-1">₹ ${box.box_price}</div>
        </div>
      `).join('')}
    </div>
    <div class="text-center mt-2">
      <button id="confirmBoxBtn" class="btn btn-warning" disabled>Continue</button>
      <button id="skipBoxBtn" class="btn btn-outline-secondary">Skip</button>
    </div>
  `;

            const modal = new bootstrap.Modal(document.getElementById('boxSelectModal'));
            modal.show();

            let selectedBoxId = null;

            document.querySelectorAll('.box-card').forEach(card => {
              card.onclick = () => {
                document.querySelectorAll('.box-card').forEach(c => c.classList.remove('border-primary'));
                card.classList.add('border-primary');
                selectedBoxId = card.dataset.boxId;
                document.getElementById('confirmBoxBtn').disabled = false;
              };
            });

            document.getElementById('confirmBoxBtn').onclick = () => {
              submitToCart(productId, qty, selectedBoxId, modal);
            };

            document.getElementById('skipBoxBtn').onclick = () => {
              submitToCart(productId, qty, 'none', modal);
            };

          });

      });
    });

    function submitToCart(productId, qty, boxId, modal, customText = '', boxQty = 1, boxName = '', boxPrice = 0) {
      const payload = `product_id=${productId}&quantity=${qty}&box_id=${boxId}&custom_text=${encodeURIComponent(customText)}&box_qty=${boxQty}&box_name=${encodeURIComponent(boxName)}&box_price=${boxPrice}`;

      fetch('inc/add_to_cart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: payload
      })
        .then(res => res.text())
        .then(data => {
          const trimmed = data.trim();
          if (trimmed === 'success') {
            Swal.fire({
              icon: 'success',
              title: '🎉 Product added to cart!',
              text: boxId === 'custom' ? 'Your custom box has been added!' : 'Product with sweet box added successfully!',
              toast: true,
              timer: 3000,
              position: 'top-end',
              showConfirmButton: false,
              didClose: () => location.reload()
            });
            modal.hide();
          } else if (trimmed === 'not_logged_in') {
            Swal.fire({
              icon: 'warning',
              title: 'Login Required',
              text: 'You need to be logged in to add items to your cart.',
              showCancelButton: true,
              showDenyButton: true,
              confirmButtonText: 'Login Now',
              denyButtonText: 'Use as Guest'
            }).then(result => {
              if (result.isConfirmed) {
                window.location.href = 'login';
              } else if (result.isDenied) {
                fetch('inc/add_to_cart', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                  body: `${payload}&as_guest=1`
                })
                  .then(res => res.text())
                  .then(guestData => {
                    const guestTrimmed = guestData.trim();
                    if (guestTrimmed === 'success') {
                      Swal.fire({
                        icon: 'success',
                        title: 'Added to cart as guest!',
                        text: boxId === 'custom' ? 'Your custom box has been added!' : 'Product with sweet box added successfully!',
                        toast: true,
                        timer: 3000,
                        position: 'top-end',
                        showConfirmButton: false,
                        didClose: () => location.reload()
                      });
                      modal.hide();
                    } else {
                      Swal.fire({ icon: 'error', title: 'Oops...', text: guestTrimmed });
                    }
                  });
              }
            });
          } else {
            Swal.fire({ icon: 'error', title: 'Oops...', text: trimmed });
          }
        });
    }
  </script>
  <!-- ✅ Toast Notification -->
  <div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="pincodeToast" class="toast align-items-center text-bg-danger border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body">
          ❌ We do not deliver to this pincode.
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <!-- ✅ Pincode Modal -->
  <div class="modal fade" id="pincodeModal" tabindex="-1" aria-labelledby="pincodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg rounded-4 border-0">
        <form id="pincodeForm" class="needs-validation" novalidate>
          <div class="modal-header text-white rounded-top-4" style="background-color: #D6B669;">
            <h5 class="modal-title mx-auto" id="pincodeModalLabel">🚚 Delivery Check</h5>
            <button type="button" class="btn-close btn-close-white ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <p class="text-center mb-3 text-muted">Please enter your 6-digit pincode to check delivery availability in
              your area.</p>
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg text-center fw-semibold border-primary shadow-sm"
                id="pincodeInput" placeholder="e.g. 110001" required maxlength="6" pattern="\d{6}">
              <div class="invalid-feedback text-center">
                Please enter a valid 6-digit pincode.
              </div>
            </div>
          </div>
          <div class="modal-footer px-4 pb-4 pt-0 border-0">
            <button type="submit" class="btn  w-100 btn-lg rounded-pill shadow-sm"
              style="background-color: #D6B669;">Check Availability</button>
          </div>
        </form>
      </div>
    </div>
  </div>



  <script>
    const BASE_URL = "<?= $base_url ?>";
  </script>


  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // ✅ Persistent Pincode Check Logic
      const checkBtn = document.getElementById('checkPincodeBtn');
      const deliveryPincodeInput = document.getElementById('deliveryPincode');
      const statusMsg = document.getElementById('pincodeStatusMsg');

      if (checkBtn && deliveryPincodeInput && statusMsg) {
        checkBtn.addEventListener('click', function () {
          const pincode = deliveryPincodeInput.value.trim();

          if (!pincode || pincode.length !== 6 || isNaN(pincode)) {
            statusMsg.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Invalid pincode';
            statusMsg.className = 'pincode-status error';
            return;
          }

          checkBtn.disabled = true;
          checkBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

          const formData = new FormData();
          formData.append('pincode', pincode);

          fetch('inc/verify_pincode', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              checkBtn.disabled = false;
              checkBtn.innerHTML = 'Check';

              if (data.status) {
                statusMsg.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' + data.message;
                statusMsg.className = 'pincode-status success';
                window.isPincodeVerified = true;
                window.verifiedPincode = pincode;
              } else {
                statusMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>' + data.message;
                statusMsg.className = 'pincode-status error';
                window.isPincodeVerified = false;
              }
            })
            .catch(err => {
              checkBtn.disabled = false;
              checkBtn.innerHTML = 'Check';
              console.error('Pincode check error:', err);
            });
        });
      }

      const modalEl = document.getElementById('pincodeModal');
      const pincodeInput = document.getElementById('pincodeInput');
      const pincodeForm = document.getElementById('pincodeForm');

      // ✅ Form submission
      pincodeForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const pin = pincodeInput.value.trim();

        if (!/^\d{6}$/.test(pin)) {
          pincodeInput.classList.add('is-invalid');
          return;
        }

        pincodeInput.classList.remove('is-invalid');

        // ✅ Send to server for verification
        const formData = new FormData();
        formData.append('pincode', pin);

        fetch('inc/verify_pincode', {
          method: 'POST',
          body: formData
        })
          .then(res => res.json())
          .then(data => {
            if (data.status) {
              window.isPincodeVerified = true;
              window.verifiedPincode = pin;
              bootstrap.Modal.getInstance(modalEl).hide();

              Swal.fire({
                icon: 'success',
                title: 'Available!',
                text: 'Delivery is available to ' + pin,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
              });

              // ✅ If there was a pending action, trigger it
              if (window.pendingCartAction) {
                const { productId, categoryId } = window.pendingCartAction;
                // Find the button and trigger its logic (simplified here by calling a function)
                triggerBoxSelection(productId, categoryId);
                window.pendingCartAction = null;
              }
            } else {
              Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: data.message || 'We do not deliver to this pincode.',
                confirmButtonColor: '#d33'
              });
            }
          })
          .catch(err => {
            console.error('Error:', err);
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'Something went wrong while checking the pincode.',
              confirmButtonColor: '#d33'
            });
          });
      });

      // ✅ Remove error on typing
      pincodeInput.addEventListener('input', () => {
        pincodeInput.classList.remove('is-invalid');
      });
    });

    // Helper to trigger box selection after pincode verification
    function triggerBoxSelection(productId, categoryId) {
      const qty = 1;
      fetch('inc/fetch_boxes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `category_id=${categoryId}`
      })
        .then(res => res.json())
        .then(boxes => {
          if (!Array.isArray(boxes) || boxes.length === 0) {
            submitToCart(productId, qty, 'none', null);
            return;
          }
          const boxOptions = document.getElementById('box-options');
          boxOptions.innerHTML = `
          <h5 class="text-center fw-semibold mb-1">Select a Sweet Box</h5>
          <div class="d-flex flex-wrap justify-content-center gap-3">
            ${boxes.map(box => `
              <div class="box-card text-center rounded border p-2" style="width:140px; cursor:pointer" data-box-id="${box.id}">
                <img src="${BASE_URL}storage/${box.box_image}" style="height:100px;width:100px;object-fit:cover" class="rounded">
                <div class="mt-2">${box.box_name}</div>
                <div class="mt-1">₹ ${box.box_price}</div>
              </div>
            `).join('')}
          </div>
          <div class="text-center mt-2">
            <button id="confirmBoxBtn" class="btn btn-warning" disabled>Continue</button>
            <button id="skipBoxBtn" class="btn btn-outline-secondary">Skip</button>
          </div>
        `;
          const modal = new bootstrap.Modal(document.getElementById('boxSelectModal'));
          modal.show();
          let selectedBoxId = null;
          document.querySelectorAll('.box-card').forEach(card => {
            card.onclick = () => {
              document.querySelectorAll('.box-card').forEach(c => c.classList.remove('border-primary'));
              card.classList.add('border-primary');
              selectedBoxId = card.dataset.boxId;
              document.getElementById('confirmBoxBtn').disabled = false;
            };
          });
          document.getElementById('confirmBoxBtn').onclick = () => {
            submitToCart(productId, qty, selectedBoxId, modal);
          };
          document.getElementById('skipBoxBtn').onclick = () => {
            submitToCart(productId, qty, 'none', modal);
          };
        });
    }
  </script>



  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const ticker = document.getElementById('pincodeTicker');
      if (!ticker) return;

      // Duplicate the ticker content for seamless looping
      ticker.innerHTML += ticker.innerHTML;

      let tickerWrap = ticker.parentElement;
      let speed = 1; // pixels per frame
      let pos = 0;

      function animateTicker() {
        pos -= speed;
        // Reset position for seamless loop
        if (Math.abs(pos) >= ticker.scrollWidth / 2) {
          pos = 0;
        }
        ticker.style.transform = `translateX(${pos}px)`;
        requestAnimationFrame(animateTicker);
      }

      // Set ticker to inline-block and relative for proper measurement
      ticker.style.display = 'inline-block';
      ticker.style.position = 'relative';
      ticker.style.whiteSpace = 'nowrap';
      ticker.style.willChange = 'transform';

      // Pause on hover
      let paused = false;
      tickerWrap.addEventListener('mouseenter', () => paused = true);
      tickerWrap.addEventListener('mouseleave', () => paused = false);

      function loop() {
        if (!paused) animateTicker();
        else requestAnimationFrame(loop);
      }
      loop();
    });
  </script>

</body>

</html>
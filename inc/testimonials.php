<?php
// Fetch testimonials from database
$stmt = $conn->query("SELECT customer_name AS name, customer_image AS image, rating, testimonial AS comment FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
$testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

    <!-- Section Title -->
    <div class="container section-title-2" data-aos="fade-up">
        <h2 style="text-align: center; color: #D6B669; font-weight: 700;">Testimonials</h2>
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
                            <div class="testimonial-user-info d-flex align-items-center">
                                <!-- Image -->
                                <?php
                                $testimonialImg = !empty($testimonial['image'])
                                    ? $base_url . "storage/" . $testimonial['image']
                                    : $base_url . "assets/img/no-image.png";
                                ?>

                                <img src="<?= htmlspecialchars($testimonialImg) ?>" class="testimonial-img"
                                    alt="<?= htmlspecialchars($testimonial['name']) ?>">

                                <!-- Name and rating -->
                                <div>
                                    <h3 class="mb-1"><?= htmlspecialchars($testimonial['name']) ?></h3>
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
            <div class="swiper-pagination"></div>
        </div>

    </div>

</section><!-- /Testimonials Section -->

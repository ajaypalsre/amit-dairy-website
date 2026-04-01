<?php
session_start();
require_once 'inc/config.php';
// 1. अगर Wishlist नहीं है तो खाली array बनाओ
if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

// 2. Remove Logic (AJAX Request Handle)
if (isset($_GET['remove']) && isset($_GET['is_ajax'])) {
    $id = $_GET['remove'];

    // Item remove करें
    if (isset($_SESSION['wishlist'][$id])) {
        unset($_SESSION['wishlist'][$id]);
    }

    // Success response भेजें और कोड यहीं रोक दें
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Item removed.']);
    exit;
}

$wishlist = $_SESSION['wishlist'];

// Include Header
include("inc/header.php");
?>

<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />
<link href="assets/css/main.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .wishlist-section {
        padding: 1px 0;
        background-color: #f9f9f9;
    }

    .wishlist-title {
        font-weight: 700;
        color: #333;
    }

    .wishlist-card {
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .wishlist-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .wishlist-img {
        height: 250px;
        object-fit: cover;
        width: 100%;
    }

    .wishlist-card .card-body {
        display: flex;
        flex-direction: column;
        min-height: 100px;
    }

    .wishlist-card .card-title {
        font-weight: 600;
        color: #222;
    }

    .wishlist-buttons {
        margin-top: auto;
    }

    .empty-box {
        text-align: center;
        margin-top: 20px;
        /* 40px se kam kar diya */
        padding: 20px 20px;
        /* 40px se kam kar diya */
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .empty-box img {
        width: 205px;
        /* thoda chhota kiya */
        margin-bottom: 10px;
    }

    .empty-box h4 {
        margin-top: 10px;
        margin-bottom: 5px;
    }

    .empty-box p {
        margin-bottom: 10px;
        /* paragraph ki space kam */
    }

    .empty-box .btn {
        margin-top: 5px !important;
    }
</style>

<div class="container my-1 wishlist-section">
    <h2 class="-mb-2 text-center wishlist-title display-5">❤️ My Wishlist</h2>

    <div class="row" id="wishlist-row">

        <?php if (empty($wishlist)): ?>
            <div class="col-12" id="empty-box-container">
                <div class="empty-box">
                    <img src="storage/img/empty.jpg" alt="Empty Wishlist">
                    <h4 class="-mt-10">Your wishlist is empty</h4>
                    <p class="text-muted">Looks like you haven't added anything yet.</p>
                    <a href="index#featured-categories" class="btn btn-primary mt-1">Browse Products</a>
                </div>
            </div>
        <?php else: ?>

            <?php foreach ($wishlist as $id => $p): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card wishlist-card shadow-sm h-100">
                        <img src="<?= $base_url ?><?= htmlspecialchars($p['image']) ?>" class="wishlist-img card-img-top"
                            alt="<?= htmlspecialchars($p['title']) ?>">


                        <div class="card-body aline-self-center">
                            <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>

                            <span class="badge bg-warning fs-6 mb-3 align-self-start">
                                ₹<?= htmlspecialchars($p['price']) ?>
                            </span>

                            <div class="d-flex justify-content-between align-items-center wishlist-buttons">
                                <a href="product-details.php?product_id=<?= $id ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-eye-fill"></i> View Product
                                </a>

                                <button type="button" onclick="removeItem('<?= $id ?>', this)"
                                    class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash-fill"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>



        <?php endif; ?>

    </div>
</div>

<script>
    function removeItem(id, element) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This item will be removed from your wishlist.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX call
                fetch(`wishlist.php?remove=${id}&is_ajax=1`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            // Card Removal Animation
                            let cardColumn = element.closest('.col-lg-4');
                            cardColumn.style.transition = 'opacity 0.5s ease';
                            cardColumn.style.opacity = '0';

                            setTimeout(() => {
                                cardColumn.remove();

                                // Check if empty
                                let wishlistRow = document.getElementById('wishlist-row');
                                let remainingItems = wishlistRow.querySelectorAll('.col-lg-4').length;

                                if (remainingItems === 0) {
                                    location.reload();
                                }
                            }, 500);

                            Swal.fire('Removed!', 'Item has been removed.', 'success');
                        } else {
                            Swal.fire('Error!', 'Something went wrong.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Could not connect to server.', 'error');
                    });
            }
        });
    }
</script>

<?php include("inc/footer.php"); ?>
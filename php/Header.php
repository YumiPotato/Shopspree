<?php
    require_once('Functions.php');

    $cart_count = 0;
    $cart_total = 0;
    $cart_items = [];

    // Only fetch cart if user is logged in
    if (is_logged_in()) {
        $userID = $_SESSION['user']['UserID'];

        $sql = "SELECT c.CartID, c.Quantity, p.ProductID, p.Name, p.Selling_Price, p.Photos
                FROM cart c
                JOIN product p ON c.ProductID = p.ProductID
                WHERE c.UserID = $userID";
        $result = $dbConnect->query($sql);

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $cart_items[] = $row;
                $cart_total += $row['Selling_Price'] * $row['Quantity'];
            }
            $cart_count = count($cart_items);
        }
    }

?>
<!-- Cart dropdown-->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Shopspree</title>
    <!-- SEO Meta Tags-->
    <meta name="description" content="Shopspree Online Shopping Website">
    <meta name="keywords" content="bootstrap, shop, e-commerce, market, modern, responsive,  business, mobile, bootstrap, html, css, js, gallery, slider, touch, creative, clean">
    <meta name="author" content="Createx Studio">
    <!-- Viewport-->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon and Touch Icons-->
    <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="favicon-16x16.png">
    <link rel="manifest" href="site.webmanifest">
    <link rel="mask-icon" color="#fe6a6a" href="safari-pinned-tab.svg">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <!-- Vendor Styles including: Font Icons, Plugins, etc.-->
    <link rel="stylesheet" media="screen" href="../vendor/simplebar/dist/simplebar.min.css"/>
    <link rel="stylesheet" media="screen" href="../vendor/tiny-slider/dist/tiny-slider.css"/>
    <link rel="stylesheet" media="screen" href="../vendor/drift-zoom/dist/drift-basic.min.css"/>
    <!-- Main Theme Styles + Bootstrap-->
    <link rel="stylesheet" media="screen" href="../css/theme.min.css">
  </head>
  <!-- Body-->
  <body class="handheld-toolbar-enabled">
    <!-- Google Tag Manager (noscript)-->
    <noscript>
      <iframe src="http://www.googletagmanager.com/ns.html?id=GTM-WKV3GT5" height="0" width="0" style="display: none; visibility: hidden;"></iframe>
    </noscript>
    <main class="page-wrapper">
      <!-- Quick View Modal-->
      <div class="modal-quick-view modal fade" id="quick-view" tabindex="-1">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title product-title"><a href="ProductPage.php" data-bs-toggle="tooltip" data-bs-placement="right" title="Go to product page">Sports Hooded Sweatshirt<i class="ci-arrow-right fs-lg ms-2"></i></a></h4>
              <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <!-- Product gallery-->
                <div class="col-lg-7 pe-lg-0">
                  <div class="product-gallery">
                    <div class="product-gallery-preview order-sm-2">
                      <div class="product-gallery-preview-item active" id="first"><img class="image-zoom" src="../img/products/Oversize Hooded Sweater.jpg" data-zoom="../img/products/Oversize Hooded Sweater.jpg" alt="Product image">
                        <div class="image-zoom-pane"></div>
                      </div>
                      <div class="product-gallery-preview-item" id="second"><img class="image-zoom" src="../img/products/Oversize Hooded Sweater 2.jpg" data-zoom="../img/products/Oversize Hooded Sweater 2.jpg" alt="Product image">
                        <div class="image-zoom-pane"></div>
                      </div>
                      <div class="product-gallery-preview-item" id="third"><img class="image-zoom" src="../img/products/Oversize Hooded Sweater 3.jpg" data-zoom="../img/products/Oversize Hooded Sweater 3.jpg" alt="Product image">
                        <div class="image-zoom-pane"></div>
                      </div>
                      <div class="product-gallery-preview-item" id="fourth"><img class="image-zoom" src="../img/products/Oversize Hooded Sweater 4.jpg" data-zoom="../img/products/Oversize Hooded Sweater 4.jpg" alt="Product image">
                        <div class="image-zoom-pane"></div>
                      </div>
                    </div>
                    <div class="product-gallery-thumblist order-sm-1"><a class="product-gallery-thumblist-item active" href="#first"><img src="../img/products/Oversize Hooded Sweater.jpg" alt="Product thumb"></a><a class="product-gallery-thumblist-item" href="#second"><img src="../img/products/Oversize Hooded Sweater 2.jpg" alt="Product thumb"></a><a class="product-gallery-thumblist-item" href="#third"><img src="../img/products/Oversize Hooded Sweater 3.jpg" alt="Product thumb"></a><a class="product-gallery-thumblist-item" href="#fourth"><img src="../img/products/Oversize Hooded Sweater 4.jpg" alt="Product thumb"></a></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Navbar 3 Level (Light)-->
      <header class="shadow-sm">
        <!-- Remove "navbar-sticky" class to make navigation bar scrollable with the page.-->
        <div class="navbar-sticky bg-light">
          <div class="navbar navbar-expand-lg navbar-light">
            <div class="container"><a class="navbar-brand d-none d-sm-block flex-shrink-0" href="<?= url('') ?>"><img src="../img/Logo.png" width="142" alt="Shopspree"></a><a class="navbar-brand d-sm-none flex-shrink-0 me-2" href="HomePage.php"><img src="../img/Logo.png" width="74" alt="Shopspree"></a>
              <div class="input-group d-none d-lg-flex mx-4">
                <input class="form-control rounded-end pe-5" type="text" placeholder="Search for products"><i class="ci-search position-absolute top-50 end-0 translate-middle-y text-muted fs-base me-3"></i>
              </div>
              <div class="navbar-toolbar d-flex flex-shrink-0 align-items-center">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"><span class="navbar-toggler-icon"></span></button><a class="navbar-tool navbar-stuck-toggler" href="#"><span class="navbar-tool-tooltip">Expand menu</span>
                  <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-heart"></i></div></a>

                  <?php if (is_logged_in()) { ?>
                    <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="OrderHistory.php">
                  <?php } else { ?>
                    <a class="navbar-tool ms-1 ms-lg-0 me-n1 me-lg-2" href="SignInUpPage.php">
                  <?php } ?>
                  
                  <div class="navbar-tool-icon-box"><i class="navbar-tool-icon ci-user"></i></div>
                  <div class="navbar-tool-text ms-n3">
                    
                    <?php if (is_logged_in()) { ?>
                      <small>Hello, <?= $_SESSION['user']['FName'] ?></small>
                    <?php } else { ?>
                      <small>Hello, Sign In</small>
                    <?php } ?>
                    My Account

                  </div></a>
                <div class="navbar-tool dropdown ms-3"><a class="navbar-tool-icon-box bg-secondary dropdown-toggle" href="CartPage.php"><span class="navbar-tool-label"><?= $cart_count ?></span><i class="navbar-tool-icon ci-cart"></i></a><a class="navbar-tool-text" href="CartPage.php"><small>My Cart</small>$<?= $cart_total ?></a>
                  <!-- Cart dropdown-->
                  <div class="dropdown-menu dropdown-menu-end">
                    <div class="widget widget-cart px-3 pt-2 pb-3" style="width: 20rem;">
                      <div style="height: 15rem;" data-simplebar data-simplebar-auto-hide="false">

                        <?php
                          foreach ($cart_items as $key => $items) {
                        ?>

                        <div class="widget-cart-item pb-2 border-bottom">
                          <a class="btn-close text-danger" href="AddToCartRemoveProcess.php?ProductID=<?= $items['ProductID'] ?>" type="button" aria-label="Remove"><span aria-hidden="true">&times;</span></a>
                          <div class="d-flex align-items-center">
                            <?php
                                $photos = json_decode($items['Photos'], true);
                                $thumb = $photos[0]['thumb'] ?? $photos[0]['src'] ?? '';
                            ?>
                            <a class="flex-shrink-0" href="SingleProductPage.php?ProductID=<?= $items['ProductID'] ?>">
                                <img src="<?= $thumb ?>" width="64" alt="Product">
                            </a>

                            <div class="ps-2">
                              <h6 class="widget-product-title"><a href="SingleProductPage.php?ProductID=<?= $items['ProductID'] ?>"><?= $items['Name'] ?></a></h6>
                              <div class="widget-product-meta"><span class="text-accent me-2">$<?= $items['Selling_Price'] ?></span><span class="text-muted">x <?= $items['Quantity'] ?></span></div>
                            </div>
                          </div>
                        </div>
                        
                        <?php } ?>

                      </div>
                      <div class="d-flex flex-wrap justify-content-between align-items-center py-3">
                        <div class="fs-sm me-2 py-2"><span class="text-muted">Subtotal:</span><span class="text-accent fs-base ms-1">$<?= $cart_total ?></span></div><a class="btn btn-outline-secondary btn-sm" href="CartPage.php">Expand cart<i class="ci-arrow-right ms-1 me-n1"></i></a>
                      </div><a class="btn btn-primary btn-sm d-block w-100" href="CheckoutPage.php"><i class="ci-card me-2 fs-base align-middle"></i>Checkout</a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="navbar navbar-expand-lg navbar-light navbar-stuck-menu mt-n2 pt-0 pb-2">
            <div class="container">
              <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Search-->
                <div class="input-group d-lg-none my-3"><i class="ci-search position-absolute top-50 start-0 translate-middle-y text-muted fs-base ms-3"></i>
                  <input class="form-control rounded-start" type="text" placeholder="Search for products">
                </div>
                <!-- Departments menu-->
                <ul class="navbar-nav navbar-mega-nav pe-lg-2 me-lg-2">
                  <li class="nav-item dropdown">
                      <a class="nav-link dropdown-toggle ps-lg-0" href="#" data-bs-toggle="dropdown">
                        <i class="ci-view-grid me-2"></i>Departments
                      </a>
                      <div class="dropdown-menu px-2 pb-4">
                        <div class="d-flex flex-wrap flex-sm-nowrap">
                          <?php
                          $query = "SELECT CategoryID, Name FROM category";
                          $result = mysqli_query($dbConnect, $query);

                          if ($result && mysqli_num_rows($result) > 0) {
                            echo '<ul class="list-unstyled px-3">';
                            while ($row = mysqli_fetch_assoc($result)) {
                              echo '
                                <li>
                                  <a class="dropdown-item" href="ProductPage.php?category=' . $row['CategoryID'] . '">
                                    ' . htmlspecialchars($row['Name']) . '
                                  </a>
                                </li>
                              ';
                            }
                            echo '</ul>'; // end list
                          } else {
                            echo '<p class="px-3 py-2">No categories found</p>';
                          }
                          ?>
                        </div>
                      </div>
                    </li>
                </ul>
                <!-- Primary menu-->
                <ul class="navbar-nav">
                  <li class="nav-item dropdown"><a class="nav-link" href="HomePage.php">Home</a></li>
                  <li class="nav-item dropdown"><a class="nav-link" href="ProductPage.php">Products</a></li>
                  <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">Account</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="OrderHistory.php">Orders History</a></li>
                        <li><a class="dropdown-item" href="CartPage.php">My Cart</a></li>
                        <li><a class="dropdown-item" href="SignInUpPage.php">Sign In / Sign Up</a></li>
                    </ul>
                  </li>
                  <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">Dashboard</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="Product.php">My Products</a></li>
                        <li><a class="dropdown-item" href="AddProduct.php">Add New Product</a></li>
                        <li><a class="dropdown-item" href="Category.php">Categories</a></li>
                        <li><a class="dropdown-item" href="AddCategory.php">Add New Product Category</a></li>
                    </ul>
                  </li>
                  <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="outside">Pages</a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="AboutUsPage.php">About Us</a></li>
                      <li><a class="dropdown-item" href="ContactPage.php">Contact Us</a></li>
                    </ul>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </header>

<?php

  if (isset($_SESSION['alert'])) {

?>

  <div class="container pt-5">
    <div class="alert alert-<?= $_SESSION['alert']['type'] ?>">
      <?= $_SESSION['alert']['message'] ?>
    </div>
  </div>

<?php

  unset($_SESSION['alert']);
  }

?>

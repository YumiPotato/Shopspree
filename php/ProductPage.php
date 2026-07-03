<?php
  require_once('Header.php');
  require_once('Functions.php');

  $products = [];
  if (isset($_GET['category']) && $_GET['category'] != '') {
      $categoryID = intval($_GET['category']);
      $products = db_select('product', "CategoryID = $categoryID ORDER BY ProductID DESC");
  } else {
      $products = db_select('product', '1 ORDER BY ProductID DESC');
  }
  $categories = db_select('category', ' 1 ORDER BY CategoryID');
?>

<div class="page-title-overlap bg-dark pt-4">
  <div class="container d-lg-flex justify-content-between py-2 py-lg-3">

    <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
          <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
          <li class="breadcrumb-item text-nowrap"><a href="ProductPage.php">Products</a></li>
        </ol>
      </nav>
    </div>

    <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
      <h1 class="h3 text-light mb-0">Products</h1>
    </div>

  </div>
</div>

<div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <!-- Sidebar-->
          <aside class="col-lg-4">
            <!-- Sidebar-->
            <div class="offcanvas offcanvas-collapse bg-white w-100 rounded-3 shadow-lg py-1" id="shop-sidebar" style="max-width: 22rem;">
              <div class="offcanvas-header align-items-center shadow-sm">
                <h2 class="h5 mb-0">Filters</h2>
                <button class="btn-close ms-auto" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body py-grid-gutter px-lg-grid-gutter">
                <!-- Categories -->
                <div class="widget widget-categories mb-4 pb-4 border-bottom">
                  <h3 class="widget-title">Categories</h3>
                  <div class="widget-links">
                    <?php foreach ($categories as $cat): ?>
                      <a href="ProductPage.php?category=<?= (int)$cat['CategoryID'] ?>"
                         class="d-block mb-2"
                         style="font-size: 0.9rem; color: black; text-decoration: none;">
                        <?= htmlspecialchars($cat['Name']) ?>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
          </aside>
          <!-- Content  -->
          <section class="col-lg-8">
            <!-- Products grid-->
            <div class="row mx-n2">

              <?php

                foreach ($products as $key => $pro) {

                  echo product_item_ui_1($pro);
                }

              ?>

            </div>
          </section>
        </div>
</div>

<?php
  require_once('Footer.php');
?>
<?php
  require_once('Functions.php');
  protected_area();

  $products = db_select('product', ' 1 ORDER BY ProductID DESC');
  
  require_once('Header.php');
?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="#">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Products</li>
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
          <?php require_once('AccountSidebar.php') ?>
          <!-- Content  -->
          <section class="col-lg-8 pt-lg-4 pb-4 mb-3">
              <div class="pt-2 px-4 ps-lg-0 pe-xl-5">
                <!-- Title-->
                <div class="d-sm-flex flex-wrap justify-content-between align-items-center border-bottom">
                  <h2 class="h3 py-2 me-2 text-center text-sm-start">Products<span class="badge bg-faded-accent fs-sm text-body align-middle ms-2">5</span></h2>
                </div>

                <!-- Product Categories-->
                <?php
                  foreach ($products as $key => $pro) {
                ?>
                
                <div class="d-block d-sm-flex align-items-center py-4 border-bottom"><a class="d-block mb-3 mb-sm-0 me-sm-4 ms-sm-0 mx-auto" href="marketplace-single.html" style="width: 12.5rem;">
                  <img class="rounded-3" src="<?= get_product_thumb($pro['Photos']) ?>" alt="Product"></a>
                  <div class="text-center text-sm-start">
                    <h3 class="h6 product-title mb-2"><a href=""> <?= $pro['Name'] ?> </a></h3>
                    <div class="d-inline-block text-accent">$<?= $pro['Selling_Price'] ?></div>
                  </div>
                </div>

                <?php } ?>

              </div>
            </section>
        </div>
      </div>

<?php
  require_once('Footer.php');
?>
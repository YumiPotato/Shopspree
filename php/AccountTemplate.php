<?php
  require_once('Functions.php');
  protected_area();
  require_once('Header.php');
?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="#">Account</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Orders history</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">My orders</h1>
          </div>
        </div>
</div>
      <div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <?php require_once('AccountSidebar.php') ?>
          <!-- Content  -->
          <section class="col-lg-8">
            <!-- Toolbar-->
            <div class="d-flex justify-content-between align-items-center pt-lg-2 pb-4 pb-lg-5 mb-lg-3">
              <a class="btn btn-primary btn-sm d-none d-lg-inline-block" href="LogoutPage.php"><i class="ci-sign-out me-2"></i>Sign out</a>
            </div>
            Main Content Go Here
          </section>
        </div>
      </div>

<?php
  require_once('Footer.php');
?>
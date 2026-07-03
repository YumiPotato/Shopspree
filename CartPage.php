<?php
	
  require_once('Functions.php');

  if(!isset($_SESSION['user'])){
      alert('warning', 'Please log in first!');
      header('Location: SignInUpPage.php');
      die();
  }

  require_once('Header.php');

  $userID = $_SESSION['user']['UserID'];
  $cart_items = db_select('cart', "UserID = $userID");
  $cart_total = 0;

  foreach ($cart_items as $key => $item) {
      $product = db_select('product', "ProductID = {$item['ProductID']}")[0]; // fetch product info
      $category = db_select('category', "CategoryID = {$product['CategoryID']}")[0]; // fetch category info
      $cart_items[$key]['Product'] = $product;
      $cart_items[$key]['Category'] = $category;
      $cart_total += $item['Quantity'] * $item['Price'];
  }


?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="ProductPage.php">Products</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Cart</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Your cart</h1>
          </div>
        </div>
</div>
<div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <!-- List of items-->
          <section class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-4 pb-sm-5 mt-1">
              <h2 class="h6 text-light mb-0">Products</h2><a class="btn btn-outline-primary btn-sm ps-2" href="ProductPage.php"><i class="ci-arrow-left me-2"></i>Continue shopping</a>
            </div>

            <?php
            	foreach ($cart_items as $key => $items) {
            ?>

            <!-- Item-->
            <div class="d-sm-flex justify-content-between align-items-center my-2 pb-3 border-bottom">
              <div class="d-block d-sm-flex align-items-center text-center text-sm-start"><a class="d-inline-block flex-shrink-0 mx-auto me-sm-4" href="SingleProductPage.php?ProductID=<?= $items['Product']['ProductID'] ?>"><img src="<?= get_product_thumb($items['Product']['Photos']) ?>" width="160" alt="Product"></a>
                <div class="pt-2">
                  <h3 class="product-title fs-base mb-2"><a href="SingleProductPage.php?ProductID=<?= $items['Product']['ProductID'] ?>"><?= $items['Product']['Name'] ?></a></h3>
                  <div class="fs-sm"><span class="text-muted me-2">Category:</span><?= $items['Category']['Name'] ?></div>
                  <!-- <div class="fs-sm"><span class="text-muted me-2">Color:</span>White &amp; Blue</div> -->
                  <div class="fs-lg text-accent pt-2">$<?= $items['Product']['Selling_Price'] ?></div>
                </div>
              </div>
              <div class="pt-2 pt-sm-0 ps-sm-3 mx-auto mx-sm-0 text-center text-sm-start" style="max-width: 9rem;">
                <label class="form-label" for="quantity1">Quantity:</label>
                <input class="form-control" type="number" id="quantity1" min="1" value="<?= $items['Quantity'] ?>" readonly disabled>
                <a href="AddToCartRemoveProcess.php?ProductID=<?= $items['Product']['ProductID'] ?>" class="btn btn-link px-0 text-danger" type="button"><i class="ci-close-circle me-2"></i><span class="fs-sm">Remove</span></a>
              </div>
            </div>

            <?php } ?>

          </section>
          <!-- Sidebar-->
          <aside class="col-lg-4 pt-4 pt-lg-0 ps-xl-5">
            <div class="bg-white rounded-3 shadow-lg p-4">
              <div class="py-2 px-xl-2">
                <div class="text-center mb-4 pb-3 border-bottom">
                  <h2 class="h6 mb-3 pb-1">Subtotal</h2>
                  <h3 class="fw-normal">$<?= $cart_total ?></h3>
                </div>
                <a class="btn btn-primary btn-shadow d-block w-100 mt-4" href="CheckoutPage.php"><i class="ci-card fs-lg me-2"></i>Proceed to Checkout</a>
              </div>
            </div>
          </aside>
        </div>
      </div>

<?php
	require_once('Footer.php');
?>
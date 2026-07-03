<?php
	require_once('Functions.php');

	if (!isset($_SESSION['user'])) {
		alert('warning', 'Please log in first to check out your order!');
		header('Location: SignInUpPage.php');
		die();
	}

	require_once('Header.php');

	$cart_count = 0;
	$cart_items = [];
	$cart_total = 0;
	$cart_counter = 0;
	if(isset($_SESSION['Cart'])) {
	  	if(is_array($_SESSION['Cart'])) {
	      	foreach ($_SESSION['Cart'] as $key => $items) {
	        	$cart_total += $items['Product']['Selling_Price'] * $items['Quantity'];
	        	$cart_counter ++;
	        	if ($cart_counter > 5) {
	          		continue;
	        	}
	        	$cart_items[] = $items;
	      	}

	    	$cart_count = count($_SESSION['Cart']);

	    }
	}

	$user = $_SESSION['user'];
?>

<div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="ProductPage.php">Products</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Checkout</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Checkout</h1>
          </div>
        </div>
</div>
<div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <section class="col-lg-8">
            <form action="ReviewPage.php" method="post">
            	<!-- Steps-->
	            <div class="steps steps-light pt-2 pb-3 mb-5"><a class="step-item active" href="CartPage.php">
	                <div class="step-progress"><span class="step-count">1</span></div>
	                <div class="step-label"><i class="ci-cart"></i>Cart</div>
	                <a class="step-item active current" href="CheckoutPage.php">
	                	<div class="step-progress"><span class="step-count">2</span></div>
	                	<div class="step-label"><i class="ci-package"></i>Checkout</div>
	            		</a>
	               	<a class="step-item" href="ReviewPage.php">
	                	<div class="step-progress"><span class="step-count">3</span></div>
	                	<div class="step-label"><i class="ci-check-circle"></i>Review</div>
	                </a>
	            </div>
	            <!-- Autor info-->
	            <div class="d-sm-flex justify-content-between align-items-center bg-secondary p-4 rounded-3 mb-grid-gutter">
	              <div class="d-flex align-items-center">
	                <div class="img-thumbnail rounded-circle position-relative flex-shrink-0"><span class="badge bg-warning position-absolute end-0 mt-n2" data-bs-toggle="tooltip" title="UserID"><?= $user['UserID'] ?></span><img class="rounded-circle" src="../img/shop/account/avatar.jpg" width="90" alt="<?= $user['FName']. " " . $user['LName'] ?>"></div>
	                <div class="ps-3">
	                  <h3 class="fs-base mb-0"><?= $user['FName']. " " . $user['LName'] ?></h3><span class="text-accent fs-sm"><?= $user['Email'] ?></span>
	                </div>
	              </div>
	            </div>
	            <!-- Shipping address-->
	            <h2 class="h6 pt-1 pb-3 mb-3 border-bottom">Shipping address</h2>
	            <div class="row">
	              <div class="col-sm-6">
	                <div class="mb-3">
	                	<?=
	                		text_input([
	                			'name' => 'FName',
	                			'label' => 'First Name',
	                			'value' => $user['FName'],
	                			'attributes' => 'Required'
	                		])
	                	?>
	                </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="mb-3">
	                  	<?=
	                		text_input([
	                			'name' => 'LName',
	                			'label' => 'Last Name',
	                			'value' => $user['LName'],
	                			'attributes' => 'Required'
	                		])
	                	?>
	                </div>
	              </div>
	            </div>
	            <div class="row">
	              <div class="col-sm-6">
	                <div class="mb-3">
	                  	<?=
	                		text_input([
	                			'name' => 'PhNum',
	                			'label' => 'Phone Number',
	                			'value' => $user['PhNum'],
	                			'attributes' => 'Required'
	                		])
	                	?>
	                </div>
	              </div>
	              <div class="col-sm-6">
	                <div class="mb-3">
									  <label for="payment" class="form-label">Payment Method</label>
									  <select class="form-select" name="Payment" id="payment" required>
									    <option value="">Select Payment Method</option>
									    <option value="Cash On Delivery">Cash On Delivery</option>
									    <option value="Bank Transfer">Bank Transfer</option>
									  </select>
	                </div>
	              </div>
	            </div>
	            <div class="row">
	              <div class="col-sm-6">
	                <div class="mb-3">
	                  	<?=
	                		text_input([
	                			'name' => 'Address',
	                			'label' => 'Address',
	                			'value' => $user['Address'],
	                			'attributes' => 'Required'
	                		])
	                	?>
	                </div>
	              </div>
	            </div>
	            <h6 class="mb-3 py-3 border-bottom">Billing address</h6>
	            <div class="form-check">
	              <input class="form-check-input" type="checkbox" checked id="same-address">
	              <label class="form-check-label" for="same-address">Same as shipping address</label>
	            </div>
	            <!-- Navigation (desktop)-->
	            <div class="d-none d-lg-flex pt-4 mt-3">
	              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="CartPage.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Back to Cart</span><span class="d-inline d-sm-none">Back</span></a></div>
	              <div class="w-50 ps-2"><button type="submit" class="btn btn-primary d-block w-100" href="ReviewPage.php"><span class="d-none d-sm-inline">Proceed to Review</span><span class="d-inline d-sm-none">Next</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
	            </div>
            </form>
          </section>
          
        </div>
        <!-- Navigation (mobile)-->
        <div class="row d-lg-none">
          <div class="col-lg-8">
            <div class="d-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="CartPage.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Back to Cart</span><span class="d-inline d-sm-none">Back</span></a></div>
              <div class="w-50 ps-2"><a class="btn btn-primary d-block w-100" href="ReviewPage.php"><span class="d-none d-sm-inline">Proceed to Shipping</span><span class="d-inline d-sm-none">Next</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></a></div>
            </div>
          </div>
        </div>
</div>

<?php
	require_once('Footer.php');
?>
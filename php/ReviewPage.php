<?php
	require_once('Functions.php');

	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['Shipping'] = [
        'FName' => $_POST['FName'] ?? '',
        'LName' => $_POST['LName'] ?? '',
        'PhNum' => $_POST['PhNum'] ?? '',
        'Payment' => $_POST['Payment'] ?? '',
        'Address' => $_POST['Address'] ?? ''
    ];
}


	require_once('Header.php');

	$cart_items = [];
	$cart_total = 0;
	$cart_count = 0;

	if (is_logged_in()) {
	    $user = $_SESSION['user'];
	    $userID = $user['UserID'];

	    $sql = "SELECT c.CartID, c.Quantity, p.ProductID, p.Name, p.Selling_Price, p.Photos
	            FROM cart c
	            JOIN product p ON c.ProductID = p.ProductID
	            WHERE c.UserID = $userID";

	    $result = $dbConnect->query($sql);
	    if ($result) {
	        while ($row = $result->fetch_assoc()) {
	            $row['Photos'] = json_decode($row['Photos'], true); // decode photos
	            $cart_items[] = $row;
	            $cart_total += $row['Selling_Price'] * $row['Quantity'];
	        }
	        $cart_count = count($cart_items);
	    }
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
                <li class="breadcrumb-item text-nowrap active" aria-current="page">Review</li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0">Review</h1>
          </div>
        </div>
</div>
<div class="container pb-5 mb-2 mb-md-4">
        <div class="row">
          <section class="col-lg-8">
            <form action="SubmitOrder.php" method="post">
            	<!-- Steps-->
	            <div class="steps steps-light pt-2 pb-3 mb-5"><a class="step-item active" href="CartPage.php">
	                <div class="step-progress"><span class="step-count">1</span></div>
	                <div class="step-label"><i class="ci-cart"></i>Cart</div>
	                <a class="step-item active" href="CheckoutPage.php">
	                	<div class="step-progress"><span class="step-count">2</span></div>
	                	<div class="step-label"><i class="ci-package"></i>Checkout</div>
	            	</a>
	               	<a class="step-item active current" href="ReviewPage.php">
	                	<div class="step-progress"><span class="step-count">3</span></div>
	                	<div class="step-label"><i class="ci-check-circle"></i>Review</div>
	                </a>
	            </div>

	            <!-- Order details-->
	            <h2 class="h6 pt-1 pb-3 mb-3 border-bottom">Review your order</h2>
	            <!-- Item-->
	            <?php foreach ($cart_items as $item): 
							    $photo = asset_path($item['Photos'][0]['thumb'] ?? '../img/default.jpg');
							?>
							<div class="d-sm-flex justify-content-between my-4 pb-3 border-bottom">
							    <div class="d-sm-flex text-center text-sm-start">
							        <a class="d-inline-block flex-shrink-0 mx-auto me-sm-4" href="ProductPage.php?ProductID=<?= $item['ProductID'] ?>">
							            <img src="<?= $photo ?>" width="160" alt="<?= htmlspecialchars($item['Name']) ?>">
							        </a>
							        <div class="pt-2">
							            <h3 class="product-title fs-base mb-2">
							                <a href="ProductPage.php?ProductID=<?= $item['ProductID'] ?>"><?= htmlspecialchars($item['Name']) ?></a>
							            </h3>
							            <div class="fs-lg text-accent pt-2">$<?= $item['Selling_Price'] ?><small>.00</small></div>
							        </div>
							    </div>
							    <div class="pt-2 pt-sm-0 ps-sm-3 mx-auto mx-sm-0 text-center text-sm-end" style="max-width: 9rem;">
							        <p class="mb-0"><span class="text-muted fs-sm">Quantity:</span><span>&nbsp;<?= $item['Quantity'] ?></span></p>
							    </div>
							</div>
							<?php endforeach; ?>

	            <!-- Client details-->
	            <div class="bg-secondary rounded-3 px-4 pt-4 pb-2">
	              <div class="row">
	                <div class="col-sm-6">
	                  <h4 class="h6">Shipping to:</h4>
	                  <ul class="list-unstyled fs-sm">
	                    <li><span class="text-muted">Client:&nbsp;</span><?= $user['FName']." ".$user['LName'] ?></li>
	                    <li><span class="text-muted">Address:&nbsp;</span><?= $user['Address'] ?></li>
	                    <li><span class="text-muted">Phone:&nbsp;</span><?= $user['PhNum'] ?></li>
	                  </ul>
	                </div>
	              </div>
	            </div>
	            <!-- Navigation (desktop)-->
	            <div class="d-none d-lg-flex pt-4 mt-3">
	              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="CartPage.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Back to Cart</span><span class="d-inline d-sm-none">Back</span></a></div>
	              <div class="w-50 ps-2"><button type="submit" class="btn btn-primary d-block w-100" href="SubmitOrder.php"><span class="d-none d-sm-inline">Submit Order</span><span class="d-inline d-sm-none">Next</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
	            </div>
            </form>
          </section>
        </div>
        <!-- Navigation (mobile)-->
        <div class="row d-lg-none">
          <div class="col-lg-8">
            <div class="d-flex pt-4 mt-3">
              <div class="w-50 pe-3"><a class="btn btn-secondary d-block w-100" href="CartPage.php"><i class="ci-arrow-left mt-sm-0 me-1"></i><span class="d-none d-sm-inline">Back to Cart</span><span class="d-inline d-sm-none">Back</span></a></div>
              <div class="w-50 ps-2"><button type="submit" class="btn btn-primary d-block w-100" href="SubmitOrder.php"><span class="d-none d-sm-inline">Submit Order</span><span class="d-inline d-sm-none">Next</span><i class="ci-arrow-right mt-sm-0 ms-1"></i></button></div>
            </div>
          </div>
        </div>
</div>

<?php
	require_once('Footer.php');
?>

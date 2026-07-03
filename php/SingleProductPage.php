<?php

  $ProductID = 0;
  if(isset($_GET['ProductID'])) {
    $ProductID = ((int)($_GET['ProductID']));
  }

  if($ProductID < 1) {
    die("Product Not Found!");
  }

  require_once('Header.php');
  $data = get_product($ProductID);
  if (!$data || empty($data['Product'])) {
    die("Product Not Found!");
  }

  $pro = $data['Product'];
  $cat = $data['Category'];

  if ($pro == null) {
    die("Product Not Found!");
  }
  if ($cat == null) {
    die("Category Not Found!");
  }

  $photos = get_product_photos($pro['Photos']);

?>

  <!-- Page Title-->
      <div class="page-title-overlap bg-dark pt-4">
        <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
          <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
                <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
                <li class="breadcrumb-item text-nowrap"><a href="ProductPage.php">Products</a>
                </li>
                <li class="breadcrumb-item text-nowrap active" aria-current="page"><?= $pro['Name'] ?></li>
              </ol>
            </nav>
          </div>
          <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
            <h1 class="h3 text-light mb-0"><?= $pro['Name'] ?></h1>
          </div>
        </div>
      </div>
      <div class="container">
        <!-- Gallery + details-->
        <div class="bg-light shadow-lg rounded-3 px-4 py-3 mb-5">
          <div class="px-lg-3">
            <div class="row">
              <!-- Product gallery-->
              <div class="col-lg-7 pe-lg-0 pt-lg-4">
                <div class="product-gallery">
                  <div class="product-gallery-preview order-sm-2">

                    <?php foreach($photos as $key => $photo): ?>

                      <div class="product-gallery-preview order-sm-2">
                        <div class="product-gallery-preview-item <?php echo $key==0?'active':'' ?>" id="img<?php echo $key ?>">
                          <img class="image-zoom" src="<?php echo $photo['src'] ?>" alt="Product image">
                          <div class="image-zoom-pane"></div>
                        </div>
                      </div>

                    <?php endforeach; ?>

                  </div>
                  <div class="product-gallery-thumblist order-sm-1">
                    <?php foreach($photos as $key => $photo): ?>
                      <a class="product-gallery-thumblist-item <?php echo $key==0?'active':'' ?>" 
                         href="#img<?php echo $key ?>">
                         <img src="<?php echo $photo['thumb'] ?>" alt="Product thumb">
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
              <!-- Product details-->
              <div class="col-lg-5 pt-4 pt-lg-0">
                <div class="product-details ms-auto pb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2"><a href="#reviews" data-scroll>
                      <div class="star-rating">
                      </div><span class="d-inline-block fs-sm text-body align-middle mt-1 ms-1"></span></a>
                  </div>
                  <div class="mb-3"><span class="h3 fw-normal text-accent me-1">$<?= $pro['Selling_Price'] ?></span>
                    </del><span class="badge bg-danger badge-shadow align-middle mt-n2">Sale</span>
                  </div>
                  <div class="fs-sm"><span class="text-heading fw-medium me-1">Name:</span><span class="text-muted" id="colorOption"><?= $pro['Name'] ?></span></div>
                  <div class="fs-sm mb-4"><span class="text-heading fw-medium me-1">Category:</span><span class="text-muted" id="colorOption"><?= $cat['Name'] ?></span></div>
                  <form action="AddToCartProcess.php" class="mb-grid-gutter" method="post">
                    <input type="hidden" name="ProductID" value="<?= $ProductID ?>">
                    <div class="d-flex justify-content-between align-items-center pb-1">
                      <label class="form-label" for="product-size">Quantity:</label>
                    </div>
                    <div class="mb-3 d-flex align-items-center">
                      <select name="Quantity" class="form-select me-3" style="width: 5rem;">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                      </select>
                      <button class="btn btn-primary btn-shadow d-block w-100" type="submit"><i class="ci-cart fs-lg me-2"></i>Add to Cart</button>
                    </div>
                  </form>
                  <!-- Product panels-->
                  <div class="accordion mb-4" id="productPanels">
                    <div class="accordion-item">
                      <h3 class="accordion-header"><a class="accordion-button" href="#productInfo" role="button" data-bs-toggle="collapse" aria-expanded="true" aria-controls="productInfo"><i class="ci-announcement text-muted fs-lg align-middle mt-n1 me-2"></i>Product info</a></h3>
                      <div class="accordion-collapse collapse show" id="productInfo" data-bs-parent="#productPanels">
                        <div class="accordion-body">
                          <h6 class="fs-sm mb-2">Description</h6>
                          <ul class="fs-sm ps-4">
                            <li><?= $pro['Description'] ?></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- Sharing-->
                  <label class="form-label d-inline-block align-middle my-2 me-3">Share:</label><a class="btn-share btn-twitter me-2 my-2" href="#"><i class="ci-twitter"></i>Twitter</a><a class="btn-share btn-instagram me-2 my-2" href="#"><i class="ci-instagram"></i>Instagram</a><a class="btn-share btn-facebook my-2" href="#"><i class="ci-facebook"></i>Facebook</a>
                </div>
              </div>
            </div>
          </div>
        </div>
    
<?php
  require_once('Footer.php');
?>
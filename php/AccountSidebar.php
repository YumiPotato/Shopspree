<?php
  $user = $_SESSION['user'];
?>

<aside class="col-lg-4 pt-4 pt-lg-0 pe-xl-5">
            <div class="bg-white rounded-3 shadow-lg pt-1 mb-5 mb-lg-0">
              <div class="d-md-flex justify-content-between align-items-center text-center text-md-start p-4">
                <div class="d-md-flex align-items-center">
                  <div class="img-thumbnail rounded-circle position-relative flex-shrink-0 mx-auto mb-2 mx-md-0 mb-md-0" style="width: 6.375rem;"><span class="badge bg-warning position-absolute end-0 mt-n2" data-bs-toggle="tooltip" title="UserID"><?= $user['UserID'] ?></span><img class="rounded-circle" src="../img/shop/account/avatar.jpg" alt="<?= $user['FName']. " " . $user['LName'] ?>"></div>
                  <div class="ps-md-3">
                    <h3 class="fs-base mb-0"><?= $user['FName']. " " . $user['LName'] ?></h3><span class="text-accent fs-sm"><?= $user['Email'] ?></span>
                  </div>
                </div><a class="btn btn-primary d-lg-none mb-2 mt-3 mt-md-0" href="#account-menu" data-bs-toggle="collapse" aria-expanded="false"><i class="ci-menu me-2"></i>Account menu</a>
              </div>
              <div class="d-lg-block collapse" id="account-menu">
                <div class="bg-secondary px-4 py-3">
                  <h3 class="fs-sm mb-0 text-muted">Dashboard</h3>
                </div>
                <ul class="list-unstyled mb-0">
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="Product.php"><i class="ci-bag opacity-60 me-2"></i>Products</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="AddProduct.php"><i class="ci-cloud-upload opacity-60 me-2"></i>Create Products</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="Category.php"><i class="ci-bag opacity-60 me-2"></i>Product Categories</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="AddCategory.php"><i class="ci-cloud-upload opacity-60 me-2"></i>Create Product Categories</a></li>
                </ul>
                <div class="bg-secondary px-4 py-3">
                  <h3 class="fs-sm mb-0 text-muted">My Account</h3>
                </div>
                <ul class="list-unstyled mb-0">
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="OrderHistory.php"><i class="ci-bag opacity-60 me-2"></i>My Orders</a></li>
                  <li class="border-bottom mb-0"><a class="nav-link-style d-flex align-items-center px-4 py-3" href="LogoutPage.php"><i class="ci-sign-out opacity-60 me-2"></i>Sign Out</a></li>
                </ul>
              </div>
            </div>
          </aside>
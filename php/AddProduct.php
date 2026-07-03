<?php
require_once('Functions.php');
protected_area();

$rows = db_select('category', 'ParentID = 0');
$categories = [];
foreach ($rows as $val) {
  $categories[$val['CategoryID']] = $val['Name'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $_SESSION['form']['value'] = $_POST;

  // === Validation Section ===
  $errors = [];

  // Check required text fields
  if (empty($_POST['Name'])) $errors[] = "Product name is required.";
  if (empty($_POST['Buying_Price']) || !is_numeric($_POST['Buying_Price'])) $errors[] = "Buying price must be a valid number.";
  if (empty($_POST['Selling_Price']) || !is_numeric($_POST['Selling_Price'])) $errors[] = "Selling price must be a valid number.";
  if (empty($_POST['CategoryID'])) $errors[] = "Please select a category.";
  if (empty($_POST['description'])) $errors[] = "Product description is required.";

  // Check at least one photo uploaded
  $hasPhoto = false;
  for ($i = 1; $i <= 6; $i++) {
    if (!empty($_FILES["photo_$i"]['name'])) {
      $hasPhoto = true;
      break;
    }
  }

  if (!$hasPhoto) {
    $errors[] = "Please upload at least one product photo.";
  }

  // If there are validation errors
  if (!empty($errors)) {
    $errorMessage = implode("<br>", $errors);
    alert('danger', $errorMessage);
    header('Location: AddProduct.php');
    exit;
  }

  // === File Upload and Database Insert ===
  $imgs = upload_images($_FILES);
  $data['Name'] = $_POST['Name'];
  $data['Buying_Price'] = $_POST['Buying_Price'];
  $data['Selling_Price'] = $_POST['Selling_Price'];
  $data['Photos'] = json_encode($imgs);
  $data['Description'] = $_POST['description'];
  $data['CategoryID'] = $_POST['CategoryID'];
  $data['UserID'] = $_SESSION['user']['UserID'];

  if (db_insert('product', $data)) {
    alert('success', 'Product created successfully!');
    unset($_SESSION['form']);
    header('Location: Product.php');
    exit;
  } else {
    alert('danger', 'Failed to create product, please try again!');
    header('Location: AddProduct.php');
    exit;
  }
}

require_once('Header.php');
?>

<div class="page-title-overlap bg-dark pt-4">
  <div class="container d-lg-flex justify-content-between py-2 py-lg-3">
    <div class="order-lg-2 mb-3 mb-lg-0 pt-lg-2">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-light flex-lg-nowrap justify-content-center justify-content-lg-start">
          <li class="breadcrumb-item"><a class="text-nowrap" href="HomePage.php"><i class="ci-home"></i>Home</a></li>
          <li class="breadcrumb-item text-nowrap"><a href="#">Dashboard</a></li>
          <li class="breadcrumb-item text-nowrap active" aria-current="page">Create Products</li>
        </ol>
      </nav>
    </div>
    <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
      <h1 class="h3 text-light mb-0">Create Products</h1>
    </div>
  </div>
</div>

<div class="container pb-5 mb-2 mb-md-4">
  <div class="row">
    <?php require_once('AccountSidebar.php') ?>
    <section class="col-lg-8 pt-lg-4 pb-4 mb-3">
      <div class="pt-2 px-4 ps-lg-0 pe-xl-5">
        <div class="d-sm-flex flex-wrap justify-content-between align-items-center pb-2">
          <h2 class="h3 py-2 me-2 text-center text-sm-start">Add New Product</h2>
        </div>

        <form action="AddProduct.php" method="post" enctype="multipart/form-data">
          <div class="mb-3 pb-2">

            <div class="row">
              <div class="col-md-12">
                <?= text_input([
                  'name' => 'Name',
                  'label' => 'Product Name',
                  'required' => true
                ]) ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <?= select_input([
                  'name' => 'CategoryID',
                  'label' => 'Category',
                  'required' => true
                ], $categories) ?>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mt-2">
                <?= text_input([
                  'name' => 'Buying_Price',
                  'label' => 'Buying Price',
                  'required' => true
                ]) ?>
              </div>
              <div class="col-md-6 mt-2">
                <?= text_input([
                  'name' => 'Selling_Price',
                  'label' => 'Selling Price',
                  'required' => true
                ]) ?>
              </div>
            </div>

            <?php for ($i = 1; $i <= 6; $i++): ?>
              <div class="row mt-3">
                <?php for ($i = 1; $i <= 6; $i++): ?>
                  <div class="col-md-6 mb-3">
                    <div class="form-group">
                      <label for="photo_<?= $i ?>">Product Photo <?= $i ?></label>
                      <input class="form-control" name="photo_<?= $i ?>" type="file" accept=".jpg,.jpeg,.png" <?= $i === 1 ? 'required' : '' ?>>
                    </div>
                  </div>
                <?php endfor; ?>
              </div>
            <?php endfor; ?>

            <div class="row mt-3">
              <div class="col-12">
                <div class="form-group">
                  <label for="description">Description</label>
                  <textarea name="description" id="description" class="form-control" required></textarea>
                </div>
              </div>
            </div>

          </div>
          <button class="btn btn-primary d-block w-100" type="submit">
            <i class="ci-cloud-upload fs-lg me-2"></i>Submit Product
          </button>
        </form>
      </div>
    </section>
  </div>
</div>

<?php
require_once('Footer.php');
?>

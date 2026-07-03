<?php
require_once('Functions.php');
protected_area();

$rows = db_select('category', 'ParentID = 0');
$categories = [];
$categories[0] = 'No Parent';
foreach ($rows as $val) {
  $categories[$val['CategoryID']] = $val['Name'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $_SESSION['form']['value'] = $_POST;

  // === Validation Section ===
  $errors = [];

  // Validate required fields
  if (empty($_POST['Name'])) $errors[] = "Category name is required.";
  if (empty($_POST['description'])) $errors[] = "Description is required.";

  // Check if at least one image is uploaded
  $hasPhoto = !empty($_FILES['photo']['name']);
  if (!$hasPhoto) {
    $errors[] = "Please upload a category image.";
  }

  // If there are any errors, show alert and redirect
  if (!empty($errors)) {
    $errorMessage = implode("<br>", $errors);
    alert('danger', $errorMessage);
    header('Location: AddCategory.php');
    exit;
  }

  // === Proceed if validation passed ===
  $imgs = upload_images($_FILES);
  $data['Name'] = $_POST['Name'];
  $data['Photo'] = json_encode($imgs);
  $data['ParentID'] = (int)($_POST['ParentID']);
  $data['Description'] = $_POST['description'];

  if (db_insert('category', $data)) {
    alert('success', 'Category created successfully!');
    unset($_SESSION['form']);
    header('Location: Category.php');
    exit;
  } else {
    alert('danger', 'Failed to create category, please try again!');
    header('Location: AddCategory.php');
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
          <li class="breadcrumb-item text-nowrap active" aria-current="page">Create Product Categories</li>
        </ol>
      </nav>
    </div>
    <div class="order-lg-1 pe-lg-4 text-center text-lg-start">
      <h1 class="h3 text-light mb-0">Create Product Categories</h1>
    </div>
  </div>
</div>

<div class="container pb-5 mb-2 mb-md-4">
  <div class="row">
    <?php require_once('AccountSidebar.php') ?>
    <section class="col-lg-8 pt-lg-4 pb-4 mb-3">
      <div class="pt-2 px-4 ps-lg-0 pe-xl-5">
        <div class="d-sm-flex flex-wrap justify-content-between align-items-center pb-2">
          <h2 class="h3 py-2 me-2 text-center text-sm-start">Add New Category</h2>
        </div>

        <form action="AddCategory.php" method="post" enctype="multipart/form-data">
          <div class="mb-3 pb-2">

            <!-- Category Name -->
            <?= text_input([
              'name' => 'Name',
              'label' => 'Category Name',
              'required' => true
            ]) ?>

            <!-- Category Image & Parent -->
            <div class="row mt-4">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="photo">Category Image</label>
                  <input class="form-control" name="photo" type="file" accept=".jpg,.jpeg,.png" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <?= select_input([
                    'name' => 'ParentID',
                    'label' => 'Parent Category'
                  ], $categories) ?>
                </div>
              </div>
            </div>

            <!-- Description -->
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
            <i class="ci-cloud-upload fs-lg me-2"></i>Submit Category
          </button>
        </form>
      </div>
    </section>
  </div>
</div>

<?php
require_once('Footer.php');
?>

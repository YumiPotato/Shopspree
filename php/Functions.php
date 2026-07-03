	<?php

	include ("DatabaseConnection.php");
	require_once ('ZebraImage.php');

	if (session_status() == PHP_SESSION_NONE) {
		session_start();
	}

	define('BASE_URL', 'http://localhost/209781_YUN%20AEINDARY%20OO_CP_GA_PROGRAM/php/HomePage.php');

	function asset_path($path) {
		if ($path == null || $path === '') {
			return $path;
		}
		if (preg_match('/^(https?:)?\/\//', $path) || strpos($path, '../') === 0 || strpos($path, '/') === 0) {
			return $path;
		}
		if (preg_match('/^(img|uploads|assets|css|js|vendor|fonts)\//', $path)) {
			return '../' . $path;
		}
		return $path;
	}

	function get_product($ProductID) {

		$sql = "SELECT * FROM product WHERE ProductID = $ProductID";

		global $dbConnect;
		$data['Product'] =  $dbConnect->query($sql)->fetch_assoc();
		$data['Category'] =  null;

		if ($data['Product'] != null) {
			$CategoryID = $data['Product']['CategoryID'];
			$sql = "SELECT * FROM category WHERE CategoryID = $CategoryID";
			$data['Category'] =  $dbConnect->query($sql)->fetch_assoc();
		}
		
		return $data;
	}

	function get_product_photos($json) {

		$img['src'] = asset_path("assets/no_image.jpg");
		$img['thumb'] = asset_path("assets/no_image.jpg");
		$photos[] = $img;

		if ($json == null) {
			return $photos;
		}
		if (strlen($json) < 4) {
			return $photos;
		}

		$objects = json_decode($json, true);
		if (empty($objects)) {
			return $photos;
		}
		foreach ($objects as &$object) {
			if (isset($object['src'])) {
				$object['src'] = asset_path($object['src']);
			}
			if (isset($object['thumb'])) {
				$object['thumb'] = asset_path($object['thumb']);
			}
		}
		return $objects;
		
	}

	function get_product_thumb($json) {

		$img = asset_path("assets/no_image.jpg");
		if ($json == null) {
			return $img;
		}
		if (strlen($img) < 4) {
			return $img;
		}
		$objects = json_decode($json);
		if (empty($objects)) {
			return $img;
		}
		if (!isset($objects[0]->thumb)) {
			return $img;
		}
		return asset_path($objects[0]->thumb);

	}

	function db_select($table, $condition = null) {
		
		$sql = "SELECT * FROM $table ";
		if($condition != null) {
			$sql .= " WHERE $condition ";
		}

		global $dbConnect;
		$res =  $dbConnect->query($sql);
		$rows = [];
		while($row = $res->fetch_assoc()) {
			$rows[] = $row;
		}
		return $rows;
	}

	function db_insert($table_name, $data) {

		$sql = "INSERT INTO $table_name ";
		$col_names = "(";
		$col_values = "(";

		$is_first = true;
		foreach ($data as $key => $value) {

			if ($is_first) {
				$is_first = false;
			}
			else {
				$col_names .= ",";
				$col_values .= ",";
			}

			$col_names .= $key;
			$get_type = gettype($value);
			if ($get_type == 'string') {
				$col_values .= "'$value'";
			}
			else {
				$col_values .= $value;
			}
			
		}

		$col_names .= ")";
		$col_values .= ")";
		$sql .= $col_names . " VALUES " . $col_values;

		global $dbConnect;
		if ($dbConnect->query($sql)) {
			return true;
		}
		else {
			return false;
		}
	}

	function create_thumb ($source, $target) {

		$image = new \stefangabos\Zebra_Image\Zebra_Image();
		$image->auto_handle_exif_orientation = true;
		$image->source_path = $source;
		$image->target_path = $target;
		$image->preserve_aspect_ratio = true;
		$image->enlarge_smaller_images = true;
		$image->preserve_time = true;

		$width = 1000;
		$height = 1000;
		$image->jpeg_quality = get_jpeg_quality(filesize($image->source_path));

		if (!$image->resize($width, $height, ZEBRA_IMAGE_CROP_CENTER)) {
			return $image->source_path;
		}
		else {
		 	return $image->target_path;
		}
	}

	function get_jpeg_quality($_size) {
		$size = ($_size / 100000);
		$qt = 50;
		if ($size > 5) {
			$qt = 10;
		}
		else if ($size > 4) {
			$qt = 13;
		}
		else if ($size > 2) {
			$qt = 15;
		}
		else if ($size > 1) {
			$qt = 17;
		}
		else if ($size > 0.8) {
			$qt = 50;
		}
		else if ($size > 0.5) {
			$qt = 80;
		}
		else {
			$qt = 90;
		}
		return $qt;
	}

	function upload_images($files) {

		ini_set('memory_limit', '512M');
		if ($files == null || empty($files)) {
			return [];
		}

		$upload_images = array();

		foreach ($files as $file) {

			if (isset($file['name']) &&
				isset($file['type']) &&
				isset($file['tmp_name']) &&
				isset($file['error']) &&
				isset($file['size'])) {

				$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
				$file_name = time() . "-" . rand(10000, 100000) . "." . $extension;
				$destination = __DIR__ . "/../uploads/" . $file_name;
				$thumb_destination = __DIR__ . "/../uploads/thumb_" . $file_name;
				
				$resource = move_uploaded_file($file['tmp_name'], $destination);
				if (!$resource) {
					continue;
				}

				$img['src'] = "../uploads/" . $file_name;
				$created_thumb = create_thumb($destination, $thumb_destination);
				$img ['thumb'] = $created_thumb === $thumb_destination ? "../uploads/thumb_" . $file_name : $img['src'];
				$upload_images[] = $img;
			}
		}

		return $upload_images;

	}

	function url($path = "/") {
		return BASE_URL . $path;
	}

	function protected_area(){
		if (!isset($_SESSION['user'])) {
			alert('warning', 'Unauthorized access! Login before you proceed.');
			header('Location: SignInUpPage.php');
			die();
		}
	}

	function is_logged_in() {
	    if (isset($_SESSION['user'])) {
	    	return true;
	    }
	    else {
	    	return false;
	    }
	}

	function logout() {
	    if (isset($_SESSION['user'])) {
	    	unset($_SESSION['user']);
	    }
	    alert('success', 'Logged out successfully!');
	    header('Location: HomePage.php');
	    die();
	}

	function alert($type, $message) {
		$_SESSION['alert']['type'] = $type;
		$_SESSION['alert']['message'] = $message;
	}

	function login_user($Email, $Password) {

		global $dbConnect;
		$SQL = "SELECT * FROM user WHERE Email = '{$Email}'";
		$Resource = $dbConnect->query($SQL);

		if ($Resource->num_rows < 1) {
			return false;
		}

		$Row = $Resource->fetch_assoc();

		if (!password_verify($Password, $Row['Password'])) {
			return false;
		}

		$_SESSION['user'] = $Row;

		return true;
	}

	function text_input($data) {

		$name = (isset($data['name'])) ? $data['name'] : "";
		$attributes = (isset($data['attributes'])) ? $data['attributes'] : "";
		$value = "";
		$error = "";
		$error_text = "";
		
		if (isset($_SESSION['form'])) {
			if (isset($_SESSION['form']['value'])) {
				if (isset($_SESSION['form']['value'][$name])) {
					$value = $_SESSION['form']['value'][$name];
				}
			}
		}

		if (isset($_SESSION['form'])) {
			if (isset($_SESSION['form']['error'])) {
				if (isset($_SESSION['form']['error'][$name])) {
					$error = $_SESSION['form']['error'][$name];
					$error_text = '<div class="form-text text-danger">'.$error.'</div>';
				}
			}
		}
		
		$label = (isset($data['label'])) ? $data['label'] : $name;
		$value = (isset($data['value'])) ? $data['value'] : $value;
		$error = (isset($data['error'])) ? $data['error'] : $error;

		return
			'<label class="form-label text-capitalize" for="'. $name . '">' .$label. '</label>
			<input name="' . $name . '" value="' . $value .'" class="form-control" type="text" id="'. $name .'" placeholder="' . $label . '"' .$attributes . '>' . $error_text;
	}

	function select_input($data, $options) {

		$name = (isset($data['name'])) ? $data['name'] : "";
		$attributes = (isset($data['attributes'])) ? $data['attributes'] : "";
		$value = "";
		$error = "";
		$error_text = "";
		
		if (isset($_SESSION['form'])) {
			if (isset($_SESSION['form']['value'])) {
				if (isset($_SESSION['form']['value'][$name])) {
					$value = $_SESSION['form']['value'][$name];
				}
			}
		}

		if (isset($_SESSION['form'])) {
			if (isset($_SESSION['form']['error'])) {
				if (isset($_SESSION['form']['error'][$name])) {
					$error = $_SESSION['form']['error'][$name];
					$error_text = '<div class="form-text text-danger">'.$error.'</div>';
				}
			}
		}
		
		$label = (isset($data['label'])) ? $data['label'] : $name;
		$value = (isset($data['value'])) ? $data['value'] : $value;
		
		$select_options = "";
		$selected = "";
		foreach ($options as $key => $val) {
			$selected = "";
			if ($key == $value) {
				$selected = "selected";
			}
			$select_options .= '<option value="' . $key . $selected . '">' . $val . '</option>';
		}
		$select_tag = '<select name="' . $name .'" ' . $selected . 'class="form-control form-select" type="text" id="'. $name . '"' . $attributes . '>' . $select_options . '</select>';

		return '<label class="form-label text-capitalize" for="' . $name . '">' . $label . '</label>' . $select_tag . $error_text;
	}

	function product_item_ui_1($pro) {

		$thumb = get_product_thumb($pro['Photos']);
		$catName = "Unknown";

	    if (!empty($pro['CategoryID'])) {
	        $cat = db_select("category", "CategoryID = {$pro['CategoryID']}");
	        if (!empty($cat)) {
	            $catName = $cat[0]['Name'];
	        }
	    }

		//can put anything inside of EOF
		$string = <<<EOF
			
			<div class="col-md-3 col-sm-2 px-2 mb-4">
                <div class="card product-card">
                  	<a class="card-img-top d-block overflow-hidden" href="SingleProductPage.php?ProductID={$pro['ProductID']}">
                    	<img src="{$thumb}" alt="Product">
                  	</a>
                  	<div class="card-body py-2">
                  		<a class="product-meta d-block fs-xs pb-1" href="#">$catName</a>
                    	<h3 class="product-title fs-sm">
                    		<a href="SingleProductPage.php?id={$pro['ProductID']}">{$pro['Name']}</a>
                    	</h3>
                    	<div class="d-flex justify-content-between">
                      		<div class="product-price"><span class="text-accent">$ {$pro['Selling_Price']}</span></div>
                    	</div>
                  	</div>
                  	<div class="card-body card-body-hidden">
                    	<a href="SingleProductPage.php?ProductID={$pro['ProductID']}" class="btn btn-primary btn-sm d-block w-100 mb-2" type="button">See Details</a>
                  	</div>
                </div>
                <hr class="d-sm-none">
            </div>
EOF;
		return $string;

	}

?>

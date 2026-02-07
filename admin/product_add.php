<?php
	require_once "../config.php";
	
	if ($_SERVER["REQUEST_METHOD"] === "POST") {
		if(isset($_POST['name']) && isset($_FILES['img']) && isset($_POST['price']) && isset($_POST['cat']) && isset($_POST['sub_cat']) && isset($_POST['qty']) && isset($_POST['des'])){
			$name = $_POST['name'];
			$price = $_POST['price'];
			$cat = $_POST['cat'];
			$sub_cat = $_POST['sub_cat'];
			$qty = $_POST['qty'];
			$des = $_POST['des'];
			
			$uploadDir = "../public/uploads/";
			$allowedTypes = ["jpg", "jpeg", "png", "gif", "pdf", "txt"];
			$maxSize = 2 * 1024 * 1024; // 2 MB
	
			$fileName = basename($_FILES["img"]["name"]);
			$fileSize = $_FILES["img"]["size"];
			$fileTmp  = $_FILES["img"]["tmp_name"];
			$fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
	
			// Create uploads folder if it doesn't exist
			if (!is_dir($uploadDir)) {
				mkdir($uploadDir, 0755, true);
			}
	
			// Validation
			if (!in_array($fileExt, $allowedTypes)) {
				echo "<script>
						alert('❌ File type not allowed.');
					</script>";
			} elseif ($fileSize > $maxSize) {
				echo "<script>
						alert('❌ File is too large (max 2MB).');
					</script>";
			} else {
				$newName = uniqid("upload_", true) . "." . $fileExt;
				$destination = $uploadDir . $newName;
	
				if (move_uploaded_file($fileTmp, $destination)) {
					$sql = mysqli_query($conn, "INSERT INTO `product`(`img`, `product_name`, `price`, `qty`, `discription`, `categories`, `sub_category`) VALUES('$newName', '$name', '$price', '$qty', '$des', '$cat', '$sub_cat')");	
					if($sql){
						echo "<script>alert('Data In')</script>";
					}
				} else {
					echo "<script>
							alert('❌ Error uploading file.');
						</script>";
				}
			}
		} else {
			echo "<script>
					alert('❌ No file selected.');
				</script>";
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Product Add - Fitcheck</title>
		<script src="https://cdn.tailwindcss.com"></script>
	</head>
	
	<body class="bg-gray-100 flex items-center justify-center min-h-screen">
	
		<div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">
	
			<h2 class="text-3xl font-bold text-center text-purple-700 mb-6">Add Products</h2>
	
			<form method="POST" enctype="multipart/form-data" class="space-y-4">
	
				<div>
					<label class="block text-gray-700 font-medium mb-1">Name</label>
					<input type="text" name="name" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
	
				<div>
					<label class="block text-gray-700 font-medium mb-1" for="file_input font-bold">Image</label>
					<input type="file" name="img" required aria-describedby="file_input_help"
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
					<p class="mt-1 text-sm text-gray-500 dark:text-gray-300" id="file_input_help"></p>
				</div>
	
				<div>
					<label class="block text-gray-700 font-medium mb-1">Price</label>
					<input type="text" name="price" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
				
				<div>
					<label class="block text-gray-700 font-medium mb-1">Category</label>
					<input type="text" name="cat" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
				
				<div>
					<label class="block text-gray-700 font-medium mb-1">Sub Category</label>
					<input type="text" name="sub_cat" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
				
				<div>
					<label class="block text-gray-700 font-medium mb-1">Quantity</label>
					<input type="text" name="qty" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
				
				<div>
					<label class="block text-gray-700 font-medium mb-1">Description</label>
					<input minlength="6" type="text" name="des" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
	
				<!-- Sign Up Button -->
				<button type="submit"
						class="w-full bg-purple-600 hover:bg-purple-500 text-white py-3 rounded-lg font-semibold
							transition">
					Add
				</button>
	
			</form>
	
		</div>
	
	</body>
</html>
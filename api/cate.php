<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['action'])){
		$action = $data['action'];
		$input1 = $data['input1'];
		$input2 = $data['input2'];
		$email = $_SESSION['user'];
		
		if($action == "all"){
			$sql = mysqli_query($conn, "SELECT * FROM `product`");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "under"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `price` BETWEEN 100 AND 2000");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "mid"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `price` BETWEEN 3000 AND 8000");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "high"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `price` BETWEEN 15000 AND 60000");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "enter"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `price` BETWEEN $input1 AND $input2");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "men"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Men'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "women"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Women'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "kids"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Kids'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		}if($action == "acc"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `sub_category` = 'Accessories'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "clo"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Men' AND `sub_category` = 'Clothing'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "sh"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Men' AND `sub_category` = 'Shoes'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "wat"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Men' AND `sub_category` = 'Watch'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "wclo"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Women' AND `sub_category` = 'Clothing'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "wsh"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Women' AND `sub_category` = 'Shoes'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "wwat"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Women' AND `sub_category` = 'Watch'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		}if($action == "kclo"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Kids' AND `sub_category` = 'Clothing'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "ksh"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Kids' AND `sub_category` = 'Shoes'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "kwat"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Kids' AND `sub_category` = 'Watch'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		} if($action == "m"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Men' AND `sub_category` = 'Accessories'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		}if($action == "w"){
			$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `categories` = 'Women' AND `sub_category` = 'Accessories'");
			if(mysqli_num_rows($sql) > 0){
				while($row = mysqli_fetch_assoc($sql)){
?>
						<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
									hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
							<div class="overflow-hidden rounded-md">
								<img src="public/uploads/<?php echo $row['img']; ?>"
									class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
							</div>
							<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
							<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
							<button id="a<?php echo $row['id']; ?>" onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
								Add to Cart
							</button>
						</div>
<?php		
				}
			}
		}
	}
?>
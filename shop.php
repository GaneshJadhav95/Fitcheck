<?php
    require_once "config.php";
    require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Fitcheck - Shop</title>
		<script src="https://cdn.tailwindcss.com"></script>
		<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>

		<link rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	</head>
	
	<body class="bg-gray-50">
	
		<!-- NAVBAR -->
		<?php echo nav(); ?>
		
		<section id="products" class="max-w-7xl mx-auto py-2 px-6">	
			<div id="dis" class="grid grid-cols-2 md:grid-cols-4 gap-6"></div>
		</section>
		
		<div class="max-w-7xl mx-auto px-6 py-10">
			
			<!-- PAGE TITLE -->
			<h1 class="text-4xl font-bold text-gray-900 mb-6">Shop</h1>
	
			<!-- FILTERS -->
			<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
	
				<div class="bg-white shadow p-5 rounded-lg">
					<h2 class="text-lg font-semibold mb-3">Categories</h2>
					<ul class="space-y-2 text-gray-700">
						<li><button onclick="cat('all')" class="hover:text-purple-600">All</button></li>
						<li><button onclick="cat('men')" class="hover:text-purple-600">Men</button></li>
						<ul id="b1" class="hidden ml-2 text-gray-700">
							<li><button onclick="cat('clo')" class="hover:text-purple-600">Clothing</button></li>
							<li><button onclick="cat('sh')" class="hover:text-purple-600">Shoes</button></li>
							<li><button onclick="cat('wat')" class="hover:text-purple-600">Watch</button></li>
						</ul>
						<li><button onclick="cat('women')" class="hover:text-purple-600">Women</button></li>
						<ul id="b2" class="hidden ml-2 text-gray-700">
							<li><button onclick="cat('wclo')" class="hover:text-purple-600">Clothing</button></li>
							<li><button onclick="cat('wsh')" class="hover:text-purple-600">Shoes</button></li>
							<li><button onclick="cat('wwat')" class="hover:text-purple-600">Watch</button></li>
						</ul>
						<li><button onclick="cat('kids')" class="hover:text-purple-600">Kids</button></li>
						<ul id="b3" class="hidden ml-2 text-gray-700">
							<li><button onclick="cat('kclo')" class="hover:text-purple-600">Clothing</button></li>
							<li><button onclick="cat('ksh')" class="hover:text-purple-600">Shoes</button></li>
							<li><button onclick="cat('kwat')" class="hover:text-purple-600">Watch</button></li>
						</ul>
						<li><button onclick="cat('acc')" class="hover:text-purple-600">Accessories</button></li>
						<ul id="b4" class="hidden ml-2 text-gray-700">
							<li><button onclick="cat('m')" class="hover:text-purple-600">Men</button></li>
							<li><button onclick="cat('w')" class="hover:text-purple-600">Women</button></li>
						</ul>
					</ul>
					
					<h2 class="text-lg mt-8 font-semibold mb-3">Price</h2>
					<ul class="space-y-2 text-gray-700">
						<li><button onclick="cat('under')" class="hover:text-purple-600">Under ₹2000</button></li>
						<li><button onclick="cat('mid')" class="hover:text-purple-600">₹3000 - ₹8000</button></li>
						<li><button onclick="cat('high')" class="hover:text-purple-600">₹15000 - ₹60000</button></li>
					</ul>
					
					<h2 class="text-lg mt-8 font-semibold mb-3">Custom Price</h2>
					<div class="flex items-center w-full gap-2">
						<input id="price_num1"
							type="number" 
							placeholder="Price"
							class="w-full border border-gray-300 rounded-md py-2 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
						>
						<input id="price_num2"
							type="number" 
							placeholder="Price"
							class="w-full border border-gray-300 rounded-md py-2 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
						>
					</div>
					<button onclick="cat('enter')" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">Enter</button>
				</div>
				
				<div id="pr" class="md:col-span-3 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 gap-6">
						<?php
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
					?>
				</div>
	
			</div>
	
		</div>
	
		<!-- FOOTER -->
		<?php echo footer(); ?>
		<script src="scripts/index.js"></script>
	</body>
</html>
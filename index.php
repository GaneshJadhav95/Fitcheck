<?php
    require_once "config.php";
    require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	$email = $_SESSION['user'];
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Fitcheck - Online Clothing Store</title>
		<script src="https://cdn.tailwindcss.com"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
		<link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />

		<!-- AOS Animation -->
		<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	</head>
	
	<body class="bg-gray-50">
	
		<!-- NAVBAR -->
		<div data-aos="fade-down" data-aos-duration="1000">
			<?php echo nav(); ?>
		</div>
		
		<section id="products" class="max-w-7xl mx-auto py-2 px-6">	
			<div id="dis" class="grid grid-cols-2 md:grid-cols-4 gap-6"></div>
		</section>
		
	
		<!-- HERO SECTION -->
		<section class="relative h-[500px] bg-cover bg-center flex items-center"
			style="background-image: url('https://images.unsplash.com/photo-1490481651871-ab68de25d43d?q=80&w=1470');">
	
			<div class="bg-black bg-opacity-50 absolute inset-0"></div>
	
			<div class="relative max-w-4xl mx-auto text-white px-6"
				data-aos="fade-right"
				data-aos-duration="1200">
	
				<h2 class="text-4xl md:text-6xl font-bold">Upgrade Your Style</h2>
				<p class="mt-4 text-lg md:text-xl font-light">Discover the latest trends in fashion with Fitcheck.</p>
	
				<a href="shop.php"
				class="mt-6 inline-block bg-purple-600 hover:bg-purple-500 text-white font-semibold py-3 px-6 rounded-md transform transition duration-300 hover:scale-110 hover:shadow-lg">
					Shop Now
				</a>
			</div>
		</section>
	
	
		<!-- CATEGORIES -->
		<section id="categories" class="max-w-7xl mx-auto py-14 px-6">
			<h2 class="text-3xl font-bold text-gray-800 mb-8 text-center" data-aos="fade-up">Shop By Category</h2>
	
			<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
	
				<!-- Category -->
				<a href="shop.php">
					<div class="relative rounded-xl overflow-hidden shadow-md group cursor-pointer" data-aos="zoom-in">
						<img src="https://img0.junaroad.com/uiproducts/15651729/zoom_0-1709818329.jpg"
							class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-110">
						<div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-50 transition duration-300 
									flex items-center justify-center">
							<p class="text-white text-lg font-semibold group-hover:scale-110 transition">Men</p>
						</div>
					</div>
				</a>
				<a href="shop.php">
					<div class="relative rounded-xl overflow-hidden shadow-md group cursor-pointer" data-aos="zoom-in" data-aos-delay="100">
						<img src="https://img0.junaroad.com/uiproducts/18527323/zoom_0-1715150363.jpg"
							class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-110">
						<div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-50 transition flex 
									items-center justify-center">
							<p class="text-white text-lg font-semibold group-hover:scale-110 transition">Women</p>
						</div>
					</div>
				</a>
				<a href="shop.php">
					<div class="relative rounded-xl overflow-hidden shadow-md group cursor-pointer" data-aos="zoom-in" data-aos-delay="200">
						<img src="https://img0.junaroad.com/uiproducts/21533693/zoom_0-1729689391.jpg"
							class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-110">
						<div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-50 transition flex 
									items-center justify-center">
							<p class="text-white text-lg font-semibold group-hover:scale-110 transition">Kids</p>
						</div>
					</div>
				</a>
				<a href="shop.php">
					<div class="relative rounded-xl overflow-hidden shadow-md group cursor-pointer" data-aos="zoom-in" data-aos-delay="300">
						<img src="https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcT9dJBmDgvJ7ylUrq8kXXhNgvSl26XnNU7PsxcfcqRyxFzleAzR6o0595mlsODSF2hBsTHvqQXXgjjYHtkemg21YnhcNJqdnZxK2wZOTDM"
							class="w-full h-40 object-cover transition-transform duration-500 group-hover:scale-110">
						<div class="absolute inset-0 bg-black bg-opacity-30 group-hover:bg-opacity-50 transition flex 
									items-center justify-center">
							<p class="text-white text-lg font-semibold group-hover:scale-110 transition">Accessories</p>
						</div>
					</div>
				</a>
			</div>
		</section>
		
		
		<!-- FEATURED PRODUCTS -->
		<section id="products" class="max-w-7xl mx-auto py-14 px-6">
			<h2 class="text-3xl font-bold text-gray-800 mb-8 text-center" data-aos="fade-up">Featured Products</h2>
	
			<div class="grid grid-cols-2 md:grid-cols-4 gap-6">
				<?php
					$sql = mysqli_query($conn, "SELECT * FROM `product` Limit 4");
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
						<?php
							$p_id = $row['id'];
							$check = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email' AND `product_id` = '$p_id'");
							
							if(mysqli_num_rows($check) > 0){
						?>
						<button disabled class="mt-3 bg-purple-200 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
							Already added to cart
						</button>
						<?php
							}else{
						?>
						<button id="a<?php echo $row['id']; ?>"  onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
							Add to Cart
						</button>
						<?php
							}
						?>
					</div>
				<?php
						}
					}
				?>
			</div>
		</section>
		
		<!-- PROMO BANNER -->
		<section class="bg-purple-700 text-white py-14 text-center"
				data-aos="fade-up"
				data-aos-duration="1000">
	
			<h2 class="text-3xl font-bold">Get 20% Off Your First Order</h2>
			<p class="mt-2 text-lg">Use code <strong>FIT20</strong> at checkout</p>
	
			<a href="shop.php"
			class="mt-4 inline-block bg-white text-purple-700 font-semibold py-2 px-6 rounded-md 
					transform transition duration-300 hover:scale-125 hover:bg-gray-100 hover:shadow-xl">
				Shop Now
			</a>
		</section>
	
		<!-- FOOTER -->
		<div data-aos="fade-up">
			<?php echo footer(); ?>
		</div>
	
	
		<!-- AOS Script -->
		<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

		<script src="scripts/index.js"></script>
		<script>
			AOS.init({
				once: true,
				duration: 900
			});
		</script>
	</body>
</html>
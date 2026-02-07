<?php
	require_once "config.php";
	require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
	
	$email = $_SESSION['user'];
	
	if(isset($_GET['id'])){
		$remove = $_GET['id'];
		$sql = mysqli_query($conn, "DELETE FROM `cart` WHERE `product_id` = '$remove'");
		$count = mysqli_query($conn, "SELECT COUNT(qty) AS cart_count FROM `cart` WHERE `email` = '$email'");
		$cart = mysqli_fetch_assoc($count);
		$_SESSION['cart_count'] = $cart['cart_count'];
	}
	
	$sum = mysqli_query($conn, "SELECT SUM(total) AS total FROM `cart` WHERE `email` = '$email'");
	$row = mysqli_fetch_assoc($sum);
	$total = $row['total'] == null ? 0 : $row['total'];
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Fitcheck - Cart</title>
		<script src="https://cdn.tailwindcss.com"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	</head>
	<body class="bg-gray-100">
		<!-- NAVBAR -->
		<?php echo nav(); ?>
	
		<!-- MAIN CART CONTAINER -->
		<div class="max-w-7xl mx-auto px-6 py-10">
			<h2 class="text-3xl font-bold text-gray-800 mb-6">Your Cart</h2>
			<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
				<!-- CART ITEMS -->
				<div class="lg:col-span-2 space-y-6">
					<?php 
						$sql = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email'");
							while($row = mysqli_fetch_assoc($sql)){
								$prod_id = $row['product_id'];
								$pro = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$prod_id' LIMIT 1");
								$check = mysqli_fetch_assoc($pro);
					?>
						<div class="bg-white shadow-md rounded-xl p-5 flex items-center space-x-4 hover:-translate-y-1 
									transition-all duration-300">
		
							<img src="public/uploads/<?php echo $check['img']; ?>"
								class="w-32 h-32 object-cover rounded-lg">
		
							<div class="flex-1">
								<h3 class="text-xl font-bold text-gray-800"><?php echo $check['product_name']; ?></h3>
								<p class="text-gray-600 text-sm"><?php echo $check['discription']; ?></p>
		
								<div class="flex items-center mt-4 space-x-3">
									<button data-add="<?php echo $check['id']; ?>" onclick="add(this, 'sub')" class="px-3 py-1 bg-gray-200 rounded">-</button>
									<span id="dis<?php echo $check['id']; ?>" class="font-bold text-lg"><?php echo $row['qty']; ?></span>
									<button data-add="<?php echo $check['id']; ?>" onclick="add(this, 'add')" class="px-3 py-1 bg-gray-200 rounded">+</button>
								</div>
							</div>
		
							<div class="text-right">
								<p class="text-lg font-bold text-gray-800">₹<?php echo $check['price']; ?></p>
								<a class="text-red-500 mt-2 text-sm hover:underline" href="cart.php?id=<?php echo $check['id']; ?>">Remove</a>
							</div>
		
						</div>
					<?php
						}
					?>
				</div>
	
				<!-- ORDER SUMMARY -->
				<div class="bg-white shadow-lg rounded-xl p-6 h-fit">
	
					<h3 class="text-2xl font-bold text-gray-800 mb-4">Order Summary</h3>
	
					<div class="space-y-3 text-gray-700">
						<div class="flex justify-between">
							<span>Subtotal</span>
							<span>₹<a id="subtotal"><?php echo $total; ?></a></span>
						</div>
	
						<div class="flex justify-between">
							<span>Shipping</span>
							<span>₹99</span>
						</div>
	
						<div class="flex justify-between font-semibold text-lg border-t pt-3">
							<span>Total</span>
							<span>₹<a id="total"><?php echo $total + 99; ?></a></span>
						</div>
					</div>
					
					<form action="api/checkout_action.php" method="POST">
						<button type="submit" class="mt-6 w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg text-lg font-semibold">
							Checkout
						</button>
					</form>
	
				</div>
	
			</div>
	
		</div>
		<!-- FOOTER -->
		<?php echo footer(); ?>
		<script src="scripts/cart.js"></script>
	</body>
</html>
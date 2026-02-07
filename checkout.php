<?php
    require_once "config.php";
    require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
	
	$email = $_SESSION['user'];
	$sum = mysqli_query($conn, "SELECT SUM(total) AS total FROM `cart` WHERE `email` = '$email'");
	$row = mysqli_fetch_assoc($sum);
	$total = $row['total'] == null ? 0 : $row['total'];
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Checkout - Fitcheck</title>
	
		<!-- Tailwind -->
		<script src="https://cdn.tailwindcss.com"></script>
	
		<!-- Icons -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
	</head>
	
	<body class="bg-gray-100">
		<?php echo nav(); ?>
		<section class="max-w-6xl mx-auto p-6 mt-10">
			<h1 class="text-4xl font-bold text-purple-700 mb-8 text-center">Checkout</h1>
	
			<div class="grid md:grid-cols-2 gap-10">
	
				<!-- LEFT: SHIPPING DETAILS -->
				<div class="bg-white p-8 rounded-2xl shadow-lg">
	
					<h2 class="text-2xl font-semibold text-gray-800 mb-4">Shipping Information</h2>
	
					<form class="space-y-5" method="POST" action="api/payment_info.php">
	
						<input name="name" type="text" placeholder="Full Name"
							class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none" />
	
						<input name="contact" type="text" placeholder="Phone Number"
							class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none" />
	
						<textarea name="address" rows="4" placeholder="Full Address (House No, Street, Area, PIN)"
							class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-purple-600 outline-none"></textarea>
	
						
		
						<!-- PAYMENT METHOD -->
						<h2 class="text-2xl font-semibold text-gray-800 mt-8 mb-4">Payment Method</h2>
		
						<div class="space-y-3">
		
							<!-- CARD -->
							<label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:border-purple-600">
								<input type="radio" name="payment" value="Card" class="w-5 h-5" />
								<span class="font-medium text-gray-700">Credit / Debit Card</span>
							</label>
		
							<!-- UPI -->
							<label name="upi" class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:border-purple-600">
								<input type="radio" name="payment" value="UPI" class="w-5 h-5" />
								<span class="font-medium text-gray-700">UPI (Google Pay, PhonePe, Paytm)</span>
							</label>
		
							<!-- COD -->
							<label class="flex items-center space-x-3 p-3 border rounded-lg cursor-pointer hover:border-purple-600">
								<input type="radio" value="COD" name="payment" class="w-5 h-5" />
								<span class="font-medium text-gray-700">Cash on Delivery (COD)</span>
							</label>
		
						</div>
		
						<button type="submit" class="w-full bg-purple-700 text-white font-semibold py-3 mt-6 rounded-lg hover:bg-purple-800 transition">
							Place Order
						</button>
					</form>
				</div>
	
				<!-- RIGHT: ORDER SUMMARY -->
				<div class="bg-white p-8 rounded-2xl shadow-lg">
	
					<h2 class="text-2xl font-semibold text-gray-800 mb-4">Order Summary</h2>
	
					<!-- PRODUCT LIST -->
					<div class="space-y-5">
						<?php
							$sql = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email'");
							while($row = mysqli_fetch_assoc($sql)){
								$prod_id = $row['product_id'];
								$pro = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$prod_id' LIMIT 1");
								$check = mysqli_fetch_assoc($pro);
						?>
						<div class="flex items-center justify-between border-b pb-4">
							<div class="flex items-center space-x-4">
								<img src="public/uploads/<?php echo $check['img']; ?>"
									class="w-16 h-16 rounded" />
								<div>
									<h3 class="font-semibold text-gray-800"><?php echo $check['product_name']; ?></h3>
									<p class="text-gray-600 text-sm">Qty: <?php echo $row['qty']; ?></p>
								</div>
							</div>
							<span class="font-semibold text-gray-800">₹<?php echo $check['price']; ?></span>
						</div>
						<?php
							}
						?>
					</div>
	
					<!-- PRICE SUMMARY -->
					<div class="mt-8 space-y-3 text-gray-700">
						<div class="flex justify-between">
							<p class="font-medium">Subtotal</p>
							<p>₹<?php echo $total; ?></p>
						</div>
	
						<div class="flex justify-between">
							<p class="font-medium">Shipping</p>
							<p class="text-green-600">₹99</p>
						</div>
	
						<div class="flex justify-between text-xl font-bold text-gray-800 mt-3">
							<p>Total</p>
							<p>₹<?php echo $total + 99; ?></p>
						</div>
					</div>
	
				</div>
	
			</div>
	
		</section>
		<?php echo footer(); ?>
	</body>
</html>

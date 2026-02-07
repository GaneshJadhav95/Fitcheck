<?php
	require_once "config.php";
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<title>Payment Successful</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<script src="https://cdn.tailwindcss.com"></script>
	</head>
	<body class="bg-gray-100 flex items-center justify-center min-h-screen">
	
		<div class="bg-white rounded-2xl shadow-lg p-10 max-w-md w-full text-center">
	
			<!-- Success Icon -->
			<div class="flex justify-center mb-6">
				<div class="bg-green-100 text-green-600 rounded-full p-5">
					<svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
							d="M5 13l4 4L19 7" />
					</svg>
				</div>
			</div>
	
			<!-- Text -->
			<h1 class="text-3xl font-bold text-gray-800 mb-2">
				Payment Successful 🎉
			</h1>
	
			<p class="text-gray-600 mb-6">
				Thank you for your purchase!  
				Your order has been placed successfully.
			</p>
	
			<!-- Buttons -->
			<div class="space-y-3">
				<a href="index.php"
				class="block w-full bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg font-semibold transition">
					Continue Shopping
				</a>
	
				<!--<a href="index.php"
				class="block w-full bg-gray-200 hover:bg-gray-300 text-gray-800 py-3 rounded-lg font-semibold transition">
					Continue Shopping
				</a>-->
			</div>
	
		</div>
	
	</body>
</html>
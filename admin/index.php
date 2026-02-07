<?php
	require_once '../config.php';
	require_once "../core/layout/aside.php";
	if($_SESSION['admin'] == null){
		header("Location: login.php");
	}
	
	$user = mysqli_query($conn, "SELECT * FROM `user`");
	$count = mysqli_num_rows($user);
	
	$product = mysqli_query($conn, "SELECT * FROM `product`");
	$count2 = mysqli_num_rows($product);
	
	$orders = mysqli_query($conn, "SELECT * FROM `orders`");
	$count3 = mysqli_num_rows($orders);
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<title>Admin Dashboard</title>
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<script src="https://cdn.tailwindcss.com"></script>
	</head>
	<body class="bg-gray-100">
		<div class="flex min-h-screen">
			<!-- Sidebar -->
			<?php echo aside();?>
			
			<!-- Main Content -->
			<main class="flex-1 p-6">
			
				<h1 class="text-2xl font-bold mb-6">Dashboard</h1>
			
				<!-- Stats Cards -->
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
					
					<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
						<div>
						<p class="text-gray-500">Total Users</p>
						<h2 class="text-3xl font-bold"><?php echo $count; ?></h2>
						</div>
						<span class="text-4xl">👤</span>
					</div>
					
					<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
						<div>
						<p class="text-gray-500">Total Products</p>
						<h2 class="text-3xl font-bold"><?php echo $count2; ?></h2>
						</div>
						<span class="text-4xl">📦</span>
					</div>
					
					<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
						<div>
						<p class="text-gray-500">Total Orders</p>
						<h2 class="text-3xl font-bold"><?php echo $count3; ?></h2>
						</div>
						<span class="text-4xl">🛒</span>
					</div>
			
				</div>
			
				<!-- Chart -->
				<div class="bg-white rounded-xl shadow p-6 mb-6">
					<h2 class="text-lg font-semibold mb-4">Orders Overview</h2>
					<div class="h-64">
						<canvas id="ordersChart"></canvas>
					</div>
				</div>
			</main>
		</div>	
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<script src="../scripts/admin-index.js"></script>
	</body>
</html>
<?php
	require_once '../config.php';
	require_once "../core/layout/aside.php";
	if($_SESSION['admin'] == null){
		header("Location: login.php");
	}
	
	require_once "../api/product-filter.php";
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
				<?php
				$count = count($mydata);
				for($i = 0; $i < $count; $i++){
				?>
				<div class="bg-white mt-5 rounded-xl shadow p-6">
					<div class="flex-auto">
						<h2 class="text-lg font-semibold mb-4">Category <?php echo $mydata[$i]['categories']; ?></h2>
					</div>
					<div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
						
						<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
							<div>
							<p class="text-gray-500">Average Price</p>
							<h2 class="text-3xl font-bold" id="avg">₹<?php echo $mydata[$i]['average']; ?></h2>
							</div>
						</div>
						
						<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
							<div>
							<p class="text-gray-500">Max Price</p>
							<h2 class="text-3xl font-bold">₹<?php echo $mydata[$i]['max']; ?></h2>
							</div>
						</div>
						
						<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
							<div>
							<p class="text-gray-500">Min Price</p>
							<h2 class="text-3xl font-bold">₹<?php echo $mydata[$i]['min']; ?></h2>
							</div>
						</div>
						
						<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
							<div>
							<p class="text-gray-500">Total Price</p>
							<h2 class="text-3xl font-bold">₹<?php echo $mydata[$i]['total']; ?></h2>
							</div>
						</div>
						
						<div class="bg-white rounded-xl shadow p-6 flex justify-between items-center">
							<div>
							<p class="text-gray-500">Total Products</p>
							<h2 class="text-3xl font-bold"><?php echo $mydata[$i]['count']; ?></h2>
							</div>
						</div>
					</div>
				</div>
				<?php
				}
				?>
			</main>
		</div>
	</body>
</html>
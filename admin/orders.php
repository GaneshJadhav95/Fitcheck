<?php
	require_once '../config.php';
	require_once "../core/layout/aside.php";
	if($_SESSION['admin'] == null){
		header("Location: login.php");
	}
	
	$admin = $_SESSION['admin'];
	$t = mysqli_query($conn, "SELECT SUM(subtotal) AS subtotal FROM `orders` WHERE `email` = '$admin'");
	$row = mysqli_fetch_assoc($t);
	$total = $row['subtotal'] == null ? 0 : $row['subtotal'];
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
				<div class="bg-white rounded-xl shadow p-6">
					<h2 class="text-lg font-semibold mb-4">Recent Orders</h2>
					<input type="text" id="searchBar" onkeyup="searchTable()" class="mb-4 mt-2 p-2 w-full border rounded" placeholder="Search by name or email...">
					<table class="w-full border-collapse">
						<thead>
						<tr class="bg-gray-200 text-left">
							<th class="p-3">Name</th>
							<th class="p-3">Email</th>
							<th class="p-3">Contact</th>
							<th class="p-3">Address</th>
							<th class="p-3">Product Name</th>
							<th class="p-3">Payment Method</th>
							<th class="p-3">Qty</th>
							<th class="p-3">Price</th>
						</tr>
						</thead>
						<tbody id="ab">
							<?php 
								$sql = mysqli_query($conn, "SELECT * FROM `orders` WHERE `email` = '$admin'");
								if(mysqli_num_rows($sql) > 0){
									while($row = mysqli_fetch_assoc($sql)){
										$id = $row['product_id'];
										$sq = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$id'");
										$d = mysqli_fetch_assoc($sq);
							?>
								<tr class="border-b">
									<td class="p-3"><?php echo $row['name']; ?></td>
									<td class="p-3"><?php echo $row['email']; ?></td>
									<td class="p-3"><?php echo $row['contact']; ?></td>
									<td class="p-3"><?php echo $row['address']; ?></td>
									<td class="p-3"><?php echo isset($d['product_name']) ? $d['product_name'] : 'Not Provided'; ?></td>
									<td class="p-3">
										<?php echo $row['payment_method']; ?>
									</td>
									<td class="p-3">
										<?php echo $row['qty']; ?>
									</td>
									<td class="p-3">
										₹<?php echo $row['subtotal'] / $row['qty']; ?>
									</td>
								</tr>
							<?php
									}
								}
							?>
						</tbody>
						<tbody>
							<tr class="border-b">
								<td class="p-3 font-bold">Total</td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold"></td>
								<td class="p-3 font-bold">₹<?php echo $total; ?></td>
							</tr>
						</tbody>
					</table>
				</div>
			
			</main>
		</div>	
		<script>
			let a = [];
			async function search(){
				try{
					let input = document.getElementById("searchBar").value;
					
					const response = await fetch(`../api/orders-search.php`, {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json'
						},
						body: JSON.stringify({
							input: input,
						}) 
					});
		
					const data = await response.text();
					a.push(data);
					document.getElementById("ab").innerHTML = data;
				}catch(error){
					console.log("Error" + error);
				}
			}
			
			document.getElementById("searchBar").addEventListener("keydown", function (event) {
				let key = event.key;
				
				if(key.match(/^[a-z ]$/)){
					search();
				}if(key === "Backspace"){
					a.pop();
					document.getElementById("ab").innerHTML = a;
				}
			});
		</script>
	</body>
</html>
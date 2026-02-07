<?php
	require_once '../config.php';
	require_once "../core/layout/aside.php";
	if($_SESSION['admin'] == null){
		header("Location: login.php");
	}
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
					<div class="flex-auto">
						<h2 class="text-lg font-semibold mb-4">Products</h2>
						<a href="product_add.php">
							<button
								class="w-full bg-purple-600 hover:bg-purple-500 text-white py-3 rounded-lg font-semibold
									transition">
								+Add Product
							</button>
						</a>
						<input type="text" id="searchBar" onkeyup="searchTable()" class="mb-4 mt-8 p-2 w-full border rounded" placeholder="Search by name or email...">
					</div>
					<table class="mt-5 w-full border-collapse">
						<thead>
						<tr class="bg-gray-200 text-left">
							<th class="p-3">Image</th>
							<th class="p-3">Product Name</th>
							<th class="p-3">Price</th>
							<th class="p-3">Qty</th>
							<th class="p-3">Categories</th>
							<th class="p-3">Sub Category</th>
							<th class="p-3">Action</th>
						</tr>
						</thead>
						<tbody id="a">
							<?php 
								$sql = mysqli_query($conn, "SELECT * FROM `product`");
								if(mysqli_num_rows($sql) > 0){
									while($row = mysqli_fetch_assoc($sql)){
							?>
								<tr class="border-b">
									<td class="p-3"><img style="height:100px; width:100px;" src="../public/uploads/<?php echo $row['img']; ?>"></td>
									<td class="p-3"><?php echo $row['product_name']; ?></td>
									<td class="p-3">₹<?php echo $row['price']; ?></td>
									<td class="p-3"><?php echo $row['qty']; ?></td>
									<td class="p-3">
										<?php echo $row['categories']; ?>
									</td>
									<td class="p-3">
										<?php echo $row['sub_category']; ?>
									</td>
									<td class="p-3">
										<button data-status="<?php echo $row['id']; ?>" onclick="status(this, 'del')" class="px-3 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">
											Delete
										</button>
									</td>
								</tr>
							<?php
									}
								}
							?>
						</tbody>
					</table>
				</div>
			
			</main>
		</div>	
		<script>
			async function status(btn, action){
				try{
					let id = btn.dataset.status;
					const api = await fetch(`../api/product.php`, {
						method: 'POST',
						headers: {
							'Content-Type' : 'application/json'
						},
						body: JSON.stringify({
							id: id,
							action: action
						})
					});
					const data = await api.text();
				}catch(error){
					console.log("Error" + error);
				}
			}
			
			let a = [];
			async function search(){
				try{
					let input = document.getElementById("searchBar").value;
					
					const response = await fetch(`../api/product-search.php`, {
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
					document.getElementById("a").innerHTML = data;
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
					document.getElementById("a").innerHTML = a;
				}
			});
		</script>
	</body>
</html>
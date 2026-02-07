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
					<h2 class="text-lg font-semibold mb-4">Users</h2>
					
					<input type="text" id="searchBar" onkeyup="searchTable()" class="mb-4 p-2 w-full border rounded" placeholder="Search by name or email...">

					<table class="w-full border-collapse">
						<thead>
						<tr class="bg-gray-200 text-left">
							<th class="p-3">Image</th>
							<th class="p-3">Name</th>
							<th class="p-3">Email</th>
							<th class="p-3">Contact</th>
							<th class="p-3">City</th>
							<th class="p-3">Status</th>
							<th class="p-3">Action</th>
						</tr>
						</thead>
						<tbody id="a">
							<?php 
								$sql = mysqli_query($conn, "SELECT * FROM `user`");
								if(mysqli_num_rows($sql) > 0){
									while($row = mysqli_fetch_assoc($sql)){
							?>
								<tr class="border-b">
									<td class="p-3"><img src="../public/user-profile/<?php echo $row['img']; ?>" style="height:100px; width:100px;"></td>
									<td class="p-3"><?php echo $row['name']; ?></td>
									<td class="p-3"><?php echo $row['email']; ?></td>
									<td class="p-3"><?php echo $row['contact']; ?></td>
									<td class="p-3"><?php echo $row['city']; ?></td>
									<td class="p-3">
										<span id="st<?php echo $row['id'];?>" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
											<?php echo $row['status']; ?>
										</span>
									</td>
									<td class="p-3">
										<button data-status="<?php echo $row['id']; ?>" onclick="status(this, 'app')" class="px-3 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600">
											Approve
										</button>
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
					const api = await fetch(`../api/user-status.php`, {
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
					document.getElementById("st" + id).innerHTML = "verified";
					
				}catch(error){
					console.log("Error" + error);
				}
			}
			
			let a = [];
			async function search(){
				try{
					let input = document.getElementById("searchBar").value;
					
					const response = await fetch(`../api/user-search.php`, {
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
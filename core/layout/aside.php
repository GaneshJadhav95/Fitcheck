<?php
	function aside(){
?>
		<aside class="w-64 bg-gray-900 text-white">
			<h2 class="text-xl font-bold text-center py-6 border-b border-gray-700">
			Admin Panel
			</h2>
			<nav class="flex flex-col p-4 space-y-3">
			<a href="index.php" class="hover:bg-gray-800 px-4 py-2 rounded">Dashboard</a>
			<a href="user.php" class="hover:bg-gray-800 px-4 py-2 rounded">Users</a>
			<a href="products.php" class="hover:bg-gray-800 px-4 py-2 rounded">Products</a>
			<a href="product-cal.php" class="hover:bg-gray-800 px-4 py-2 rounded">Products Filter</a>
			<a href="orders.php" class="hover:bg-gray-800 px-4 py-2 rounded">Orders</a>
			<a href="logout.php" class="text-red-400 hover:bg-gray-800 px-4 py-2 rounded">Logout</a>
			</nav>
		</aside>
<?php
	}
?>
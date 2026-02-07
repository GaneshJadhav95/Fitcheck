<?php	
	function nav(){
?>
	<nav class="bg-white shadow-md sticky top-0 z-50">
		<div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-3">
	
			<!-- LOGO -->
			<h1 class="text-2xl font-bold text-purple-700">Fitcheck</h1>
	
			<!-- SEARCH BAR (Desktop) -->
			<div class="hidden md:flex items-center w-1/3 relative">
				<input id="search"
					type="text" 
					placeholder="Search for products..."
					class="w-full border border-gray-300 rounded-full py-2 px-4 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
				>
				<i class="fa fa-search absolute left-3 text-gray-400"></i>
			</div>
	
			<!-- NAV LINKS -->
			<ul class="hidden md:flex space-x-8 text-gray-600 font-medium">
				<li><a href="index.php" class="hover:text-purple-700">Home</a></li>
				<li><a href="shop.php" class="hover:text-purple-700">Shop</a></li>
				<li><a href="contact.php" class="hover:text-purple-700">Contact</a></li>
			</ul>
	
			<!-- ICONS -->
			<div class="flex space-x-4 text-xl">
				<!-- SEARCH ICON (Mobile) -->
				<button class="md:hidden">
					<i class="fa fa-search"></i>
				</button>
				
				<a href="cart.php" class="relative">
					<i class="fa fa-shopping-cart text-xl"></i>
					<span id="cartNum" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-2 py-0.5"><?php echo $_SESSION['cart_count']; ?></span>
				</a>

				<a href="user_profile.php"><i class="fa-regular fa-user"></i></a>
	
				<!-- MOBILE MENU BUTTON -->
				<button onclick="toggleMenu()" class="md:hidden">
					<i class="fa fa-bars text-2xl"></i>
				</button>
			</div>
		</div>
	
		<!-- MOBILE MENU -->
		<div id="mobileMenu" class="hidden md:hidden px-4 pb-4 space-y-3">
			
			<!-- Mobile Search Bar -->
			<div class="flex items-center w-full relative">
				<input 
					type="text" 
					placeholder="Search..."
					class="w-full border border-gray-300 rounded-full py-2 px-4 pl-10 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500"
				>
				<i class="fa fa-search absolute left-3 text-gray-400"></i>
			</div>
	
			<a class="block text-gray-700 font-medium hover:text-purple-700">Home</a>
			<a class="block text-gray-700 font-medium hover:text-purple-700">Shop</a>
			<a class="block text-gray-700 font-medium hover:text-purple-700">Men</a>
			<a class="block text-gray-700 font-medium hover:text-purple-700">Women</a>
			<a class="block text-gray-700 font-medium hover:text-purple-700">Contact</a>
		</div>
	</nav>
	
	<script>
		function toggleMenu() {
			document.getElementById("mobileMenu").classList.toggle("hidden");
		}
	</script>

<?php } ?>
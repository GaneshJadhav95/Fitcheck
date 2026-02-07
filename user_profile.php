<?php
    require_once "config.php";
    require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
	$email = $_SESSION['user'];
	$sql = mysqli_query($conn, "SELECT * FROM `user` WHERE `email` = '$email'");
	$row = mysqli_fetch_assoc($sql); 
	
	if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['contact']) && isset($_POST['city'])){
		$name = $_POST['name'];
		$email_u = $_POST['email'];
		$contact = $_POST['contact'];
		$city = $_POST['city'];
		$sql = mysqli_query($conn, "UPDATE `user` SET `name` = '$name', `email` = '$email_u', `contact` = '$contact', `city` = '$city'  WHERE `email` = '$email'");
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>User Profile</title>
		<script src="https://cdn.tailwindcss.com"></script>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	
		<!-- Custom Animations -->
		<style>
			@keyframes fadeIn {
				from { opacity: 0; transform: translateY(20px); }
				to { opacity: 1; transform: translateY(0); }
			}
			.animate-fadeIn { animation: fadeIn .5s ease-in-out; }
		</style>
	</head>
	
	<body class="bg-gray-100">
		<?php echo nav(); ?>
		<!-- MAIN CONTAINER -->
		<div class="max-w-4xl mx-auto mt-10 p-6">
	
			<!-- PROFILE CARD -->
			<div class="bg-white rounded-2xl shadow-xl p-8 animate-fadeIn">
				<!-- Top Section -->
				<div class="flex flex-col items-center">
	
					<!-- Profile Image -->
					<div class="w-32 h-32 rounded-full overflow-hidden shadow-md hover:scale-105 
								transition-all duration-300 cursor-pointer">
						<img src="public/user-profile/<?php echo $row['img']; ?>" class="w-full h-full object-cover" alt="Profile">
					</div>
	
					<!-- Name -->
					<h2 class="text-3xl font-bold text-gray-800 mt-4"><?php echo $row['name']; ?></h2>
	
					<!-- Email -->
					<p class="text-gray-500 text-md"><?php echo $row['email']; ?></p>
	
					<!-- Edit Button -->
					<button command="show-modal" commandfor="dialog" class="mt-4 px-5 py-2 bg-purple-600 text-white rounded-lg shadow-md
								hover:bg-purple-700 transition-all duration-300">
						<i class="fa fa-pen"></i> Edit Profile
					</button>
				</div>
				
				
				<el-dialog>
					<dialog id="dialog" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
						<el-dialog-backdrop class="fixed inset-0 bg-gray-500/75 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>
					
						<div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
						<el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
							<div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
							<form method="POST" class="space-y-4">
								<!-- Full Name -->
								<div>
									<label class="block text-gray-700 font-medium mb-1">Full Name</label>
									<input type="text" name="name" required
										class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
								</div>
							
								<!-- Email -->
								<div>
									<label class="block text-gray-700 font-medium mb-1">Email</label>
									<input type="email" name="email" required
										class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
								</div>
							
								<!-- Password -->
								<div>
									<label class="block text-gray-700 font-medium mb-1">Contact</label>
									<input minlength="10" type="number" name="contact" required
										class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
								</div>
								
								<div>
									<label class="block text-gray-700 font-medium mb-1">City</label>
									<input type="text" name="city" required
										class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
								</div>
							
								<div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
									<button type="submit" class="inline-flex w-full justify-center rounded-md bg-purple-600 hover:bg-purple-500 px-3 py-2 text-sm font-semibold text-white shadow-xs sm:ml-3 sm:w-auto">Save</button>
									<button type="button" command="close" commandfor="dialog" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-xs inset-ring inset-ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">Cancel</button>
								</div>
							</form>
						</el-dialog-panel>
						</div>
					</dialog>
				</el-dialog>
				
				<!-- Divider -->
				<hr class="my-8">
	
				<!-- USER DETAILS -->
				<div class="space-y-5 text-gray-700">
	
					<div class="flex justify-between border-b pb-3">
						<span class="font-medium">Full Name</span>
						<span><?php echo $row['name']; ?></span>
					</div>
	
					<div class="flex justify-between border-b pb-3">
						<span class="font-medium">Email</span>
						<span><?php echo $row['email']; ?></span>
					</div>
	
					<div class="flex justify-between border-b pb-3">
						<span class="font-medium">Phone</span>
						<span>+91 <?php echo $row['contact']; ?></span>
					</div>
	
					<div class="flex justify-between border-b pb-3">
						<span class="font-medium">Address</span>
						<span><?php echo $row['city']; ?></span>
					</div>
				</div>
	
				<!-- Logout Button -->
				<div class="mt-8 flex justify-center">
					<a href="session_destroy.php">
						<button class="px-6 py-2 bg-red-500 text-white rounded-lg shadow-md
									hover:bg-red-600 transition-all duration-300">
							<i class="fa fa-sign-out-alt"></i> Logout
						</button>
					</a>
				</div>
	
			</div>
		</div>
		<?php echo footer(); ?>
	</body>
</html>
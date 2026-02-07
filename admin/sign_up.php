<?php
	require_once "../config.php";
	
	if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['contact']) && isset($_POST['city']) && isset($_POST['password'])){
		$name = $_POST['name'];
		$email = $_POST['email'];
		$contact = $_POST['contact'];
		$city = $_POST['city'];
		$password = $_POST['password'];
		$check = mysqli_query($conn, "SELECT * FROM `admin` WHERE `email` = '$email' || `contact` = '$contact'");
		if(mysqli_num_rows($check) > 0){
			echo "<script>alert('Details Already Used')</script>";
		} else{
			$sql = mysqli_query($conn, "INSERT INTO `admin`(`name`, `email`, `contact`, `city`, `password`) VALUES('$name', '$email', '$contact', '$city', '$password')");	
			if($sql){
				echo "<script>alert('Data In')</script>";
			}
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Sign Up - Fitcheck</title>
		<script src="https://cdn.tailwindcss.com"></script>
	</head>
	
	<body class="bg-gray-100 flex items-center justify-center min-h-screen">
	
		<div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">
	
			<h2 class="text-3xl font-bold text-center text-purple-700 mb-6">Create Account</h2>
	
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
	
				<!-- Confirm Password -->
				<div>
					<label class="block text-gray-700 font-medium mb-1">Password</label>
					<input minlength="6" type="password" name="password" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
	
				<!-- Sign Up Button -->
				<button type="submit"
						class="w-full bg-purple-600 hover:bg-purple-500 text-white py-3 rounded-lg font-semibold
							transition">
					Sign Up
				</button>
	
			</form>
	
			<!-- Login Redirect -->
			<p class="text-center text-gray-600 mt-4">
				Already have an account?
				<a href="login.php" class="text-purple-600 hover:underline font-medium">Login</a>
			</p>
	
		</div>
	
	</body>
</html>
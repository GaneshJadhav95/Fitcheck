<?php
	require_once "config.php";
	
	if(isset($_POST['email']) && isset($_POST['password'])){
		$_SESSION['user'] = $_POST['email'];
		$email = $_SESSION['user'];
		$password = $_POST['password'];
		$check = mysqli_query($conn, "SELECT * FROM `user` WHERE `email` = '$email' AND `password` = '$password'");
		$st = mysqli_fetch_assoc($check);
		
		if(mysqli_num_rows($check) > 0){
			if($st['status'] == "verified"){
				$count = mysqli_query($conn, "SELECT COUNT(qty) AS cart_count FROM `cart` WHERE `email` = '$email'");
				$cart = mysqli_fetch_assoc($count);
				$_SESSION['cart_count'] = $cart['cart_count'];
				header("Location:index.php");
			}else{
				echo "<script>alert('Wait')</script>";
			}
		} else{
			echo "<script>alert('Try Again')</script>";
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Login - Fitcheck</title>
		<script src="https://cdn.tailwindcss.com"></script>
	</head>
	
	<body class="bg-gray-100 flex items-center justify-center min-h-screen">
	
		<div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">
	
			<h2 class="text-3xl font-bold text-center text-purple-700 mb-6">Welcome Back</h2>
	
			<form method="POST" class="space-y-4">
	
				<!-- Email -->
				<div>
					<label class="block text-gray-700 font-medium mb-1">Email</label>
					<input type="email" name="email" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
	
				<!-- Password -->
				<div>
					<label class="block text-gray-700 font-medium mb-1">Password</label>
					<input type="password" name="password" required
						class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-purple-500 outline-none">
				</div>
	
				<!-- Forgot Password -->
				<div class="text-right">
					<a href="forgot_password.php" class="text-sm text-purple-600 hover:underline">
						Forgot Password?
					</a>
				</div>
	
				<!-- Login Button -->
				<button type="submit"
						class="w-full bg-purple-600 hover:bg-purple-500 text-white py-3 rounded-lg font-semibold transition">
					Login
				</button>
	
			</form>
	
			<!-- Sign-Up Redirect -->
			<p class="text-center text-gray-600 mt-4">
				Don't have an account?
				<a href="sign_up.php" class="text-purple-600 hover:underline font-medium">Sign Up</a>
			</p>
		</div>
	
	</body>
</html>

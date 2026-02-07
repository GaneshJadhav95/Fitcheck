<?php
    require_once "config.php";
    require_once "core/layout/nav.php";
    require_once "core/layout/footer.php";
	
	if($_SESSION['user'] == null){
		header("Location: login.php");
	}
		
	if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])){
		$name = $_POST['name'];
		$email = $_POST['email'];
		$message = $_POST['message'];
		
		$sql = mysqli_query($conn, "INSERT INTO `contact_us`(`name`, `email`, `message`) VALUES('$name', '$email', '$message')");
	}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Contact - Fitcheck</title>
	
		<!-- Tailwind -->
		<script src="https://cdn.tailwindcss.com"></script>
	
		<!-- Icons -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
	</head>
	
	<body class="bg-gray-50">
		
		<?php echo nav(); ?>
		
		<!-- CONTACT SECTION -->
		<section class="max-w-7xl mx-auto p-6 mt-10">
	
			<h1 class="text-4xl font-bold text-purple-700 text-center mb-2">Contact Us</h1>
			<p class="text-center text-gray-600 mb-10">We’re here to help! Reach out to us anytime.</p>
	
			<div class="grid md:grid-cols-2 gap-10">
	
				<!-- Contact Form -->
				<div class="bg-white shadow-lg rounded-2xl p-8">
					<h2 class="text-2xl font-bold text-gray-800 mb-6">Send a Message</h2>
	
					<form method="POST" class="space-y-5">
	
						<div>
							<label class="block text-gray-700 font-medium mb-2">Full Name</label>
							<input name="name" type="text" placeholder="Enter your name"
								class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-purple-600" />
						</div>
	
						<div>
							<label class="block text-gray-700 font-medium mb-2">Email</label>
							<input name="email" type="email" placeholder="Enter your email"
								class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-purple-600" />
						</div>
	
						<div>
							<label class="block text-gray-700 font-medium mb-2">Message</label>
							<textarea name="message" rows="5" placeholder="Type your message"
								class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:ring-2 focus:ring-purple-600"></textarea>
						</div>
	
						<button type="submit" class="w-full bg-purple-700 hover:bg-purple-800 text-white font-semibold py-3 rounded-lg transition">
							Send Message
						</button>
					</form>
				</div>
	
				<!-- Contact Info -->
				<div class="bg-white shadow-lg p-8 rounded-2xl space-y-6">
					<h2 class="text-2xl font-bold text-gray-800 mb-4">Contact Information</h2>
	
					<p class="flex items-center space-x-3 text-gray-700">
						<i class="fa fa-phone text-purple-700 text-xl"></i>
						<span>+91 98765 43210</span>
					</p>
	
					<p class="flex items-center space-x-3 text-gray-700">
						<i class="fa fa-envelope text-purple-700 text-xl"></i>
						<span>support@fitcheck.com</span>
					</p>
	
					<p class="flex items-center space-x-3 text-gray-700">
						<i class="fa fa-location-dot text-purple-700 text-xl"></i>
						<span>Mumbai, Maharashtra, India</span>
					</p>
	
					<p class="text-gray-600 mt-6 leading-relaxed">
						Our support team typically responds within  
						<span class="text-purple-700 font-semibold">24 hours</span>.  
						We're happy to assist you with orders, product inquiries, and more!
					</p>
				</div>
	
			</div>
	
		</section>
		<?php echo footer(); ?>
	</body>
</html>

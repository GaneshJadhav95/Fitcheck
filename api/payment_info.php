<?php
	require_once "../config.php";
	$email = $_SESSION['user'];
	
	if(isset($_POST['name']) && isset($_POST['contact']) && isset($_POST['address']) && isset($_POST['payment'])){
		$name = $_POST['name'];
		$contact = $_POST['contact'];
		$address = $_POST['address'];
		$payment = $_POST['payment'];
		$s = mysqli_query($conn, "SELECT * FROM `orders` WHERE `email` = '$email'");
		
		if(mysqli_num_rows($s) > 0){
			while($ss = mysqli_fetch_assoc($s)){
				$p_id = $ss['product_id'];
				$sql = mysqli_query($conn, "UPDATE `orders` SET `name` = '$name', `contact` = '$contact', `address` = '$address', `payment_method` = '$payment' WHERE `email` = '$email' AND `product_id` = '$p_id'");
				if($sql){
					header("Location: ../payment.php");
				}
			}
		}
	}
	mysqli_query($conn, "DELETE FROM `cart` WHERE `email` = '$email'");
	$count = mysqli_query($conn, "SELECT COUNT(qty) AS cart_count FROM `cart` WHERE `email` = '$email'");
	$cart = mysqli_fetch_assoc($count);
	$_SESSION['cart_count'] = $cart['cart_count'];
?>
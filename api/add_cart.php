<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['id'])){
		$p_id = $data['id'];
		$email = $_SESSION['user'];
		$qty = $data['qty'];	
		$check = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email' AND `product_id` = '$p_id'");
		
		
		$c_p = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$p_id'");
		$aj = mysqli_fetch_assoc($c_p);
		$price = $aj['price'];
		
		if(mysqli_num_rows($check) > 0){
			echo "Product Already Added";
		} else{
			$sql = mysqli_query($conn, "INSERT INTO `cart`(`email`, `product_id`, `qty`, `total`) VALUES('$email', '$p_id', '$qty', '$price')");
			$count = mysqli_query($conn, "SELECT COUNT(qty) AS cart_count FROM `cart` WHERE `email` = '$email'");
			$cart = mysqli_fetch_assoc($count);
			$_SESSION['cart_count'] = $cart['cart_count'];
		}
		echo json_encode([
			'qty' => $_SESSION['cart_count'],
		]);
	}
?>

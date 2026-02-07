<?php
	require_once "../config.php";
	$email = $_SESSION['user'];
	$sql = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email'");
	
	if(mysqli_num_rows($sql) > 0){
		while($row = mysqli_fetch_assoc($sql)){
			$qty = $row['qty'];
			$p_id = $row['product_id'];
			$total = $row['total'];
			
			$orders = mysqli_query($conn, "INSERT INTO `orders`(`email`, `product_id`, `qty`, `subtotal`) VALUES('$email', '$p_id', '$qty', '$total')");
			if($orders){
				header("Location: ../checkout.php");
			}else{
				echo "sorry";
			}
		}
	}
?>
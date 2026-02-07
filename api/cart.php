<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['id'])){
		$p_id = $data['id'];
		$action = $data['action'];
		$email = $_SESSION['user'];
		$check = mysqli_query($conn, "SELECT * FROM `cart` WHERE `email` = '$email' AND `product_id` = '$p_id'");
		$ss = mysqli_fetch_assoc($check);
		$qty = $ss['qty'];
		$total = $ss['total'];
		
		$o_qty = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$p_id'");
		$o_q = mysqli_fetch_assoc($o_qty);
		$or_qty = $o_q['qty'];
		$price = $o_q['price'];
				
		if(mysqli_num_rows($check) > 0){
			if($action == "add" && $qty < $or_qty){
				$qty++;
				$total = $price * $qty;
			}if($action == "sub" && $qty > 1){
				$qty--;
				$total = $price * $qty;
			}
			
			$sql = mysqli_query($conn, "UPDATE `cart` SET `qty` = '$qty', `total` = '$total' WHERE `product_id` = '$p_id'");
			
			$sum = mysqli_query($conn, "SELECT SUM(total) AS total FROM `cart` WHERE `email` = '$email'");
			$row = mysqli_fetch_assoc($sum);
			$gatotal = $row['total'];
			$shi = 99;
			$gaatt = $shi + $gatotal;
			
			if($sql){
				echo json_encode([
					'qty'=> $qty,
					'total'=> $gatotal,
					'gtotal'=> $gaatt
				]);
			}
		} else{
			echo "Error";
		}
	}
?>
<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['id'])){
		$u_id = $data['id'];
		$action = $data['action'];
		$email = $_SESSION['user'];
		$sql = mysqli_query($conn, "SELECT * FROM `user` WHERE `id` = '$u_id'");
		$ch = mysqli_fetch_assoc($sql);
		if(mysqli_num_rows($sql) > 0){
			if($action == "app"){
				if($ch['status'] == "unverified"){
					$up = mysqli_query($conn, "UPDATE `user` SET `status` = 'verified' WHERE `id` = '$u_id'");
				}
			}if($action == "del"){
				$del = mysqli_query($conn, "DELETE FROM `user` WHERE `id` = '$u_id'");
				$del2 = mysqli_query($conn, "DELETE FROM `orders` WHERE `email` = '$email'");
			}
		}
	}
?>
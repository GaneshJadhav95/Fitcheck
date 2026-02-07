<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['id'])){
		$u_id = $data['id'];
		$action = $data['action'];
		if($action == "del"){
			$del = mysqli_query($conn, "DELETE FROM `product` WHERE `id` = '$u_id'");
			if($del){
				echo json_encode([
					'ok'=> 'ok'
				]);
			}
		}
	}
?>
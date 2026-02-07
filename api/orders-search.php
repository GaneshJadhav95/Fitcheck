<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['input'])){
		$input = $data['input'];
		$sql = mysqli_query($conn, "SELECT * FROM `orders` WHERE `name` LIKE '%$input%'");
		if(mysqli_num_rows($sql) > 0){
			while($row = mysqli_fetch_assoc($sql)){
				$id = $row['product_id'];
				$sq = mysqli_query($conn, "SELECT * FROM `product` WHERE `id` = '$id'");
				$d = mysqli_fetch_assoc($sq);
?>
			<tr class="border-b">
				<td class="p-3"><?php echo $row['name']; ?></td>
				<td class="p-3"><?php echo $row['email']; ?></td>
				<td class="p-3"><?php echo $row['contact']; ?></td>
				<td class="p-3"><?php echo $row['address']; ?></td>
				<td class="p-3"><?php echo isset($d['product_name']) ? $d['product_name'] : 'Not Provided'; ?></td>
				<td class="p-3">
					<?php echo $row['payment_method']; ?>
				</td>
				<td class="p-3">
					<?php echo $row['qty']; ?>
				</td>
				<td class="p-3">
					₹<?php echo $row['subtotal'] / $row['qty']; ?>
				</td>
			</tr>
<?php
			}
		}
	}
?>	
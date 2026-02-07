<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['input'])){
		$input = $data['input'];
		$sql = mysqli_query($conn, "SELECT * FROM `user` WHERE `name` LIKE '%$input%'");
		if(mysqli_num_rows($sql) > 0){
			while($row = mysqli_fetch_assoc($sql)){
?>
			<tr class="border-b">
				<td class="p-3"><img style="height:100px; width:100px;" src="../public/user-profile/<?php echo $row['img']; ?>"></td>
				<td class="p-3"><?php echo $row['name']; ?></td>
				<td class="p-3"><?php echo $row['email']; ?></td>
				<td class="p-3"><?php echo $row['contact']; ?></td>
				<td class="p-3"><?php echo $row['city']; ?></td>
				<td class="p-3">
					<span id="st<?php echo $row['id'];?>" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
						<?php echo $row['status']; ?>
					</span>
				</td>
				<td class="p-3">
					<button data-status="<?php echo $row['id']; ?>" onclick="status(this, 'app')" class="px-3 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600">
						Approve
					</button>
					<button data-status="<?php echo $row['id']; ?>" onclick="status(this, 'del')" class="px-3 py-1 text-xs bg-red-500 text-white rounded hover:bg-red-600">
						Delete
					</button>
				</td>
			</tr>
<?php
			}
		}
	}
?>
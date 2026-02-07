<?php
	require_once "../config.php";
	header('Content-Type: application/json');
	$json_input = file_get_contents('php://input');
	$data = json_decode($json_input, true);
	
	if(isset($data['input'])){
		$input = $data['input'];
		$sql = mysqli_query($conn, "SELECT * FROM `product` WHERE `product_name` LIKE '%$input%'");
		if(mysqli_num_rows($sql) > 0){
			while($row = mysqli_fetch_assoc($sql)){
?>
	<div class="bg-white shadow-md rounded-xl p-4 transform transition duration-300 
				hover:scale-105 hover:shadow-xl group" data-aos="fade-up">
		<div class="overflow-hidden rounded-md">
			<img src="public/uploads/<?php echo $row['img']; ?>"
				class="w-full h-48 object-cover rounded-md transition-transform duration-500 group-hover:scale-110">
		</div>
		<h3 class="text-lg font-semibold mt-3"><?php echo $row['product_name']; ?></h3>
		<p class="text-gray-700">₹<?php echo $row['price']; ?></p>
		<button onclick="cart(this)" data-add="<?php echo $row['id']; ?>" class="mt-3 bg-purple-600 hover:bg-purple-500 text-white w-full py-2 rounded-md transition hover:shadow-lg">
			Add to Cart
		</button>
	</div>
<?php
			}
		}
	}
?>
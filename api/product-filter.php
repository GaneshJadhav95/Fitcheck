<?php
	require_once "../config.php";
	
	
	$query = "SELECT 
				AVG(price) AS average ,
				MIN(price) AS min,
				MAX(price) AS max,
				SUM(price) AS total,
				COUNT(price) AS count, 
				categories
				FROM `product`
				GROUP BY `categories`
				";
	$result = mysqli_query($conn, $query);
	
	$mydata = [];
	while($data = mysqli_fetch_assoc($result)){
		$mydata[] = $data;
	}
?>
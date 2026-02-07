	async function add(btn, action){
		try{
			let id = btn.dataset.add;
			const api = await fetch(`api/cart.php`, {
				method: 'POST',
				headers: {
					'Content-Type' : 'application/json'
				},
				body: JSON.stringify({
					id: id,
					action: action,
				})
			});
			const data = await api.json();
			document.getElementById("dis" + id).innerHTML = data.qty;
			document.getElementById("subtotal").innerHTML = data.total;
			document.getElementById("total").innerHTML = data.gtotal;
		}catch(error){
			console.log("Error" + error);
		}
	}
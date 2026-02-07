	let a = [];
	async function search(){
		try{
			let input = document.getElementById("search").value;
			
			const response = await fetch(`api/search.php`, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json'
				},
				body: JSON.stringify({
					input: input,
				}) 
			});

			const data = await response.text();
			a.push(data);
			document.getElementById("dis").innerHTML = data;
		}catch(error){
			console.log("Error" + error);
		}
	}
	
	document.getElementById("search").addEventListener("keydown", function (event) {
		let key = event.key;
		
		if(key.match(/^[a-z ]$/)){
			search();
		}if(key === "Backspace"){
			a.pop();
			document.getElementById("dis").innerHTML = a;
		}
	});
	
	async function cart(btn){
		try{
			let id = btn.dataset.add;
			const api = await fetch(`api/add_cart.php`, {
				method: 'POST',
				headers: {
					'Content-Type' : 'application/json'
				},
				body: JSON.stringify({
					id: id,
					qty: 1
				})
			});
			const data = await api.json();
			document.getElementById("cartNum").innerHTML = data.qty;
		}catch(error){
			console.log("Error" + error);
		}
	}

	let b = [];
	async function cat(action){
		try{
			let input1 = document.getElementById("price_num1").value;
			let input2 = document.getElementById("price_num2").value;
			const api = await fetch(`api/cate.php`, {
				method: 'POST',
				headers: {
					'Content-Type' : 'application/json'
				},
				body: JSON.stringify({
					action: action,
					input1: input1,
					input2: input2
				})
			});
			const data = await api.text();

			document.getElementById("pr").innerHTML = data;
			
			if(action == "men"){
				document.getElementById("b1").style.display = "block";
				document.getElementById("b2").style.display = "none";
				document.getElementById("b3").style.display = "none";
				document.getElementById("b4").style.display = "none";
			}if(action == "women"){
				document.getElementById("b2").style.display = "block";
				document.getElementById("b1").style.display = "none";
				document.getElementById("b3").style.display = "none";
				document.getElementById("b4").style.display = "none";
			}if(action == "kids"){
				document.getElementById("b3").style.display = "block";
				document.getElementById("b2").style.display = "none";
				document.getElementById("b4").style.display = "none";
				document.getElementById("b1").style.display = "none";
			}if(action == "acc"){
				document.getElementById("b4").style.display = "block";
				document.getElementById("b3").style.display = "none";
				document.getElementById("b2").style.display = "none";
				document.getElementById("b1").style.display = "none";
			}			
		}catch(error){
			console.log("Error" + error);
		}
	}
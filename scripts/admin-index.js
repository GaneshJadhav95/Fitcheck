const ctx = document.getElementById('ordersChart');
new Chart(ctx, {
	type: 'bar',
	data: {
		labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
		datasets: [{
		label: 'Orders',
		data: [12, 19, 7, 15, 22],
		}]
	},
	options: {
		responsive: true,
		maintainAspectRatio: false
	}
});
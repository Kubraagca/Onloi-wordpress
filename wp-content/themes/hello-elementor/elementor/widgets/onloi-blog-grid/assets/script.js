(function(){
	document.addEventListener('click', function(e){
		var btn = e.target.closest('.obg-filter-btn');
		if (!btn) return;

		var wrapper = btn.closest('.obg-wrapper');
		if (!wrapper) return;

		wrapper.querySelectorAll('.obg-filter-btn').forEach(function(b){
			b.classList.remove('active');
		});
		btn.classList.add('active');

		var cat = btn.getAttribute('data-cat');
		var items = wrapper.querySelectorAll('.obg-item');

		items.forEach(function(item){
			if (cat === 'all') {
				item.classList.remove('obg-hidden');
				return;
			}
			var cats = (item.getAttribute('data-cats') || '').split(',');
			if (cats.indexOf(cat) !== -1) {
				item.classList.remove('obg-hidden');
			} else {
				item.classList.add('obg-hidden');
			}
		});
	});
})();

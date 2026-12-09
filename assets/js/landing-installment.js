/* Landing trả góp VicSolar — JS thuần, không thư viện */
(function () {
	'use strict';

	var ICON_PHONE = '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>';

	var VICSOLAR_COMBOS = [
		{ name: 'Combo 3kWp Hòa Lưới', price: 45000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+3kWp' },
		{ name: 'Combo 5kWp Hòa Lưới', price: 68000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+5kWp' },
		{ name: 'Combo 5kWp Hybrid', price: 95000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+5kWp+Hybrid' },
		{ name: 'Combo 6kWp Hybrid', price: 125000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+6kWp+Hybrid' },
		{ name: 'Combo 8kWp Hòa Lưới', price: 105000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+8kWp' },
		{ name: 'Combo 8kWp Hybrid', price: 148000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+8kWp+Hybrid' },
		{ name: 'Combo 10kWp Hybrid', price: 185000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+10kWp+Hybrid' },
		{ name: 'Combo 12kWp Hybrid', price: 215000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+12kWp+Hybrid' },
		{ name: 'Combo 15kWp Hòa Lưới', price: 175000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+15kWp' },
		{ name: 'Combo 15kWp Hybrid', price: 265000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+15kWp+Hybrid' },
		{ name: 'Combo 20kWp Hòa Lưới', price: 225000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+20kWp' },
		{ name: 'Combo 30kWp Doanh Nghiệp', price: 320000000, link: '', img: 'https://placehold.co/500x500/e2e8f0/475569?text=Combo+30kWp' }
	];

	function fmt(n) {
		return Math.round(n).toLocaleString('vi-VN');
	}

	document.addEventListener('DOMContentLoaded', function () {
		var root = document.querySelector('.vicsolar-installment-lp');
		if (!root) return;

		var PHONE = root.getAttribute('data-phone') || '0966856555';
		var PHONE_TXT = root.getAttribute('data-phone-display') || '0966 856 555';
		var COMBO_RATE_TXT = root.getAttribute('data-combo-rate') || '12%';
		var COMBO_LIMIT_TXT = root.getAttribute('data-combo-limit') || '100 Triệu';

		/* 1. Fallback 12 combo mẫu nếu admin chưa chọn sản phẩm WooCommerce */
		var grid = document.getElementById('vs-combo-grid');
		if (grid && grid.children.length === 0) {
			grid.innerHTML = VICSOLAR_COMBOS.map(function (c) {
				return '<article class="vs-combo-card' + (c.link ? ' has-link' : '') + '">' +
					'<img class="vs-combo-thumb" src="' + c.img + '" alt="' + c.name + '" width="500" height="500" loading="lazy">' +
					'<h3 class="vs-combo-name">' + (c.link ? '<a class="vs-card-link" href="' + c.link + '">' + c.name + '</a>' : c.name) + '</h3>' +
					'<p class="vs-combo-price">' + fmt(c.price) + ' đ</p>' +
					'<p class="vs-combo-vat">(Đã bao gồm VAT)<br>Chưa bao gồm vận chuyển, lắp đặt</p>' +
					'<p class="vs-combo-line">Lãi Suất: <strong>' + COMBO_RATE_TXT + '</strong></p>' +
					'<p class="vs-combo-line">Hạn Mức: <strong class="vs-green">' + COMBO_LIMIT_TXT + '</strong></p>' +
					'<a class="vs-btn vs-btn-orange vs-btn-full vs-btn-sm" href="tel:' + PHONE + '">' + ICON_PHONE + 'Gọi <span class="vs-hide-sm">' + PHONE_TXT + '</span><span class="vs-show-sm">ngay</span></a>' +
					'</article>';
			}).join('');
		}

		/* 2. Bảng tính trả góp real-time (đọc cấu hình từ ACF qua data-*) */
		var calcBox = root.querySelector('.vs-calc-box');
		var kwp = document.getElementById('vs-kwp-range');
		var term = document.getElementById('vs-term-range');
		var bill = document.getElementById('vs-bill');

		var PRICE_PER_KWP = calcBox ? (+calcBox.getAttribute('data-price-per-kwp') || 13500000) : 13500000;
		var RATE_PERCENT = calcBox && calcBox.getAttribute('data-rate') !== null ? +calcBox.getAttribute('data-rate') : 12;
		var LOAN_RATE = RATE_PERCENT / 100;
		var LOAN_LIMIT = calcBox ? (+calcBox.getAttribute('data-limit') || 100000000) : 100000000;
		var EVN_PRICE = calcBox ? (+calcBox.getAttribute('data-evn-price') || 3200) : 3200;
		var KWH_PER_KWP = calcBox ? (+calcBox.getAttribute('data-kwh-per-kwp') || 115) : 115;
		var MAX_SAVE_RATIO = 0.8;

		function loan(price, months) {
			var principal = Math.min(price, LOAN_LIMIT);
			var r = LOAN_RATE / 12;
			var pay = r > 0
				? (principal * r) / (1 - Math.pow(1 + r, -months))
				: principal / months;
			return { down: price - principal, monthly: Math.ceil(pay / 1000) * 1000 };
		}

		function paint(range) {
			var max = +range.max;
			var min = +range.min;
			var p = max > min ? ((+range.value - min) / (max - min)) * 100 : 100;
			range.style.setProperty('--vs-fill', p + '%');
		}

		function update() {
			var k = +kwp.value;
			var t = +term.value;
			var b = +bill.value;
			document.getElementById('vs-kwp-val').textContent = k + ' kWp';
			document.getElementById('vs-term-val').textContent = t + ' tháng';
			var l = loan(k * PRICE_PER_KWP, t);
			document.getElementById('vs-down').textContent = fmt(l.down) + ' đ';
			var save = Math.min(k * KWH_PER_KWP * EVN_PRICE, b * MAX_SAVE_RATIO);
			document.getElementById('vs-monthly-pay').innerHTML = fmt(l.monthly) + ' <small>đ/tháng</small>';
			document.getElementById('vs-monthly-save').innerHTML = '~' + fmt(save) + ' <small>đ/tháng</small>';
			paint(kwp);
			paint(term);
		}

		if (kwp && term && bill) {
			[kwp, term].forEach(function (el) { el.addEventListener('input', update); });
			bill.addEventListener('change', function () {
				var opt = bill.options[bill.selectedIndex];
				var suggest = opt ? +opt.getAttribute('data-suggest-kwp') : 0;
				if (suggest > 0) {
					var minK = +kwp.min || 3;
					var maxK = +kwp.max || 30;
					kwp.value = Math.max(minK, Math.min(maxK, suggest));
				}
				update();
			});
			update();
		}

		/* 3. Lightbox ảnh công trình */
		var gallery = document.getElementById('vs-gallery-3x3');
		var box = document.getElementById('vs-lightbox');
		if (gallery && box) {
			var imgs = Array.prototype.slice.call(gallery.querySelectorAll('img'));
			var big = box.querySelector('img');
			var idx = 0;

			function show(i) {
				idx = (i + imgs.length) % imgs.length;
				big.src = imgs[idx].src;
				big.alt = imgs[idx].alt;
			}

			imgs.forEach(function (im, i) {
				im.addEventListener('click', function () {
					show(i);
					box.classList.add('is-open');
					document.body.style.overflow = 'hidden';
				});
			});

			function close() {
				box.classList.remove('is-open');
				document.body.style.overflow = '';
			}

			box.querySelector('.vs-lb-close').addEventListener('click', close);
			box.querySelector('.vs-lb-prev').addEventListener('click', function (e) { e.stopPropagation(); show(idx - 1); });
			box.querySelector('.vs-lb-next').addEventListener('click', function (e) { e.stopPropagation(); show(idx + 1); });
			box.addEventListener('click', function (e) {
				if (e.target === box || e.target.classList.contains('vs-lb-stage')) close();
			});
			document.addEventListener('keydown', function (e) {
				if (!box.classList.contains('is-open')) return;
				if (e.key === 'Escape') close();
				if (e.key === 'ArrowLeft') show(idx - 1);
				if (e.key === 'ArrowRight') show(idx + 1);
			});
		}

		/* 4. Nút Xem thêm / Thu gọn bài SEO */
		var seo = document.getElementById('vs-seo-content');
		var seoBtn = document.getElementById('vs-seo-toggle-btn');
		if (seo && seoBtn) {
			seoBtn.addEventListener('click', function () {
				var open = seo.classList.toggle('is-expanded');
				seoBtn.setAttribute('aria-expanded', open);
				seoBtn.querySelector('span').textContent = open ? 'Thu gọn' : 'Xem thêm';
			});
		}
	});
})();

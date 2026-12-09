<?php
/**
 * Template Name: Landing — Lắp điện mặt trời trả góp
 * Template Post Type: page
 *
 * @package electro-child
 */

remove_action( 'electro_content_top', 'electro_breadcrumb', 10 );

electro_get_header();
?>

<div id="primary" class="content-area page-template-landing-installment">
	<main id="main" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();
			$page_id = get_the_ID();
			$contact = electro_child_installment_get_contact();

			// Tab 1 — Hero.
			$hero_badge    = (string) electro_child_installment_field( 'inst_hero_badge', 'Giải pháp tiết kiệm năng lượng toàn diện', $page_id );
			$hero_title    = (string) electro_child_installment_field( 'inst_hero_title', "Lắp Điện Mặt Trời\nTrả Góp Ưu Đãi Lãi Suất", $page_id );
			$hero_subtitle = (string) electro_child_installment_field( 'inst_hero_subtitle', 'Tiết kiệm tới 80% hóa đơn tiền điện mỗi tháng – Trả trước chỉ từ 0đ', $page_id );
			$hero_checks   = array_filter(
				array(
					(string) electro_child_installment_field( 'inst_hero_check_1', 'Miễn phí khảo sát tại nhà', $page_id ),
					(string) electro_child_installment_field( 'inst_hero_check_2', 'Xét duyệt qua ngân hàng nhanh chóng', $page_id ),
					(string) electro_child_installment_field( 'inst_hero_check_3', 'Hỗ trợ thủ tục trọn gói', $page_id ),
				)
			);
			$hero_img_id  = (int) electro_child_installment_field( 'inst_hero_image', 0, $page_id );
			$hero_img_url = $hero_img_id ? wp_get_attachment_image_url( $hero_img_id, 'large' ) : '';
			if ( ! $hero_img_url ) {
				$hero_img_url = 'https://placehold.co/788x756/e2e8f0/475569?text=Hero+Solar+House';
			}
			$hero_img_alt = $hero_img_id ? (string) get_post_meta( $hero_img_id, '_wp_attachment_image_alt', true ) : '';
			if ( '' === $hero_img_alt ) {
				$hero_img_alt = 'Nhà lắp điện mặt trời trả góp VIC SOLAR';
			}

			// Tab 2 — Bảng tính trả góp.
			$calc_price_kwp = (float) electro_child_installment_field( 'inst_calc_price_per_kwp', 13500000, $page_id );
			$calc_rate      = (float) electro_child_installment_field( 'inst_calc_rate', 12, $page_id );
			$calc_limit     = (float) electro_child_installment_field( 'inst_calc_limit', 100000000, $page_id );
			$calc_max_term  = max( 6, (int) electro_child_installment_field( 'inst_calc_max_term', 24, $page_id ) );
			$calc_evn_price = (float) electro_child_installment_field( 'inst_calc_evn_price', 3200, $page_id );
			$calc_kwh_kwp   = (float) electro_child_installment_field( 'inst_calc_kwh_per_kwp', 115, $page_id );
			$calc_def_term  = min( 12, $calc_max_term );

			$auto_rate_txt  = rtrim( rtrim( number_format( $calc_rate, 2, '.', '' ), '0' ), '.' ) . '%';
			$auto_limit_txt = electro_child_installment_format_limit_text( $calc_limit );

			// Tab 3 — Combo sản phẩm.
			$combo_title       = (string) electro_child_installment_field( 'inst_combo_title', 'Combo sản phẩm điện mặt trời trả góp', $page_id );
			$combo_desc        = (string) electro_child_installment_field( 'inst_combo_desc', 'Các gói lắp đặt trọn gói trả góp ưu đãi lãi suất – Đầy đủ thiết bị chính hãng', $page_id );
			$combo_rate_txt    = (string) electro_child_installment_field( 'inst_combo_rate', $auto_rate_txt, $page_id );
			$combo_limit_txt   = (string) electro_child_installment_field( 'inst_combo_limit', $auto_limit_txt, $page_id );
			$combo_product_ids = electro_child_installment_field( 'inst_combo_products', array(), $page_id );
			$combo_more_url    = (string) electro_child_installment_field( 'inst_combo_more_url', '#', $page_id );

			// Tab 4 — Quy trình 4 bước.
			$process_title = (string) electro_child_installment_field( 'inst_process_title', 'Quy trình lắp đặt trả góp 4 bước nhanh chóng', $page_id );
			$steps         = array(
				(string) electro_child_installment_field( 'inst_step_1', '1. Tư Vấn & Khảo Sát', $page_id ),
				(string) electro_child_installment_field( 'inst_step_2', '2. Duyệt Hồ Sơ Trả Góp', $page_id ),
				(string) electro_child_installment_field( 'inst_step_3', '3. Thi Công Lắp Đặt', $page_id ),
				(string) electro_child_installment_field( 'inst_step_4', '4. Vận Hành & Tiết Kiệm', $page_id ),
			);

			// Tab 5 — Hình ảnh công trình.
			$gallery_title = (string) electro_child_installment_field( 'inst_gallery_title', 'Hình ảnh các công trình VIC SOLAR đã thực hiện', $page_id );
			$gallery_desc  = (string) electro_child_installment_field( 'inst_gallery_desc', 'Hơn 1.200+ hệ thống điện mặt trời đã được bàn giao và vận hành ổn định trên toàn quốc', $page_id );
			$gallery_ids   = electro_child_installment_field( 'inst_gallery_images', array(), $page_id );

			$raw_content = trim( (string) get_the_content() );
			?>

			<article id="post-<?php the_ID(); ?>" <?php post_class( 'vs-landing-article' ); ?>>

				<div class="vicsolar-installment-lp"
					data-phone="<?php echo esc_attr( $contact['phone_raw'] ); ?>"
					data-phone-display="<?php echo esc_attr( $contact['phone_display'] ); ?>"
					data-combo-rate="<?php echo esc_attr( $combo_rate_txt ); ?>"
					data-combo-limit="<?php echo esc_attr( $combo_limit_txt ); ?>">

					<!-- 1. Hero -->
					<section class="vs-hero">
						<div class="vs-container vs-hero-grid">
							<div class="vs-hero-content">
								<span class="vs-badge"><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 1s.7 2.6.7 4.8c0 2.1-1.4 3.8-3.4 3.8S7.3 7.9 7.3 5.8l.1-.4C5.2 8 4 11.2 4 14.7 4 19.3 7.6 23 12 23s8-3.7 8-8.3C20 9.1 17.4 4.1 13.5 1z"/></svg><?php echo esc_html( $hero_badge ); ?></span>
								<h1><?php echo wp_kses( nl2br( esc_html( wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />' ), "\n", $hero_title ) ) ) ), array( 'br' => array() ) ); ?></h1>
								<p class="vs-subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
								<?php if ( ! empty( $hero_checks ) ) : ?>
									<ul class="vs-checklist">
										<?php foreach ( $hero_checks as $check_item ) : ?>
											<li><svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.5" d="M4 12.5l5 5L20 6.5"/></svg><?php echo esc_html( $check_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<div class="vs-cta-group">
									<a href="<?php echo esc_url( $contact['tel_href'] ); ?>" class="vs-btn vs-btn-orange"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>Gọi <?php echo esc_html( $contact['phone_display'] ); ?></a>
									<a href="<?php echo esc_url( $contact['zalo_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="vs-btn vs-btn-zalo"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 3C6.5 3 2 6.9 2 11.7c0 2.7 1.4 5.1 3.7 6.7L5 21.5l3.5-1.8c1.1.3 2.3.5 3.5.5 5.5 0 10-3.9 10-8.6S17.5 3 12 3z"/></svg>Chat Zalo: <?php echo esc_html( $contact['phone_display'] ); ?></a>
								</div>
							</div>
							<div class="vs-hero-media">
								<img src="<?php echo esc_url( $hero_img_url ); ?>" alt="<?php echo esc_attr( $hero_img_alt ); ?>" width="788" height="756" fetchpriority="high">
							</div>
						</div>
					</section>

					<!-- 2. Bảng tính trả góp -->
					<section class="vs-calculator-sec">
						<div class="vs-container">
							<div class="vs-calc-box"
								data-price-per-kwp="<?php echo esc_attr( (string) $calc_price_kwp ); ?>"
								data-rate="<?php echo esc_attr( (string) $calc_rate ); ?>"
								data-limit="<?php echo esc_attr( (string) $calc_limit ); ?>"
								data-evn-price="<?php echo esc_attr( (string) $calc_evn_price ); ?>"
								data-kwh-per-kwp="<?php echo esc_attr( (string) $calc_kwh_kwp ); ?>">
								<div class="vs-calc-controls">
									<h2>TÍNH TOÁN KHOẢN TRẢ GÓP &amp; TIẾT KIỆM HÀNG THÁNG</h2>
									<div class="vs-calc-sliders">
										<div class="vs-control-row">
											<label for="vs-kwp-range">Công suất hệ thống <strong id="vs-kwp-val">5 kWp</strong></label>
											<input type="range" id="vs-kwp-range" min="3" max="30" step="1" value="5">
											<div class="vs-range-scale"><span>3 kWp</span><span>30 kWp</span></div>
										</div>
										<div class="vs-control-row">
											<label for="vs-term-range">Kỳ hạn trả góp <strong id="vs-term-val"><?php echo esc_html( $calc_def_term . ' tháng' ); ?></strong></label>
											<input type="range" id="vs-term-range" min="6" max="<?php echo esc_attr( (string) $calc_max_term ); ?>" step="6" value="<?php echo esc_attr( (string) $calc_def_term ); ?>">
											<div class="vs-range-scale"><span>6 tháng</span><span><?php echo esc_html( $calc_max_term . ' tháng' ); ?></span></div>
										</div>
									</div>
									<div class="vs-bill-row">
										<label for="vs-bill">Tiền điện hàng tháng hiện tại</label>
										<select id="vs-bill">
											<option value="1500000" data-suggest-kwp="3">1.500.000 đ</option>
											<option value="2500000" data-suggest-kwp="5" selected>2.500.000 đ</option>
											<option value="3500000" data-suggest-kwp="8">3.500.000 đ</option>
											<option value="5000000" data-suggest-kwp="10">5.000.000 đ</option>
											<option value="8000000" data-suggest-kwp="15">8.000.000 đ</option>
											<option value="15000000" data-suggest-kwp="20">Trên 10.000.000 đ</option>
										</select>
									</div>
								</div>
								<div class="vs-calc-result">
									<p class="vs-res-label">Ước tính trả góp hàng tháng:</p>
									<p class="vs-res-monthly" id="vs-monthly-pay">–</p>
									<p class="vs-res-label">Tiết kiệm tiền điện:</p>
									<p class="vs-res-save" id="vs-monthly-save">–</p>
									<p class="vs-res-down">Trả trước: <strong id="vs-down">0 đ</strong></p>
									<p class="vs-res-label">Lãi suất <?php echo esc_html( $auto_rate_txt ); ?>/năm · Hạn mức tối đa <?php echo esc_html( strtolower( $auto_limit_txt ) ); ?></p>
									<a href="<?php echo esc_url( $contact['tel_href'] ); ?>" class="vs-btn vs-btn-orange vs-btn-full"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>Gọi <?php echo esc_html( $contact['phone_display'] ); ?></a>
									<p class="vs-res-note">* Số liệu tham khảo (tính theo dư nợ giảm dần), báo giá chính xác sau khảo sát.</p>
								</div>
							</div>
						</div>
					</section>

					<!-- 3. Combo sản phẩm -->
					<section class="vs-combos-sec">
						<div class="vs-container">
							<h2 class="vs-sec-title"><?php echo esc_html( $combo_title ); ?></h2>
							<p class="vs-sec-desc"><?php echo esc_html( $combo_desc ); ?></p>
							<div id="vs-combo-grid" class="vs-combo-grid">
								<?php
								if ( ! empty( $combo_product_ids ) && function_exists( 'wc_get_product' ) ) :
									foreach ( $combo_product_ids as $pid ) :
										$product = wc_get_product( (int) $pid );
										if ( ! $product || 'publish' !== $product->get_status() ) {
											continue;
										}
										$p_link  = get_permalink( $product->get_id() );
										$p_title = $product->get_name();
										$p_img   = get_the_post_thumbnail_url( $product->get_id(), 'woocommerce_thumbnail' );
										if ( ! $p_img ) {
											$p_img = wc_placeholder_img_src( 'woocommerce_thumbnail' );
										}
										$p_price_num = (float) $product->get_price();
										$p_price_txt = $p_price_num > 0 ? number_format( $p_price_num, 0, ',', '.' ) . ' đ' : 'Liên hệ';
										?>
										<article class="vs-combo-card has-link">
											<img class="vs-combo-thumb" src="<?php echo esc_url( $p_img ); ?>" alt="<?php echo esc_attr( $p_title ); ?>" width="500" height="500" loading="lazy">
											<h3 class="vs-combo-name"><a class="vs-card-link" href="<?php echo esc_url( $p_link ); ?>"><?php echo esc_html( $p_title ); ?></a></h3>
											<p class="vs-combo-price"><?php echo esc_html( $p_price_txt ); ?></p>
											<p class="vs-combo-vat">(Đã bao gồm VAT)<br>Chưa bao gồm vận chuyển, lắp đặt</p>
											<p class="vs-combo-line">Lãi Suất: <strong><?php echo esc_html( $combo_rate_txt ); ?></strong></p>
											<p class="vs-combo-line">Hạn Mức: <strong class="vs-green"><?php echo esc_html( $combo_limit_txt ); ?></strong></p>
											<a class="vs-btn vs-btn-orange vs-btn-full vs-btn-sm" href="<?php echo esc_url( $contact['tel_href'] ); ?>"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>Gọi <span class="vs-hide-sm"><?php echo esc_html( $contact['phone_display'] ); ?></span><span class="vs-show-sm">ngay</span></a>
										</article>
										<?php
									endforeach;
								endif;
								?>
							</div>
							<div class="vs-more-wrap">
								<a class="vs-btn-outline vs-more-btn" href="<?php echo esc_url( $combo_more_url ); ?>"><span>Xem thêm</span><svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="3" d="M9 5l7 7-7 7"/></svg></a>
							</div>
						</div>
					</section>

					<!-- 4. Quy trình 4 bước -->
					<section class="vs-process-sec">
						<div class="vs-container">
							<h2 class="vs-sec-title"><?php echo esc_html( $process_title ); ?></h2>
							<ol class="vs-steps">
								<li class="vs-step"><span class="vs-step-ico"><svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M9 2h6v2h3a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3V2zm-1 8v2h8v-2H8zm0 4v2h6v-2H8z"/></svg></span><?php echo esc_html( $steps[0] ); ?></li>
								<li class="vs-step-arrow" aria-hidden="true"></li>
								<li class="vs-step"><span class="vs-step-ico"><svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 2h8l6 6v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1zm7 1.5V9h5.5L13 3.5zM8 13v2h8v-2H8zm0 4v2h5v-2H8z"/></svg></span><?php echo esc_html( $steps[1] ); ?></li>
								<li class="vs-step-arrow" aria-hidden="true"></li>
								<li class="vs-step"><span class="vs-step-ico"><svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg></span><?php echo esc_html( $steps[2] ); ?></li>
								<li class="vs-step-arrow" aria-hidden="true"></li>
								<li class="vs-step"><span class="vs-step-ico"><svg width="15" height="15" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/></svg></span><?php echo esc_html( $steps[3] ); ?></li>
							</ol>
						</div>
					</section>

					<!-- CTA -->
					<section class="vs-cta-sec">
						<div class="vs-container">
							<div class="vs-contact-banner">
								<h2>LIÊN HỆ TƯ VẤN &amp; NHẬN BÁO GIÁ TRẢ GÓP NGAY</h2>
								<p>Hỗ trợ khảo sát tận nơi miễn phí và xét duyệt hồ sơ nhanh trong 24h</p>
								<div class="vs-cta-group vs-center">
									<a href="<?php echo esc_url( $contact['tel_href'] ); ?>" class="vs-btn vs-btn-orange"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1l-2.3 2.2z"/></svg>Gọi Điện Thoại: <?php echo esc_html( $contact['phone_display'] ); ?></a>
									<a href="<?php echo esc_url( $contact['zalo_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="vs-btn vs-btn-zalo"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 3C6.5 3 2 6.9 2 11.7c0 2.7 1.4 5.1 3.7 6.7L5 21.5l3.5-1.8c1.1.3 2.3.5 3.5.5 5.5 0 10-3.9 10-8.6S17.5 3 12 3z"/></svg>Liên Hệ Zalo: <?php echo esc_html( $contact['phone_display'] ); ?></a>
								</div>
							</div>
						</div>
					</section>

					<!-- 5. Gallery 3x3 -->
					<section class="vs-gallery-sec">
						<div class="vs-container">
							<h2 class="vs-sec-title"><?php echo esc_html( $gallery_title ); ?></h2>
							<p class="vs-sec-desc"><?php echo esc_html( $gallery_desc ); ?></p>
							<div class="vs-gallery-3x3" id="vs-gallery-3x3">
								<?php if ( ! empty( $gallery_ids ) ) : ?>
									<?php foreach ( $gallery_ids as $idx => $img_id ) : ?>
										<?php
										$img_id  = (int) $img_id;
										$img_url = wp_get_attachment_image_url( $img_id, 'large' );
										if ( ! $img_url ) {
											continue;
										}
										$img_alt = (string) get_post_meta( $img_id, '_wp_attachment_image_alt', true );
										if ( '' === $img_alt ) {
											$img_alt = 'Công trình điện mặt trời VIC SOLAR ' . ( $idx + 1 );
										}
										?>
										<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" width="1200" height="800" loading="lazy">
									<?php endforeach; ?>
								<?php else : ?>
									<?php for ( $i = 1; $i <= 12; $i++ ) : ?>
										<img src="<?php echo esc_url( 'https://placehold.co/1200x800/e2e8f0/475569?text=Cong+Trinh+' . $i ); ?>" alt="<?php echo esc_attr( 'Công trình điện mặt trời VIC SOLAR ' . $i ); ?>" width="1200" height="800" loading="lazy">
									<?php endfor; ?>
								<?php endif; ?>
							</div>
						</div>
						<div class="vs-lightbox" id="vs-lightbox" role="dialog" aria-label="Xem ảnh công trình">
							<button type="button" class="vs-lb-close" aria-label="Đóng"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg></button>
							<button type="button" class="vs-lb-prev" aria-label="Ảnh trước"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M15 6l-6 6 6 6"/></svg></button>
							<img src="" alt="">
							<button type="button" class="vs-lb-next" aria-label="Ảnh sau"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg></button>
						</div>
					</section>

					<!-- 6. Bài SEO (lấy từ nội dung chính của Page) -->
					<section class="vs-seo-sec">
						<div class="vs-container">
							<div class="vs-seo-card">
								<div class="vs-seo-content" id="vs-seo-content">
									<?php if ( '' !== $raw_content ) : ?>
										<?php the_content(); ?>
									<?php else : ?>
										<h2>Tìm hiểu chi tiết về lắp đặt điện mặt trời trả góp tại VIC SOLAR</h2>
										<h3>1. Tại sao nên lắp đặt điện mặt trời trả góp?</h3>
										<p>Lắp đặt điện mặt trời trả góp ưu đãi lãi suất là giải pháp tài chính giúp hộ gia đình và doanh nghiệp sở hữu ngay hệ thống năng lượng tái tạo mà không cần lo về vốn đầu tư ban đầu. Chỉ với chi phí trả trước từ 0đ, bạn có thể giảm tới 80% hóa đơn tiền điện hàng tháng và dùng chính số tiền điện tiết kiệm được để trả góp.</p>
										<h3>2. Thủ tục và điều kiện đăng ký trả góp tại VIC SOLAR</h3>
										<p>Quy trình xét duyệt đơn giản và nhanh chóng trong vòng 24h. VIC SOLAR liên kết với nhiều ngân hàng và tổ chức tài chính uy tín, hỗ trợ hạn mức tới 100 triệu đồng, lãi suất ưu đãi 12%/năm, kỳ hạn linh hoạt từ 6 – 24 tháng. Khách hàng chỉ cần CCCD gắn chip, không cần thế chấp tài sản.</p>
										<h3>3. Nên chọn hệ hòa lưới hay hybrid?</h3>
										<p>Hệ hòa lưới phù hợp gia đình dùng điện chủ yếu ban ngày, chi phí thấp và hoàn vốn nhanh. Hệ hybrid có thêm pin lưu trữ Lithium, dùng được điện mặt trời cả ban đêm và khi mất điện lưới. Kỹ sư VIC SOLAR sẽ khảo sát miễn phí và đề xuất cấu hình phù hợp với hóa đơn điện của bạn.</p>
										<h3>4. Bảo hành và hậu mãi</h3>
										<p>Tấm pin bảo hành hiệu suất dài hạn theo hãng, inverter và pin lưu trữ bảo hành chính hãng. VIC SOLAR hỗ trợ giám sát từ xa và bảo trì định kỳ trong suốt thời gian sử dụng.</p>
									<?php endif; ?>
								</div>
								<div class="vs-seo-toggle-wrap">
									<button type="button" id="vs-seo-toggle-btn" class="vs-btn-outline" aria-expanded="false" aria-controls="vs-seo-content"><span>Xem thêm</span><svg width="12" height="12" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="3" d="M5 9l7 7 7-7"/></svg></button>
								</div>
							</div>
						</div>
					</section>

				</div>

			</article>

		<?php endwhile; ?>

	</main>
</div>

<?php
get_footer();

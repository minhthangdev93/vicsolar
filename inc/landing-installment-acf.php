<?php
/**
 * Landing Installment — ACF Pro field group & data helpers.
 *
 * Attached directly to pages using template-landing-installment.php.
 *
 * @package electro-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide contact info (hotline & Zalo) for the installment landing page.
 *
 * @return array{phone_raw:string,phone_display:string,tel_href:string,zalo_url:string}
 */
function electro_child_installment_get_contact() {
	global $electro_options;

	$raw = '';
	if ( is_array( $electro_options ) && ! empty( $electro_options['header_support_number'] ) ) {
		$raw = (string) $electro_options['header_support_number'];
	}
	if ( '' === trim( $raw ) ) {
		$raw = (string) apply_filters( 'electro_child_footer_hotline', '0966856555' );
	}

	$digits = preg_replace( '/\D+/', '', $raw );
	if ( '' === $digits ) {
		$digits = '0966856555';
	}

	// Format 10-digit VN phone as 0966 856 555.
	if ( 10 === strlen( $digits ) ) {
		$display = substr( $digits, 0, 4 ) . ' ' . substr( $digits, 4, 3 ) . ' ' . substr( $digits, 7, 3 );
	} else {
		$display = trim( $raw );
	}

	$zalo_url = (string) apply_filters( 'electro_child_footer_zalo_url', 'https://zalo.me/' . $digits );

	return array(
		'phone_raw'     => $digits,
		'phone_display' => $display,
		'tel_href'      => 'tel:' . $digits,
		'zalo_url'      => $zalo_url,
	);
}

/**
 * Format numeric loan limit (VND) into short Vietnamese label (e.g. 100000000 -> "100 Triệu").
 *
 * @param float|int $amount Limit in VND.
 * @return string
 */
function electro_child_installment_format_limit_text( $amount ) {
	$amount = (float) $amount;
	if ( $amount >= 1000000000 ) {
		$val = rtrim( rtrim( number_format( $amount / 1000000000, 2, '.', '' ), '0' ), '.' );
		return $val . ' Tỷ';
	}
	if ( $amount >= 1000000 ) {
		$val = rtrim( rtrim( number_format( $amount / 1000000, 2, '.', '' ), '0' ), '.' );
		return $val . ' Triệu';
	}
	return number_format( $amount, 0, ',', '.' ) . ' đ';
}

/**
 * Read an ACF field on the installment page with fallback default.
 *
 * @param string $field_name ACF field name.
 * @param mixed  $default    Default value when empty.
 * @param int    $post_id    Optional post ID.
 * @return mixed
 */
function electro_child_installment_field( $field_name, $default = '', $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, $post_id );
	} else {
		$value = get_post_meta( $post_id, $field_name, true );
	}

	if ( is_string( $value ) ) {
		return '' !== trim( $value ) ? $value : $default;
	}

	if ( is_array( $value ) ) {
		return ! empty( $value ) ? $value : $default;
	}

	return ( null !== $value && '' !== $value ) ? $value : $default;
}

/**
 * Register ACF field group for template-landing-installment.php.
 */
function electro_child_installment_register_acf() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_electro_child_landing_installment',
			'title'                 => 'Cấu hình Landing Trả Góp',
			'fields'                => array(
				// ================= TAB 1: HERO =================
				array(
					'key'       => 'field_inst_tab_hero',
					'label'     => '1. Hero',
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_inst_hero_badge',
					'label'         => 'Dòng badge trên cùng',
					'name'          => 'inst_hero_badge',
					'type'          => 'text',
					'default_value' => 'Giải pháp tiết kiệm năng lượng toàn diện',
				),
				array(
					'key'           => 'field_inst_hero_title',
					'label'         => 'Tiêu đề chính (H1)',
					'name'          => 'inst_hero_title',
					'type'          => 'textarea',
					'rows'          => 2,
					'new_lines'     => 'br',
					'default_value' => "Lắp Điện Mặt Trời\nTrả Góp Ưu Đãi Lãi Suất",
				),
				array(
					'key'           => 'field_inst_hero_subtitle',
					'label'         => 'Mô tả ngắn dưới tiêu đề',
					'name'          => 'inst_hero_subtitle',
					'type'          => 'text',
					'default_value' => 'Tiết kiệm tới 80% hóa đơn tiền điện mỗi tháng – Trả trước chỉ từ 0đ',
				),
				array(
					'key'           => 'field_inst_hero_check_1',
					'label'         => 'Checklist dòng 1',
					'name'          => 'inst_hero_check_1',
					'type'          => 'text',
					'default_value' => 'Miễn phí khảo sát tại nhà',
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_hero_check_2',
					'label'         => 'Checklist dòng 2',
					'name'          => 'inst_hero_check_2',
					'type'          => 'text',
					'default_value' => 'Xét duyệt qua ngân hàng nhanh chóng',
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_hero_check_3',
					'label'         => 'Checklist dòng 3',
					'name'          => 'inst_hero_check_3',
					'type'          => 'text',
					'default_value' => 'Hỗ trợ thủ tục trọn gói',
					'wrapper'       => array( 'width' => '34' ),
				),
				array(
					'key'           => 'field_inst_hero_image',
					'label'         => 'Ảnh Hero bên phải',
					'name'          => 'inst_hero_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'instructions'  => 'Đề xuất kích thước: 788×756 px (hoặc tỷ lệ gần vuông). Để trống sẽ dùng ảnh placeholder.',
				),

				// ================= TAB 2: BẢNG TÍNH TRẢ GÓP =================
				array(
					'key'       => 'field_inst_tab_calc',
					'label'     => '2. Bảng tính trả góp',
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_inst_calc_price_per_kwp',
					'label'         => 'Đơn giá tham khảo / kWp (đ)',
					'name'          => 'inst_calc_price_per_kwp',
					'type'          => 'number',
					'default_value' => 13500000,
					'min'           => 1000000,
					'step'          => 100000,
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_calc_rate',
					'label'         => 'Lãi suất (%/năm)',
					'name'          => 'inst_calc_rate',
					'type'          => 'number',
					'default_value' => 12,
					'min'           => 0,
					'max'           => 100,
					'step'          => 0.1,
					'instructions'  => 'Tự đồng bộ sang dòng Lãi suất trên các card Combo (nếu Tab 3 để trống).',
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_calc_limit',
					'label'         => 'Hạn mức vay tối đa (đ)',
					'name'          => 'inst_calc_limit',
					'type'          => 'number',
					'default_value' => 100000000,
					'min'           => 1000000,
					'step'          => 1000000,
					'instructions'  => 'Tự đồng bộ sang dòng Hạn mức trên các card Combo (nếu Tab 3 để trống).',
					'wrapper'       => array( 'width' => '34' ),
				),
				array(
					'key'           => 'field_inst_calc_max_term',
					'label'         => 'Kỳ hạn trả góp tối đa (tháng)',
					'name'          => 'inst_calc_max_term',
					'type'          => 'number',
					'default_value' => 24,
					'min'           => 6,
					'max'           => 60,
					'step'          => 6,
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_calc_evn_price',
					'label'         => 'Giá điện EVN tham khảo (đ/kWh)',
					'name'          => 'inst_calc_evn_price',
					'type'          => 'number',
					'default_value' => 3200,
					'min'           => 500,
					'step'          => 100,
					'wrapper'       => array( 'width' => '33' ),
				),
				array(
					'key'           => 'field_inst_calc_kwh_per_kwp',
					'label'         => 'Sản lượng điện (kWh/kWp/tháng)',
					'name'          => 'inst_calc_kwh_per_kwp',
					'type'          => 'number',
					'default_value' => 115,
					'min'           => 50,
					'max'           => 250,
					'step'          => 5,
					'wrapper'       => array( 'width' => '34' ),
				),

				// ================= TAB 3: COMBO SẢN PHẨM =================
				array(
					'key'       => 'field_inst_tab_combos',
					'label'     => '3. Combo sản phẩm',
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_inst_combo_title',
					'label'         => 'Tiêu đề section',
					'name'          => 'inst_combo_title',
					'type'          => 'text',
					'default_value' => 'Combo sản phẩm điện mặt trời trả góp',
				),
				array(
					'key'           => 'field_inst_combo_desc',
					'label'         => 'Phụ đề section',
					'name'          => 'inst_combo_desc',
					'type'          => 'text',
					'default_value' => 'Các gói lắp đặt trọn gói trả góp ưu đãi lãi suất – Đầy đủ thiết bị chính hãng',
				),
				array(
					'key'          => 'field_inst_combo_rate',
					'label'        => 'Lãi suất hiển thị trên card (tùy chọn)',
					'name'         => 'inst_combo_rate',
					'type'         => 'text',
					'placeholder'  => 'Để trống sẽ tự lấy theo Tab 2 (VD: 12%)',
					'instructions' => 'Chỉ nhập khi muốn hiển thị text khác với Tab 2 (VD: Từ 0%).',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'          => 'field_inst_combo_limit',
					'label'        => 'Hạn mức hiển thị trên card (tùy chọn)',
					'name'         => 'inst_combo_limit',
					'type'         => 'text',
					'placeholder'  => 'Để trống sẽ tự lấy theo Tab 2 (VD: 100 Triệu)',
					'instructions' => 'Chỉ nhập khi muốn hiển thị text khác với Tab 2 (VD: Tới 100 Triệu).',
					'wrapper'      => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_inst_combo_products',
					'label'         => 'Chọn sản phẩm hiển thị',
					'name'          => 'inst_combo_products',
					'type'          => 'relationship',
					'post_type'     => array( 'product' ),
					'filters'       => array( 'search' ),
					'elements'      => array( 'featured_image' ),
					'return_format' => 'id',
					'instructions'  => 'Gõ tên sản phẩm để tìm, bấm chọn và kéo thả để sắp xếp thứ tự. Tự lấy ảnh đại diện, tên, giá bán và link sản phẩm.',
				),
				array(
					'key'           => 'field_inst_combo_more_url',
					'label'         => 'Đường dẫn nút "Xem thêm"',
					'name'          => 'inst_combo_more_url',
					'type'          => 'text',
					'default_value' => '#',
					'placeholder'   => 'https://vicsolar.vn/cua-hang/',
				),

				// ================= TAB 4: QUY TRÌNH 4 BƯỚC =================
				array(
					'key'       => 'field_inst_tab_process',
					'label'     => '4. Quy trình 4 bước',
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_inst_process_title',
					'label'         => 'Tiêu đề section',
					'name'          => 'inst_process_title',
					'type'          => 'text',
					'default_value' => 'Quy trình lắp đặt trả góp 4 bước nhanh chóng',
				),
				array(
					'key'           => 'field_inst_step_1',
					'label'         => 'Bước 1',
					'name'          => 'inst_step_1',
					'type'          => 'text',
					'default_value' => '1. Tư Vấn & Khảo Sát',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_inst_step_2',
					'label'         => 'Bước 2',
					'name'          => 'inst_step_2',
					'type'          => 'text',
					'default_value' => '2. Duyệt Hồ Sơ Trả Góp',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_inst_step_3',
					'label'         => 'Bước 3',
					'name'          => 'inst_step_3',
					'type'          => 'text',
					'default_value' => '3. Thi Công Lắp Đặt',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'           => 'field_inst_step_4',
					'label'         => 'Bước 4',
					'name'          => 'inst_step_4',
					'type'          => 'text',
					'default_value' => '4. Vận Hành & Tiết Kiệm',
					'wrapper'       => array( 'width' => '50' ),
				),

				// ================= TAB 5: HÌNH ẢNH CÔNG TRÌNH =================
				array(
					'key'       => 'field_inst_tab_gallery',
					'label'     => '5. Hình ảnh công trình',
					'name'      => '',
					'type'      => 'tab',
					'placement' => 'top',
				),
				array(
					'key'           => 'field_inst_gallery_title',
					'label'         => 'Tiêu đề section',
					'name'          => 'inst_gallery_title',
					'type'          => 'text',
					'default_value' => 'Hình ảnh các công trình VIC SOLAR đã thực hiện',
				),
				array(
					'key'           => 'field_inst_gallery_desc',
					'label'         => 'Phụ đề section',
					'name'          => 'inst_gallery_desc',
					'type'          => 'text',
					'default_value' => 'Hơn 1.200+ hệ thống điện mặt trời đã được bàn giao và vận hành ổn định trên toàn quốc',
				),
				array(
					'key'           => 'field_inst_gallery_images',
					'label'         => 'Thư viện ảnh công trình',
					'name'          => 'inst_gallery_images',
					'type'          => 'gallery',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'insert'        => 'append',
					'library'       => 'all',
					'instructions'  => 'Chọn nhiều ảnh từ Thư viện ảnh, có thể kéo thả sắp xếp hoặc xóa bớt. Đề xuất kích thước: 1200×800 px (tỷ lệ 3:2).',
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'template-landing-installment.php',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'electro_child_installment_register_acf' );

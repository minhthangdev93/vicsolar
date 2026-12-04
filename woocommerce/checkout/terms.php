<?php
/**
 * Checkout terms and conditions area.
 *
 * @package electro-child
 * @version 3.4.0
 */

defined( 'ABSPATH' ) || exit;

if ( apply_filters( 'woocommerce_checkout_show_terms', true ) && function_exists( 'wc_terms_and_conditions_checkbox_enabled' ) ) {
	do_action( 'woocommerce_checkout_before_terms_and_conditions' );

	$terms_url   = home_url( '/dieu-kien-giao-dich-chung/' );
	$privacy_url = home_url( '/chinh-sach-bao-mat-2/' );

	// Hide default checkout privacy notice above the terms checkbox.
	remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_checkout_privacy_policy_text', 20 );
	?>
	<div class="woocommerce-terms-and-conditions-wrapper">
		<?php
		/**
		 * Terms and conditions hook used to inject content.
		 *
		 * @hooked wc_terms_and_conditions_page_content() Shows t&c page content. Priority 30.
		 */
		do_action( 'woocommerce_checkout_terms_and_conditions' );
		?>

		<?php if ( wc_terms_and_conditions_checkbox_enabled() ) : ?>
			<p class="form-row validate-required">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
					<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="terms" <?php checked( apply_filters( 'woocommerce_terms_is_checked_default', isset( $_POST['terms'] ) ), true ); // phpcs:ignore WordPress.Security.NonceVerification.Missing ?> id="terms" />
					<span class="woocommerce-terms-and-conditions-checkbox-text">
						<?php
						echo wp_kses(
							sprintf(
								/* translators: 1: terms URL, 2: privacy policy URL */
								__( 'Tôi đã đọc, hiểu và đồng ý với <a href="%1$s" target="_blank" rel="noopener noreferrer">Điều kiện giao dịch chung</a> và <a href="%2$s" target="_blank" rel="noopener noreferrer">Chính sách bảo mật thông tin</a> của Công ty TNHH Năng Lượng Vic Solar.', 'electro-child' ),
								esc_url( $terms_url ),
								esc_url( $privacy_url )
							),
							array(
								'a' => array(
									'href'   => true,
									'target' => true,
									'rel'    => true,
								),
							)
						);
						?>
					</span>&nbsp;<abbr class="required" title="<?php esc_attr_e( 'required', 'woocommerce' ); ?>">*</abbr>
				</label>
				<input type="hidden" name="terms-field" value="1" />
			</p>
		<?php endif; ?>
	</div>
	<?php

	do_action( 'woocommerce_checkout_after_terms_and_conditions' );
}

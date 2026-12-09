<?php
/**
 * BWC Options Admin Page
 *
 * Sets up the options plugin.
 *
 * @author      BWC
 * @package     BWC/Options Admin Page
 */

?>

<?php
if ( ! current_user_can( 'manage_woocommerce' ) ):
  wp_die( esc_html__( 'You do not have permission to access this page.', 'bw-coupon' ) );
endif;

if ( ! empty( $_GET['coupon_id'] ) ):
  $coupon_id = absint( $_GET['coupon_id'] );
  $nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
  if ( ! wp_verify_nonce( $nonce, 'bwc_send_coupon_' . $coupon_id ) ):
    wp_die( esc_html__( 'Invalid request.', 'bw-coupon' ) );
  endif;
  $r = bwc_send_email($coupon_id);
  if($r):
      echo esc_html__( 'Successfully Send Coupon PDF','bw-coupon' ) . ' ' . esc_html( (string) $coupon_id );
  endif;

else:
?>

<div class="wrap">
	<div id="bwc">
		<div id="gs-middle">
			<?php require_once BWC_DIR . 'admin/includes/gs-middle-options-page.php'; ?>
		</div>
	</div>
</div>

<?php
endif;

?>
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$bplvf_block_id   = wp_unique_id( 'bPlVoiceFeedback-' );
$bplvf_attributes = function_exists( 'bplvf_sanitize_block_attributes' ) ? bplvf_sanitize_block_attributes( $attributes ) : $attributes;
?>
<div <?php echo wp_kses_post( get_block_wrapper_attributes() ); ?> id='<?php echo esc_attr( $bplvf_block_id ); ?>' data-attributes='<?php echo esc_attr( wp_json_encode( $bplvf_attributes ) ); ?>' data-nonce='<?php echo esc_attr( wp_create_nonce( 'wp_rest' ) ); ?>'></div>

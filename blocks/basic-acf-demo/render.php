<?php
/**
 * Server render template for the ACF Demo Block.
 *
 * This file is intentionally simple and heavily commented because it is meant
 * as a teaching example for how ACF block rendering works.
 *
 * Variables passed in by WordPress/ACF:
 * - $block:   Block settings and attributes.
 * - $content: Saved inner block content (unused in this example).
 * - $is_preview: True in editor preview, false on frontend.
 * - $post_id: Current post ID.
 */

// Build wrapper attributes so editor and frontend share consistent block classes.
$wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'demo-acf-block-basic-demo',
	)
);

/*
 * In a real project you would create an ACF field group and attach it to this
 * block. We use two field names in this demo: "heading" and "body".
 */
$heading = function_exists( 'get_field' ) ? get_field( 'heading' ) : '';
$body    = function_exists( 'get_field' ) ? get_field( 'body' ) : '';

// Some static analyzers do not know this variable is provided to block templates.
$is_preview = ! empty( $is_preview );

/*
 * When the block inserter preview renders from block.json "example" data,
 * values may appear in $block['data']. This fallback makes the preview useful
 * even before a field group is created.
 */
if ( empty( $heading ) && ! empty( $block['data']['heading'] ) ) {
	$heading = $block['data']['heading'];
}

if ( empty( $body ) && ! empty( $block['data']['body'] ) ) {
	$body = $block['data']['body'];
}

// Sensible defaults for first-run demos.
if ( empty( $heading ) ) {
	$heading = 'Hello from the ACF Demo Block';
}

if ( empty( $body ) ) {
	$body = 'Create an ACF field group with "heading" and "body" fields, then assign it to this block.';
}
?>
<section <?php echo wp_kses_data( $wrapper ); ?>>
	<h3><?php echo esc_html( $heading ); ?></h3>
	<p><?php echo esc_html( $body ); ?></p>
	<?php if ( $is_preview ) : ?>
		<p><em><?php esc_html_e( 'Editor preview mode is active.', 'demo-acf-block' ); ?></em></p>
	<?php endif; ?>
</section>

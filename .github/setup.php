<?php
/**
 * Playground setup for the demo-acf-block plugin.
 *
 * This script is intentionally procedural and heavily commented so it can be
 * read as a teaching example.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create (or update) a published demo page that contains our custom block,
 * then make that page the site's front page.
 *
 * Why this exists:
 * - Playground instances are disposable, so we seed content automatically.
 * - New learners can immediately see the block on the frontend.
 * - We also set Reading Settings options programmatically for consistency.
 */
function demo_acf_block_playground_setup() {
	$slug         = 'acf-demo-block';
	$title        = 'ACF Demo Block Test Page';
	$block_markup = '<!-- wp:demo-acf-block/basic-acf-demo /-->';

	$existing_page = get_page_by_path( $slug, OBJECT, 'page' );

	if ( $existing_page instanceof WP_Post ) {
		$page_id = wp_update_post(
			array(
				'ID'           => $existing_page->ID,
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $block_markup,
				'post_status'  => 'publish',
			),
			true
		);
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $block_markup,
				'post_status'  => 'publish',
			),
			true
		);
	}

	if ( is_wp_error( $page_id ) || ! $page_id ) {
		return;
	}

	// Equivalent to Settings > Reading: "Your homepage displays" => "A static page".
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $page_id );

	// Keep posts page unset for this demo so the homepage is focused on the block.
	update_option( 'page_for_posts', 0 );
}


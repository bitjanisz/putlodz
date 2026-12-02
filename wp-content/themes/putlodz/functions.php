<?php
/**
 * putlodz theme bootstrap.
 *
 * @package putlodz
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

define('PUTLODZ_THEME_VERSION', '0.1.0');

/**
 * Theme supports and menus.
 */
function putlodz_setup(): void
{
	load_theme_textdomain('putlodz', get_template_directory() . '/languages');

	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	]);

	register_nav_menus([
		'primary' => __('Menu główne', 'putlodz'),
	]);
}
add_action('after_setup_theme', 'putlodz_setup');

/**
 * Front-end assets.
 */
function putlodz_enqueue_assets(): void
{
	wp_enqueue_style(
		'putlodz-main',
		get_template_directory_uri() . '/assets/css/main.css',
		[],
		PUTLODZ_THEME_VERSION
	);
}
add_action('wp_enqueue_scripts', 'putlodz_enqueue_assets');

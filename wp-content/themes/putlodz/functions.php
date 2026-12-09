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

define('PUTLODZ_THEME_VERSION', '0.3.6');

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
		'putlodz-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'putlodz-main',
		get_template_directory_uri() . '/assets/css/main.css',
		['putlodz-fonts'],
		PUTLODZ_THEME_VERSION
	);

	wp_enqueue_script(
		'putlodz-main',
		get_template_directory_uri() . '/assets/js/main.js',
		[],
		PUTLODZ_THEME_VERSION,
		true
	);
}
add_action('wp_enqueue_scripts', 'putlodz_enqueue_assets');

/**
 * Theme favicon from PUT logo.
 */
function putlodz_favicon(): void
{
	$icon = get_template_directory_uri() . '/assets/images/put-logo.png';
	printf(
		'<link rel="icon" href="%1$s" type="image/png">%2$s<link rel="apple-touch-icon" href="%1$s">%2$s',
		esc_url($icon),
		"\n"
	);
}
add_action('wp_head', 'putlodz_favicon', 1);

/**
 * Image placeholder box used until real assets are provided.
 *
 * @param string $label Human-readable description of the intended image.
 * @param string $ratio CSS aspect-ratio value, e.g. 16 / 9.
 * @param string $extra_class Optional extra CSS classes.
 */
function putlodz_image_placeholder(string $label, string $ratio = '16 / 9', string $extra_class = ''): void
{
	$classes = trim('media-placeholder ' . $extra_class);
	printf(
		'<div class="%1$s" style="--placeholder-ratio:%2$s" role="img" aria-label="%3$s"><span class="media-placeholder__label">Obraz: %4$s</span></div>',
		esc_attr($classes),
		esc_attr($ratio),
		esc_attr($label),
		esc_html($label)
	);
}

/**
 * Offer services used in nav dropdown and offer section.
 *
 * @return array<int, array{slug:string,title:string,image:string}> Filename under assets/images/, or placeholder label when no file yet.
 */
function putlodz_get_services(): array
{
	return [
		[
			'slug'  => 'frezowanie',
			'title' => 'Frezowanie',
			'image' => 'offer-frezowanie.jpg',
		],
		[
			'slug'  => 'toczenie',
			'title' => 'Toczenie',
			'image' => 'offer-toczenie.jpg',
		],
		[
			'slug'  => 'plazma-laser',
			'title' => 'Plazma / laser',
			'image' => 'offer-plazma-laser.jpg',
		],
		[
			'slug'  => 'spawanie',
			'title' => 'Spawanie',
			'image' => 'offer-spawanie.jpg',
		],
		[
			'slug'  => 'szlifowanie',
			'title' => 'Szlifowanie',
			'image' => 'offer-szlifowanie.jpg',
		],
	];
}

/**
 * Handle contact form submissions (no file upload backend yet).
 */
function putlodz_handle_contact_form(): void
{
	if (
		!isset($_POST['putlodz_contact_nonce']) ||
		!wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['putlodz_contact_nonce'])), 'putlodz_contact')
	) {
		wp_safe_redirect(add_query_arg('kontakt', 'blad', home_url('/#kontakt')));
		exit;
	}

	$name    = isset($_POST['contact_name']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_name'])) : '';
	$company = isset($_POST['contact_company']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_company'])) : '';
	$email   = isset($_POST['contact_email']) ? sanitize_email(wp_unslash((string) $_POST['contact_email'])) : '';
	$phone   = isset($_POST['contact_phone']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_phone'])) : '';
	$service = isset($_POST['contact_service']) ? sanitize_text_field(wp_unslash((string) $_POST['contact_service'])) : '';
	$message = isset($_POST['contact_message']) ? sanitize_textarea_field(wp_unslash((string) $_POST['contact_message'])) : '';
	$privacy = !empty($_POST['contact_privacy']);

	if ($name === '' || $email === '' || !is_email($email) || $message === '' || !$privacy) {
		wp_safe_redirect(add_query_arg('kontakt', 'blad', home_url('/#kontakt')));
		exit;
	}

	$to      = 'biuro@putbiuro.com.pl';
	$subject = 'Zapytanie ze strony putlodz.pl — ' . $name;
	$body    = "Imię i nazwisko: {$name}\n";
	$body   .= "Firma: {$company}\n";
	$body   .= "E-mail: {$email}\n";
	$body   .= "Telefon: {$phone}\n";
	$body   .= "Usługa: {$service}\n\n";
	$body   .= "Treść zapytania:\n{$message}\n";

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	];

	$sent = wp_mail($to, $subject, $body, $headers);
	$status = $sent ? 'ok' : 'blad';

	wp_safe_redirect(add_query_arg('kontakt', $status, home_url('/#kontakt')));
	exit;
}
add_action('admin_post_nopriv_putlodz_contact', 'putlodz_handle_contact_form');
add_action('admin_post_putlodz_contact', 'putlodz_handle_contact_form');

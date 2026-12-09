<?php
/**
 * Header template.
 *
 * @package putlodz
 */

declare(strict_types=1);

$services = putlodz_get_services();
$logo_url = get_template_directory_uri() . '/assets/images/put-logo.png';
$is_front = is_front_page();

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#content"><?php esc_html_e('Przejdź do treści', 'putlodz'); ?></a>

<div class="site-chrome<?php echo $is_front ? '' : ' is-solid'; ?>" data-site-chrome>
	<div class="top-bar">
		<div class="site-shell top-bar__inner">
			<p class="top-bar__company">PUT Produkcja – Usługi – Technologia Sp. z o.o.</p>
			<ul class="top-bar__contacts">
				<li>
					<a href="tel:+48321234567">
						<svg class="icon" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.3 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
						+48 32 123 45 67
					</a>
				</li>
				<li>
					<a href="mailto:biuro@put.com.pl">
						<svg class="icon" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>
						biuro@put.com.pl
					</a>
				</li>
			</ul>
		</div>
	</div>

	<header class="site-header">
		<div class="site-shell site-header__inner">
			<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">
				<img
					class="site-brand__logo"
					src="<?php echo esc_url($logo_url); ?>"
					alt="<?php echo esc_attr__('PUT — strona główna', 'putlodz'); ?>"
					width="160"
					height="56"
					decoding="async"
				>
			</a>

			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-nav-toggle>
				<span class="screen-reader-text"><?php esc_html_e('Menu', 'putlodz'); ?></span>
				<span class="nav-toggle__bars" aria-hidden="true"></span>
			</button>

			<nav id="primary-nav" class="site-nav" aria-label="<?php esc_attr_e('Główne', 'putlodz'); ?>" data-primary-nav>
				<ul class="site-nav__list">
					<li><a href="#o-nas">O nas</a></li>
					<li class="site-nav__item--dropdown" data-dropdown>
						<button type="button" class="site-nav__dropdown-trigger" aria-expanded="false" data-dropdown-trigger>
							Oferta
							<svg class="icon icon--chevron" width="12" height="12" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 10l5 5 5-5z"/></svg>
						</button>
						<ul class="site-nav__dropdown" data-dropdown-panel>
							<?php foreach ($services as $service) : ?>
								<li>
									<a href="#oferta-<?php echo esc_attr($service['slug']); ?>">
										<?php echo esc_html($service['title']); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li><a href="#wspolpracujemy">W liczbach</a></li>
				</ul>
				<a class="button button--primary site-nav__cta" href="#kontakt">
					Kontakt
					<svg class="icon" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</a>
			</nav>
		</div>
	</header>
</div>

<main id="content">

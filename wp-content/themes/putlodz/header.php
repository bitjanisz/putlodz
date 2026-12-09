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
							<svg class="icon icon--chevron" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
								<path fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
							</svg>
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
				<a class="button button--primary site-nav__cta" href="#kontakt">Kontakt</a>
			</nav>
		</div>
	</header>
</div>

<main id="content">

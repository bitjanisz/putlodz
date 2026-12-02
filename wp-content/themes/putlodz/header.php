<?php
/**
 * Header template.
 *
 * @package putlodz
 */

declare(strict_types=1);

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
<header class="site-header">
	<div class="site-shell site-header__inner">
		<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>">putlodz.pl</a>
		<nav class="site-nav" aria-label="<?php esc_attr_e('Główne', 'putlodz'); ?>">
			<?php
			wp_nav_menu([
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => false,
				'depth'          => 1,
			]);
			?>
		</nav>
	</div>
</header>
<main id="content" class="site-main">
	<div class="site-shell">

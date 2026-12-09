<?php
/**
 * Footer template.
 *
 * @package putlodz
 */

declare(strict_types=1);

?>
</main>

<footer class="site-subfooter">
	<div class="site-shell site-subfooter__inner">
		<div class="site-subfooter__brand">
			<img
				class="site-brand__logo site-brand__logo--sm"
				src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/put-logo.png'); ?>"
				alt="PUT"
				width="96"
				height="34"
				decoding="async"
			>
			<span class="site-subfooter__name">PUT Produkcja – Usługi – Technologia Sp. z o.o.</span>
		</div>
		<nav class="site-subfooter__nav" aria-label="<?php esc_attr_e('Stopka', 'putlodz'); ?>">
			<a href="#o-nas">O nas</a>
			<a href="#oferta">Oferta</a>
			<a href="#wspolpracujemy">W liczbach</a>
			<a href="<?php echo esc_url(home_url('/polityka-prywatnosci/')); ?>">Polityka prywatności</a>
		</nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

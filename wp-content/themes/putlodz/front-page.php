<?php
/**
 * Front page view.
 *
 * @package putlodz
 */

declare(strict_types=1);

get_header();
?>
<section class="hero">
	<p class="hero__eyebrow"><?php esc_html_e('Wizytówka', 'putlodz'); ?></p>
	<h1 class="hero__title">putlodz.pl</h1>
	<p class="hero__lead">
		<?php esc_html_e('Lokalny motyw z widokami w repozytorium — gotowy do rozbudowy o kolejne strony i sekcje.', 'putlodz'); ?>
	</p>
	<div class="hero__actions">
		<a class="button button--primary" href="<?php echo esc_url(home_url('/kontakt/')); ?>">
			<?php esc_html_e('Kontakt', 'putlodz'); ?>
		</a>
		<a class="button button--ghost" href="<?php echo esc_url(admin_url()); ?>">
			<?php esc_html_e('Panel WP', 'putlodz'); ?>
		</a>
	</div>
</section>
<?php
get_footer();

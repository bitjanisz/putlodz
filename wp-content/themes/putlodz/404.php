<?php
/**
 * 404 view.
 *
 * @package putlodz
 */

declare(strict_types=1);

get_header();
?>
<section class="content-block">
	<h1><?php esc_html_e('Nie znaleziono strony', 'putlodz'); ?></h1>
	<p><?php esc_html_e('Sprawdź adres lub wróć na stronę główną.', 'putlodz'); ?></p>
	<p><a class="button button--primary" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Strona główna', 'putlodz'); ?></a></p>
</section>
<?php
get_footer();

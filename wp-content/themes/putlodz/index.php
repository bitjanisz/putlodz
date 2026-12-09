<?php
/**
 * Fallback index view (blog listing).
 *
 * @package putlodz
 */

declare(strict_types=1);

get_header();
?>
<div class="page-shell">
	<section class="content-block">
		<h1><?php esc_html_e('Wpisy', 'putlodz'); ?></h1>
		<div class="posts-list">
			<?php if (have_posts()) : ?>
				<?php while (have_posts()) : ?>
					<?php the_post(); ?>
					<article <?php post_class('post-card'); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>
			<?php else : ?>
				<p><?php esc_html_e('Brak wpisów do wyświetlenia.', 'putlodz'); ?></p>
			<?php endif; ?>
		</div>
	</section>
</div>
<?php
get_footer();

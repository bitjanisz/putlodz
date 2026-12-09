<?php
/**
 * Single post view.
 *
 * @package putlodz
 */

declare(strict_types=1);

get_header();
?>
<div class="page-shell">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>
		<article <?php post_class('content-block'); ?>>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; ?>
</div>
<?php
get_footer();

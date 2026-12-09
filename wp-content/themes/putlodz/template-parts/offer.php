<?php
/**
 * Offer / services section.
 *
 * @package putlodz
 */

declare(strict_types=1);

$services = putlodz_get_services();
?>
<section id="oferta" class="offer section">
	<div class="site-shell">
		<div class="offer__header">
			<div class="offer__intro">
				<p class="section-tag">
					<span class="section-tag__dash" aria-hidden="true"></span>
					Oferta
				</p>
				<h2 class="section-title">Kompleksowa obróbka metali.</h2>
				<p class="section-lead">Pięć obszarów usług. Jeden partner do współpracy.</p>
			</div>
			<a class="offer__all-link" href="#kontakt">Zapytaj o wycenę</a>
		</div>

		<div class="offer__grid">
			<?php foreach ($services as $index => $service) : ?>
				<?php
				$image_file = $service['image'];
				$image_path = get_template_directory() . '/assets/images/' . $image_file;
				$has_image  = is_file($image_path);
				$cta_label  = sprintf('Zapytaj o wycenę: %s', $service['title']);
				?>
				<article id="oferta-<?php echo esc_attr($service['slug']); ?>" class="offer-card">
					<a class="offer-card__link" href="#kontakt" aria-label="<?php echo esc_attr($cta_label); ?>">
						<div class="offer-card__media">
							<?php if ($has_image) : ?>
								<img
									class="offer-card__image"
									src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $image_file); ?>"
									alt=""
									width="1280"
									height="720"
									loading="lazy"
									decoding="async"
								>
							<?php else : ?>
								<?php putlodz_image_placeholder($image_file, '4 / 3', 'media-placeholder--offer'); ?>
							<?php endif; ?>
						</div>
						<div class="offer-card__body">
							<div class="offer-card__meta">
								<p class="offer-card__index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?> /</p>
								<h3 class="offer-card__title"><?php echo esc_html($service['title']); ?></h3>
							</div>
							<span class="offer-card__cta" aria-hidden="true">
								<span class="offer-card__cta-text">
									<span class="offer-card__cta-full">Zapytaj o wycenę</span>
									<span class="offer-card__cta-short">Zapytaj</span>
								</span>
							</span>
						</div>
					</a>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

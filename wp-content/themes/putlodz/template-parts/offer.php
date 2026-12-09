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
			<a class="offer__all-link" href="#oferta">
				Zobacz pełną ofertę
				<svg class="icon" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
			</a>
		</div>

		<div class="offer__grid">
			<?php foreach ($services as $index => $service) : ?>
				<?php
				$image_file = $service['image'];
				$image_path = get_template_directory() . '/assets/images/' . $image_file;
				$has_image  = is_file($image_path);
				?>
				<article id="oferta-<?php echo esc_attr($service['slug']); ?>" class="offer-card">
					<div class="offer-card__media">
						<?php if ($has_image) : ?>
							<img
								class="offer-card__image"
								src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $image_file); ?>"
								alt="<?php echo esc_attr($service['title']); ?>"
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
						<p class="offer-card__index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?> /</p>
						<h3 class="offer-card__title"><?php echo esc_html($service['title']); ?></h3>
						<a class="offer-card__arrow" href="#kontakt" aria-label="<?php echo esc_attr(sprintf('Zapytaj o usługę: %s', $service['title'])); ?>">
							<svg class="icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

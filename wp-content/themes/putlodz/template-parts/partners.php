<?php
/**
 * Partners section.
 *
 * @package putlodz
 */

declare(strict_types=1);

$partners = ['ABB', 'FESTO', 'Valeo', 'BOSCH', 'SKF'];
?>
<section id="wspolpracujemy" class="partners section">
	<div class="site-shell partners__row">
		<div class="partners__intro">
			<p class="section-tag">
				<span class="section-tag__dash" aria-hidden="true"></span>
				Współpracujemy
			</p>
			<h2 class="section-title">Współpraca oparta na zaufaniu.</h2>
		</div>
		<ul class="partners__logos">
			<?php foreach ($partners as $partner) : ?>
				<li class="partners__logo">
					<?php
					putlodz_image_placeholder(
						sprintf('Logo partnera %s (skala szarości)', $partner),
						'3 / 1',
						'media-placeholder--logo'
					);
					?>
					<span class="partners__logo-name"><?php echo esc_html($partner); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
/**
 * About section.
 *
 * @package putlodz
 */

declare(strict_types=1);

?>
<section id="o-nas" class="about section">
	<div class="site-shell about__grid">
		<div class="about__media">
			<span class="about__accent" aria-hidden="true"></span>
			<img
				class="about__image"
				src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/about-detale.jpg'); ?>"
				alt="Precyzyjne detale metalowe na stole warsztatowym"
				width="1280"
				height="720"
				loading="lazy"
				decoding="async"
			>
		</div>
		<div class="about__content">
			<p class="section-tag">
				<span class="section-tag__dash" aria-hidden="true"></span>
				O nas
			</p>
			<h2 class="section-title">Wiedza, technologia i solidne wykonanie.</h2>
			<p>
				PUT specjalizuje się w kompleksowej obróbce metali dla klientów przemysłowych i biznesowych.
				Łączymy doświadczenie technologiczne z rzetelnym podejściem do terminów i jakości.
			</p>
			<p>
				Od frezowania i toczenia, przez cięcie plazmą i laserem, po spawanie oraz szlifowanie —
				realizujemy zlecenia od prototypu po serie produkcyjne, dbając o powtarzalność i precyzję wykonania.
			</p>
			<p class="about__closing">Produkcja. Usługi. Technologia.</p>
		</div>
	</div>
</section>

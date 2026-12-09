<?php
/**
 * Hero section.
 *
 * @package putlodz
 */

declare(strict_types=1);

$hero_image = get_template_directory_uri() . '/assets/images/hero-cnc.jpg';
?>
<section class="hero" aria-labelledby="hero-title">
	<div class="hero__media" aria-hidden="true">
		<img
			class="hero__image"
			src="<?php echo esc_url($hero_image); ?>"
			alt=""
			width="1920"
			height="1080"
			decoding="async"
			fetchpriority="high"
		>
		<span class="hero__overlay"></span>
	</div>
	<div class="site-shell">
		<div class="hero__content">
			<p class="section-tag section-tag--on-dark">
				<span class="section-tag__dash" aria-hidden="true"></span>
				Produkcja / Usługi / Technologia
			</p>
			<h1 id="hero-title" class="hero__title">
				<span class="hero__title-line">Precyzja wykonania.</span>
				<span class="hero__title-line hero__title-line--accent">Solidność współpracy.</span>
			</h1>
			<p class="hero__lead">Kompleksowe usługi obróbki metali dla przemysłu i biznesu.</p>
			<div class="hero__actions">
				<a class="button button--primary" href="#oferta">
					Poznaj ofertę
					<svg class="icon" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
				</a>
				<a class="button button--ghost-light" href="#kontakt">Zapytaj o wycenę</a>
			</div>
		</div>
	</div>
</section>

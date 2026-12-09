<?php
/**
 * Features bar under hero.
 *
 * @package putlodz
 */

declare(strict_types=1);

$features = [
	[
		'title' => 'Kompleksowa obróbka metali',
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 2.5v2.2M12 19.3v2.2M4.2 4.2l1.6 1.6M18.2 18.2l1.6 1.6M2.5 12h2.2M19.3 12h2.2M4.2 19.8l1.6-1.6M18.2 5.8l1.6-1.6"/></svg>',
	],
	[
		'title' => 'Dokładność wykonania',
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M4 7h16M8 7V5a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path fill="none" stroke="currentColor" stroke-width="1.8" d="M6 7h12v12a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V7z"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M9 12h6M9 16h4"/></svg>',
	],
	[
		'title' => 'Partnerska współpraca',
		'icon'  => '<svg width="28" height="28" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M8 14c-2.2 0-4 1.3-4 3v2h8v-2c0-1.7-1.8-3-4-3zM16 14c-1 0-1.9.3-2.6.8M20 19v-2c0-1.4-1.2-2.5-2.8-2.9"/><circle cx="8" cy="9" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="16" cy="9" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>',
	],
];
?>
<section class="features" aria-label="<?php esc_attr_e('Atuty', 'putlodz'); ?>">
	<div class="site-shell features__grid">
		<?php foreach ($features as $feature) : ?>
			<div class="features__item">
				<span class="features__icon"><?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG ?></span>
				<p class="features__title"><?php echo esc_html($feature['title']); ?></p>
			</div>
		<?php endforeach; ?>
	</div>
</section>

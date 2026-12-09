<?php
/**
 * Contact section + map.
 *
 * @package putlodz
 */

declare(strict_types=1);

$map_query = rawurlencode('Aleksandrowska 67/93, 90-001 Łódź');
$map_src   = 'https://maps.google.com/maps?q=' . $map_query . '&z=15&hl=pl&output=embed';
?>
<section id="kontakt" class="contact section">
	<div class="contact__backdrop" aria-hidden="true">
		<img
			class="contact__backdrop-image"
			src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/contact-gear-bg.jpg'); ?>"
			alt=""
			width="1280"
			height="720"
			loading="lazy"
			decoding="async"
		>
		<span class="contact__backdrop-overlay"></span>
	</div>
	<div class="site-shell contact__grid">
		<div class="contact__info">
			<p class="section-tag section-tag--on-dark">
				<span class="section-tag__dash" aria-hidden="true"></span>
				Kontakt
			</p>
			<h2 class="section-title section-title--light">Porozmawiajmy o Twoim projekcie.</h2>
			<p class="contact__lead">
				Potrzebujesz wyceny lub chcesz dowiedzieć się więcej o naszych usługach? Skontaktuj się z nami.
			</p>
			<ul class="contact__details">
				<li>
					<svg class="icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11z"/><circle cx="12" cy="10" r="2.5" fill="none" stroke="currentColor" stroke-width="1.8"/></svg>
					<span>PUT Produkcja – Usługi – Technologia Sp. z o.o.<br>Aleksandrowska 67/93, 90-001 Łódź</span>
				</li>
				<li>
					<svg class="icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1.1-.3 1.2.4 2.5.6 3.8.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.6.6 3.8.1.4 0 .8-.3 1.1L6.6 10.8z"/></svg>
					<a href="tel:+48422809051">42 280 90 51</a>
				</li>
				<li>
					<svg class="icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>
					<a href="mailto:biuro@putbiuro.com.pl">biuro@putbiuro.com.pl</a>
				</li>
				<li>
					<svg class="icon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="1.8"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M12 7v5l3 2"/></svg>
					<span class="contact__hours">
						<span class="contact__hours-label">Godziny pracy biura</span>
						<span class="contact__hours-row"><span>Pon. – pt.</span><span>8:00 – 16:00</span></span>
						<span class="contact__hours-row"><span>Sob. – nd.</span><span>nieczynne</span></span>
					</span>
				</li>
			</ul>
		</div>

		<div class="contact__map-wrap">
			<div class="contact__map">
				<iframe
					title="<?php echo esc_attr__('Mapa dojazdu — Aleksandrowska 67/93, Łódź', 'putlodz'); ?>"
					src="<?php echo esc_url($map_src); ?>"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					allowfullscreen
				></iframe>
			</div>
			<p class="contact__map-link">
				<a href="<?php echo esc_url('https://www.google.com/maps/search/?api=1&query=' . $map_query); ?>" target="_blank" rel="noopener noreferrer">
					Otwórz w Google Maps
				</a>
			</p>
		</div>
	</div>
</section>

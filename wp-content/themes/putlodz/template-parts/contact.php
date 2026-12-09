<?php
/**
 * Contact section + form.
 *
 * @package putlodz
 */

declare(strict_types=1);

$status  = isset($_GET['kontakt']) ? sanitize_text_field(wp_unslash((string) $_GET['kontakt'])) : '';
$services = putlodz_get_services();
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

		<div class="contact__form-wrap">
			<?php if ($status === 'ok') : ?>
				<p class="form-alert form-alert--ok" role="status">Dziękujemy — zapytanie zostało wysłane.</p>
			<?php elseif ($status === 'blad') : ?>
				<p class="form-alert form-alert--error" role="alert">Nie udało się wysłać formularza. Sprawdź wymagane pola i spróbuj ponownie.</p>
			<?php endif; ?>

			<form class="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" novalidate>
				<input type="hidden" name="action" value="putlodz_contact">
				<?php wp_nonce_field('putlodz_contact', 'putlodz_contact_nonce'); ?>

				<div class="contact-form__grid">
					<label class="field">
						<span class="field__label">Imię i nazwisko *</span>
						<input type="text" name="contact_name" required autocomplete="name">
					</label>
					<label class="field">
						<span class="field__label">Nazwa firmy</span>
						<input type="text" name="contact_company" autocomplete="organization">
					</label>
					<label class="field">
						<span class="field__label">Adres e-mail *</span>
						<input type="email" name="contact_email" required autocomplete="email">
					</label>
					<label class="field">
						<span class="field__label">Numer telefonu</span>
						<input type="tel" name="contact_phone" autocomplete="tel">
					</label>
				</div>

				<label class="field">
					<span class="field__label">Wybierz usługę</span>
					<select name="contact_service">
						<option value="">Wybierz usługę</option>
						<?php foreach ($services as $service) : ?>
							<option value="<?php echo esc_attr($service['title']); ?>"><?php echo esc_html($service['title']); ?></option>
						<?php endforeach; ?>
					</select>
				</label>

				<label class="field">
					<span class="field__label">Treść zapytania *</span>
					<textarea name="contact_message" rows="5" required></textarea>
				</label>

				<div class="field field--attachment" aria-label="Załącznik (tylko UI)">
					<span class="field__attachment">
						<svg class="icon" width="16" height="16" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M21 12.5V17a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V8a4 4 0 0 1 4-4h5.5"/><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M15 3h6v6M14 10l7-7"/></svg>
						Dodaj dokumentację techniczną (PDF, DWG, STEP, do 10 MB)
					</span>
					<span class="field__hint">Upload załączników — w kolejnym etapie.</span>
				</div>

				<label class="field field--checkbox">
					<input type="checkbox" name="contact_privacy" value="1" required>
					<span>Zapoznałem się z <a href="<?php echo esc_url(home_url('/polityka-prywatnosci/')); ?>">polityką prywatności</a>. *</span>
				</label>

				<button class="button button--primary button--wide" type="submit">Wyślij zapytanie</button>
			</form>
		</div>
	</div>
</section>

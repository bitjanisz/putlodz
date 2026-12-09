<?php
/**
 * Trust / cooperation stats section.
 *
 * @package putlodz
 */

declare(strict_types=1);

$stats = [
	[
		'value'  => 15,
		'suffix' => '+',
		'label'  => 'lat doświadczenia',
	],
	[
		'value'  => 12000,
		'suffix' => '+',
		'label'  => 'wytworzonych elementów',
	],
	[
		'value'  => 980,
		'suffix' => '+',
		'label'  => 'zrealizowanych zleceń',
	],
	[
		'value'  => 98,
		'suffix' => '%',
		'label'  => 'terminowości dostaw',
	],
];
?>
<section id="wspolpracujemy" class="trust section">
	<div class="site-shell">
		<div class="trust__intro">
			<p class="section-tag">
				<span class="section-tag__dash" aria-hidden="true"></span>
				Współpraca
			</p>
			<h2 class="section-title">Partner, na którego możesz liczyć.</h2>
			<p class="section-lead trust__lead">
				Stawiamy na jasną komunikację, dotrzymane terminy i jakość od pierwszego prototypu
				po powtarzalne serie. Dzięki temu firmy wracają do nas z kolejnymi projektami —
				i polecają PUT dalej.
			</p>
		</div>

		<ul class="trust__stats" data-trust-stats>
			<?php foreach ($stats as $stat) : ?>
				<li class="trust__stat">
					<p class="trust__value">
						<span
							class="trust__number"
							data-count-to="<?php echo esc_attr((string) $stat['value']); ?>"
							data-count-suffix="<?php echo esc_attr($stat['suffix']); ?>"
						>0<?php echo esc_html($stat['suffix']); ?></span>
					</p>
					<p class="trust__label"><?php echo esc_html($stat['label']); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

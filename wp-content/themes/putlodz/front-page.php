<?php
/**
 * Front page — PUT landing.
 *
 * @package putlodz
 */

declare(strict_types=1);

get_header();

get_template_part('template-parts/hero');
get_template_part('template-parts/features');
get_template_part('template-parts/about');
get_template_part('template-parts/offer');
get_template_part('template-parts/partners');
get_template_part('template-parts/contact');

get_footer();

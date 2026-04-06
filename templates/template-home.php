<?php

/**
 * Template Name: Home
 * Template Post Type: page
 *
 * @package EconomyPost
 */

get_header();

$economypost_sections        = economypost_get_homepage_sections();
$economypost_sections_by_key = economypost_get_homepage_sections_by_key();
$economypost_term_ids        = array_values(
	array_filter(
		array_map(
			static fn(array $economypost_section): int => $economypost_section['term'] instanceof WP_Term ? (int) $economypost_section['term']->term_id : 0,
			$economypost_sections
		)
	)
);

$economypost_hero_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => false,
	)
);

$economypost_hero_posts    = $economypost_hero_query->posts;
$economypost_hero_post_ids = array_map(
	static fn(WP_Post $economypost_post): int => (int) $economypost_post->ID,
	$economypost_hero_posts
);

$economypost_latest_side_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => $economypost_hero_post_ids,
		'ignore_sticky_posts' => true,
		'category__in'        => $economypost_term_ids,
	)
);

$economypost_investigations_query = economypost_get_homepage_section_query('big-investigations', 3);
$economypost_business_query       = economypost_get_homepage_section_query('business', 3);
$economypost_education_query      = economypost_get_homepage_section_query('education', 3);
$economypost_govbiz_query         = economypost_get_homepage_section_query('government-business', 3);
$economypost_banking_finance_term = economypost_get_category_by_candidate_slugs( array( 'banking-and-finance', 'banking-finance' ) );
$economypost_banking_finance_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_banking_finance_term instanceof WP_Term ) {
	unset( $economypost_banking_finance_args['post__in'] );
	$economypost_banking_finance_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_banking_finance_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_banking_finance_query = new WP_Query( $economypost_banking_finance_args );
$economypost_banking_finance_url = '#';

if ( $economypost_banking_finance_term instanceof WP_Term ) {
	$economypost_banking_finance_link = get_term_link( $economypost_banking_finance_term );

	if ( ! is_wp_error( $economypost_banking_finance_link ) ) {
		$economypost_banking_finance_url = $economypost_banking_finance_link;
	}
}
$economypost_energy_power_term = economypost_get_category_by_candidate_slugs( array( 'energy-and-power', 'energy-power', 'energy', 'power' ) );
$economypost_energy_power_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_energy_power_term instanceof WP_Term ) {
	unset( $economypost_energy_power_args['post__in'] );
	$economypost_energy_power_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_energy_power_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_energy_power_query = new WP_Query( $economypost_energy_power_args );
$economypost_energy_power_url   = '#';

if ( $economypost_energy_power_term instanceof WP_Term ) {
	$economypost_energy_power_link = get_term_link( $economypost_energy_power_term );

	if ( ! is_wp_error( $economypost_energy_power_link ) ) {
		$economypost_energy_power_url = $economypost_energy_power_link;
	}
}
$economypost_economy_parent_term = economypost_get_category_by_candidate_slugs( array( 'economy' ) );
$economypost_economy_parent_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 5,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_economy_parent_term instanceof WP_Term ) {
	unset( $economypost_economy_parent_args['post__in'] );
	$economypost_economy_parent_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_economy_parent_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_economy_parent_query = new WP_Query( $economypost_economy_parent_args );
$economypost_economy_parent_url   = '#';

if ( $economypost_economy_parent_term instanceof WP_Term ) {
	$economypost_economy_parent_link = get_term_link( $economypost_economy_parent_term );

	if ( ! is_wp_error( $economypost_economy_parent_link ) ) {
		$economypost_economy_parent_url = $economypost_economy_parent_link;
	}
}
$economypost_business_parent_term = economypost_get_category_by_candidate_slugs( array( 'business' ) );
$economypost_business_parent_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_business_parent_term instanceof WP_Term ) {
	unset( $economypost_business_parent_args['post__in'] );
	$economypost_business_parent_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_business_parent_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_business_parent_query = new WP_Query( $economypost_business_parent_args );
$economypost_business_parent_url   = '#';

if ( $economypost_business_parent_term instanceof WP_Term ) {
	$economypost_business_parent_link = get_term_link( $economypost_business_parent_term );

	if ( ! is_wp_error( $economypost_business_parent_link ) ) {
		$economypost_business_parent_url = $economypost_business_parent_link;
	}
}
$economypost_capital_market_term = economypost_get_category_by_candidate_slugs( array( 'capital-market', 'capital-markets' ) );
$economypost_capital_market_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_capital_market_term instanceof WP_Term ) {
	unset( $economypost_capital_market_args['post__in'] );
	$economypost_capital_market_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_capital_market_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_capital_market_parent_query = new WP_Query( $economypost_capital_market_args );
$economypost_capital_market_url          = '#';

if ( $economypost_capital_market_term instanceof WP_Term ) {
	$economypost_capital_market_link = get_term_link( $economypost_capital_market_term );

	if ( ! is_wp_error( $economypost_capital_market_link ) ) {
		$economypost_capital_market_url = $economypost_capital_market_link;
	}
}
$economypost_real_sector_term = economypost_get_category_by_candidate_slugs( array( 'real-sector-and-manufacturing', 'real-sector-manufacturing', 'real-sector', 'manufacturing' ) );
$economypost_real_sector_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_real_sector_term instanceof WP_Term ) {
	unset( $economypost_real_sector_args['post__in'] );
	$economypost_real_sector_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_real_sector_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_real_sector_query = new WP_Query( $economypost_real_sector_args );
$economypost_real_sector_url   = '#';

if ( $economypost_real_sector_term instanceof WP_Term ) {
	$economypost_real_sector_link = get_term_link( $economypost_real_sector_term );

	if ( ! is_wp_error( $economypost_real_sector_link ) ) {
		$economypost_real_sector_url = $economypost_real_sector_link;
	}
}
$economypost_environment_term = economypost_get_category_by_candidate_slugs( array( 'environment', 'environment-and-health', 'environment-health', 'climate' ) );
$economypost_environment_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_environment_term instanceof WP_Term ) {
	unset( $economypost_environment_args['post__in'] );
	$economypost_environment_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_environment_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_environment_query = new WP_Query( $economypost_environment_args );
$economypost_environment_url   = '#';

if ( $economypost_environment_term instanceof WP_Term ) {
	$economypost_environment_link = get_term_link( $economypost_environment_term );

	if ( ! is_wp_error( $economypost_environment_link ) ) {
		$economypost_environment_url = $economypost_environment_link;
	}
}
$economypost_education_parent_term = economypost_get_category_by_candidate_slugs( array( 'education' ) );
$economypost_education_parent_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_education_parent_term instanceof WP_Term ) {
	unset( $economypost_education_parent_args['post__in'] );
	$economypost_education_parent_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_education_parent_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_education_parent_query = new WP_Query( $economypost_education_parent_args );
$economypost_education_parent_url   = '#';

if ( $economypost_education_parent_term instanceof WP_Term ) {
	$economypost_education_parent_link = get_term_link( $economypost_education_parent_term );

	if ( ! is_wp_error( $economypost_education_parent_link ) ) {
		$economypost_education_parent_url = $economypost_education_parent_link;
	}
}
$economypost_investigations_parent_term = economypost_get_category_by_candidate_slugs( array( 'big-investigations', 'big-investigation', 'investigations', 'investigation' ) );
$economypost_investigations_parent_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 2,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_investigations_parent_term instanceof WP_Term ) {
	unset( $economypost_investigations_parent_args['post__in'] );
	$economypost_investigations_parent_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_investigations_parent_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_investigations_parent_query = new WP_Query( $economypost_investigations_parent_args );
$economypost_investigations_parent_url   = '#';

if ( $economypost_investigations_parent_term instanceof WP_Term ) {
	$economypost_investigations_parent_link = get_term_link( $economypost_investigations_parent_term );

	if ( ! is_wp_error( $economypost_investigations_parent_link ) ) {
		$economypost_investigations_parent_url = $economypost_investigations_parent_link;
	}
}
$economypost_factchecks_term = economypost_get_category_by_candidate_slugs( array( 'factchecks', 'fact-checks', 'factcheck', 'fact-check' ) );
$economypost_factchecks_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'ignore_sticky_posts' => true,
	'post__in'            => array( 0 ),
);

if ( $economypost_factchecks_term instanceof WP_Term ) {
	unset( $economypost_factchecks_args['post__in'] );
	$economypost_factchecks_args['tax_query'] = array(
		array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => array( (int) $economypost_factchecks_term->term_id ),
			'include_children' => true,
		),
	);
}

$economypost_factchecks_query = new WP_Query( $economypost_factchecks_args );
$economypost_factchecks_url   = '#';

if ( $economypost_factchecks_term instanceof WP_Term ) {
	$economypost_factchecks_link = get_term_link( $economypost_factchecks_term );

	if ( ! is_wp_error( $economypost_factchecks_link ) ) {
		$economypost_factchecks_url = $economypost_factchecks_link;
	}
}
$economypost_economy_query        = economypost_get_homepage_section_query('economy', 1);
$economypost_capital_query        = economypost_get_homepage_section_query('capital-market', 2);
$economypost_oilgas_query         = economypost_get_homepage_section_query('oil-and-gas', 4);
$economypost_interviews_query     = economypost_get_homepage_section_query('interviews', 3);
$economypost_updates_query        = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'post__not_in'        => $economypost_hero_post_ids,
		'ignore_sticky_posts' => true,
		'category__in'        => $economypost_term_ids,
	)
);
$economypost_most_read_query      = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'category__in'        => $economypost_term_ids,
		'orderby'             => 'comment_count',
		'order'               => 'DESC',
	)
);
$economypost_posts_page_id       = (int) get_option( 'page_for_posts' );
$economypost_latest_updates_url  = $economypost_posts_page_id > 0 ? get_permalink( $economypost_posts_page_id ) : home_url( '/' );

$economypost_render_teaser_column = static function (string $economypost_key, string $economypost_icon, WP_Query $economypost_query) use ($economypost_sections_by_key): void {
	$economypost_label = $economypost_sections_by_key[$economypost_key]['label'] ?? ucwords(str_replace('-', ' ', $economypost_key));
	$economypost_posts = $economypost_query->posts;
	$economypost_lead  = $economypost_posts[0] ?? null;
	$economypost_link  = isset($economypost_sections_by_key[$economypost_key]) ? economypost_get_homepage_section_url($economypost_sections_by_key[$economypost_key]) : '#';
	$economypost_anchor = $economypost_sections_by_key[$economypost_key]['anchor'] ?? '';
?>
	<div class="flex flex-col gap-5" id="<?php echo esc_attr($economypost_anchor); ?>">
		<div class="flex items-center gap-2 border-b border-outline-variant/30 pb-2">
			<span class="material-symbols-outlined text-primary text-sm"><?php echo esc_html($economypost_icon); ?></span>
			<h3 class="font-label text-xs font-black uppercase tracking-widest"><a href="<?php echo esc_url($economypost_link); ?>"><?php echo esc_html($economypost_label); ?></a></h3>
		</div>

		<?php if ($economypost_lead instanceof WP_Post) : ?>
			<div class="group cursor-pointer">
				<h4 class="font-headline text-xl font-bold transition-colors group-hover:text-primary">
					<a href="<?php echo esc_url(get_permalink($economypost_lead)); ?>"><?php echo esc_html(get_the_title($economypost_lead)); ?></a>
				</h4>
				<p class="mt-2 text-xs text-secondary"><?php echo esc_html(economypost_get_post_summary($economypost_lead->ID, 16)); ?></p>
			</div>
			<ul class="flex flex-col gap-3">
				<?php foreach (array_slice($economypost_posts, 1, 2) as $economypost_item) : ?>
					<li class="border-l-2 border-outline-variant pl-4 text-sm font-medium transition-colors hover:border-primary">
						<a href="<?php echo esc_url(get_permalink($economypost_item)); ?>"><?php echo esc_html(get_the_title($economypost_item)); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<div class="group cursor-pointer">
				<h4 class="font-headline text-xl font-bold transition-colors group-hover:text-primary"><?php echo esc_html($economypost_label); ?></h4>
				<p class="mt-2 text-xs text-secondary"><?php esc_html_e('This desk will populate automatically once posts are published in the category.', 'economypost'); ?></p>
			</div>
		<?php endif; ?>
	</div>
<?php
};
?>

<main class="pt-10">
	<!-- Section: homepage hero with the latest lead story and supporting latest-across-desks items -->
	<section class="mt-12 mb-24 px-4 md:px-8">
		<div class="mx-auto w-full max-w-7xl">
			<div class="mx-auto grid w-full max-w-8xl grid-cols-12 gap-10">
				<div class="col-span-12 flex flex-col gap-6 lg:col-span-8">
					<?php if (! empty($economypost_hero_posts)) : ?>
						<div class="swiper hero-swiper w-full">
							<div class="swiper-wrapper">
								<?php foreach ($economypost_hero_posts as $economypost_hero_post) : ?>
									<div class="swiper-slide">
										<!-- Feature: lead hero story slider card -->
										<article class="flex flex-col gap-6">
											<div class="group relative aspect-[16/9] w-full overflow-hidden bg-surface-container-low">
												<a href="<?php echo esc_url(get_permalink($economypost_hero_post)); ?>">
													<img class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" src="<?php echo esc_url(economypost_get_post_image_url($economypost_hero_post->ID, 'full')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_hero_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
												</a>
												<div class="absolute left-6 top-6 flex gap-2">
													<span class="bg-primary px-3 py-1 font-label text-[10px] font-bold uppercase tracking-widest text-on-primary"><?php esc_html_e('Latest', 'economypost'); ?></span>
													<span class="border border-outline-variant/20 bg-surface-container-lowest px-3 py-1 font-label text-[10px] font-bold uppercase tracking-widest text-on-surface"><?php echo esc_html(economypost_get_primary_category_label($economypost_hero_post->ID)); ?></span>
												</div>
											</div>
											<div>
												<h1 class="mb-4 font-headline text-4xl font-black leading-snug tracking-tighter"><a href="<?php echo esc_url(get_permalink($economypost_hero_post)); ?>"><?php echo esc_html(get_the_title($economypost_hero_post)); ?></a></h1>
												<p class="font-body text-xl leading-relaxed text-secondary tracking-tight"><?php echo esc_html(economypost_get_post_summary($economypost_hero_post->ID, 34)); ?></p>
											</div>
										</article>
									</div>
								<?php endforeach; ?>
							</div>
							<button class="hero-swiper-button hero-swiper-button-prev" type="button" aria-label="<?php esc_attr_e('Previous top story', 'economypost'); ?>">
								<span class="material-symbols-outlined">arrow_back</span>
							</button>
							<button class="hero-swiper-button hero-swiper-button-next" type="button" aria-label="<?php esc_attr_e('Next top story', 'economypost'); ?>">
								<span class="material-symbols-outlined">arrow_forward</span>
							</button>
							<div class="mt-6 flex items-center justify-between gap-4">
								<div class="hero-swiper-pagination flex items-center gap-2"></div>
								<p class="font-label text-[10px] font-bold uppercase tracking-[0.24em] text-secondary"><?php esc_html_e('Top Stories', 'economypost'); ?></p>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<!-- Feature: latest across desks sidebar with supporting stories and editorial outlook note -->
				<div class="col-span-12 flex flex-col gap-6 border-outline-variant/10 lg:col-span-4 lg:border-l lg:pl-10">
					<?php if ($economypost_latest_side_query->have_posts()) : ?>
						<?php foreach ($economypost_latest_side_query->posts as $economypost_side_post) : ?>
							<!-- Feature: supporting headline beside the main hero -->
							<div class="flex flex-col gap-3">
								<span class="font-label text-[10px] font-bold uppercase tracking-widest text-primary"><?php echo esc_html(economypost_get_primary_category_label($economypost_side_post->ID)); ?></span>
								<h2 class="cursor-pointer font-headline text-2xl font-bold leading-tight transition-colors hover:text-primary">
									<a href="<?php echo esc_url(get_permalink($economypost_side_post)); ?>"><?php echo esc_html(get_the_title($economypost_side_post)); ?></a>
								</h2>
								<p class="font-body text-sm text-secondary"><?php echo esc_html(economypost_get_post_summary($economypost_side_post->ID, 18)); ?></p>
							</div>
							<?php if (end($economypost_latest_side_query->posts) !== $economypost_side_post) : ?>
								<div class="h-px w-full bg-outline-variant/20"></div>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

		<!-- Section: fast latest updates feed plus most-read sidebar -->
<section class="mb-24 px-4 md:px-8" id="desk-latest-updates">
	<div class="mx-auto grid w-full max-w-7xl grid-cols-1 gap-12 lg:grid-cols-12">
		<div class="lg:col-span-8">
			<div class="mb-8 flex items-end justify-between gap-4 border-b border-outline-variant pb-2">
				<h2 class="font-label text-xs font-black uppercase tracking-[0.3em]">
					<?php esc_html_e('Latest Updates', 'economypost'); ?>
				</h2>
				<a class="font-label text-[10px] font-bold uppercase tracking-[0.22em] text-primary hover:underline" href="<?php echo esc_url($economypost_latest_updates_url); ?>">
					<?php esc_html_e('View All', 'economypost'); ?>
				</a>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
				<?php foreach ($economypost_updates_query->posts as $economypost_post) : ?>
					<!-- Feature: quick-read update card -->
					<article class="flex items-start gap-4">
						<div class="shrink-0">
							<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
								<img
									class="h-[72px] w-[72px] object-cover"
									src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'thumbnail')); ?>"
									alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>"
									onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
						</div>

						<div class="min-w-0">
							<h3 class="font-headline text-sm md:text-lg font-bold leading-tight">
								<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
									<?php echo esc_html(get_the_title($economypost_post)); ?>
								</a>
							</h3>
							<p class="mt-2 font-label text-[10px] font-bold uppercase tracking-[0.18em] text-secondary">
								<?php echo esc_html(get_the_date('F j, Y', $economypost_post)); ?>
							</p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Feature: most-read sidebar -->
		<div class="lg:col-span-4">
			<div class="flex flex-col gap-6 bg-surface-container-high p-8">
				<h2 class="border-b border-outline-variant pb-2 font-label text-xs font-black uppercase tracking-widest">
					<?php esc_html_e('Most Read', 'economypost'); ?>
				</h2>

				<div class="space-y-8">
					<?php foreach ($economypost_most_read_query->posts as $economypost_index => $economypost_post) : ?>
						<div class="flex gap-4">
							<span class="font-headline text-3xl font-bold text-outline-variant">
								<?php echo esc_html(str_pad((string) ($economypost_index + 1), 2, '0', STR_PAD_LEFT)); ?>
							</span>
							<h3 class="text-sm font-bold">
								<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
									<?php echo esc_html(get_the_title($economypost_post)); ?>
								</a>
					</h3>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

	<!--1. Banking and Finance Section -->
	<section class="space-y-12 bg-secondary-container p-16">
	<div class="max-w-7xl mx-auto w-full">
		<div class="flex justify-between items-end border-b border-on-surface/10 pb-4 mb-8">
			<h2 class="text-4xl font-extrabold tracking-tight">Banking &amp; Finance</h2>
			<a class="label-mono text-xs font-bold text-primary hover:underline" href="<?php echo esc_url($economypost_banking_finance_url); ?>">View All</a>
		</div>

		<div class="grid grid-cols-12 gap-8">
			<?php $economypost_banking_finance_lead = $economypost_banking_finance_query->posts[0] ?? null; ?>

			<!-- Main Sector Lead -->
			<div class="col-span-12 lg:col-span-4 bg-white p-8">
				<?php if ($economypost_banking_finance_lead instanceof WP_Post) : ?>
					<?php
					$economypost_banking_finance_lead_term      = economypost_get_post_category_term_for_parent($economypost_banking_finance_lead->ID, $economypost_banking_finance_term instanceof WP_Term ? (int) $economypost_banking_finance_term->term_id : 0);
					$economypost_banking_finance_lead_term_link = $economypost_banking_finance_lead_term instanceof WP_Term ? get_term_link($economypost_banking_finance_lead_term) : '';
					?>
					<div class="block">
						<div class="label-mono text-[10px] font-bold text-primary mb-4">
							<?php if ($economypost_banking_finance_lead_term instanceof WP_Term && ! is_wp_error($economypost_banking_finance_lead_term_link)) : ?>
								<a href="<?php echo esc_url($economypost_banking_finance_lead_term_link); ?>">
									<?php echo esc_html($economypost_banking_finance_lead_term->name); ?>
								</a>
							<?php else : ?>
								<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_banking_finance_lead->ID, $economypost_banking_finance_term instanceof WP_Term ? (int) $economypost_banking_finance_term->term_id : 0)); ?>
							<?php endif; ?>
						</div>

						<a href="<?php echo esc_url(get_permalink($economypost_banking_finance_lead)); ?>">
							<h3 class="text-2xl font-bold leading-tight mb-6">
								<?php echo esc_html(get_the_title($economypost_banking_finance_lead)); ?>
							</h3>
						</a>

						<img
							alt="<?php echo esc_attr(get_the_title($economypost_banking_finance_lead)); ?>"
							class="w-full h-64 object-cover mb-6 grayscale hover:grayscale-0 transition-all duration-500"
							src="<?php echo esc_url(economypost_get_post_image_url($economypost_banking_finance_lead->ID, 'large')); ?>"
							onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />

						<p class="text-stone-600 mb-6">
							<?php echo esc_html(economypost_get_post_summary($economypost_banking_finance_lead->ID, 26)); ?>
						</p>
					</div>
				<?php else : ?>
					<div class="label-mono text-[10px] font-bold text-primary mb-4">Lead Story: Banking &amp; Finance</div>
					<h3 class="text-2xl font-bold leading-tight mb-6">Capital Recapitalization: Tier-1 Banks Secure External Funding Amid Tight Naira Liquidity.</h3>
					<img alt="Banking" class="w-full h-64 object-cover mb-6 grayscale hover:grayscale-0 transition-all duration-500" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
					<p class="text-stone-600 mb-6">The Central Bank’s mandate has triggered a series of rights issues and mergers across the financial sector...</p>
				<?php endif; ?>
			</div>

			<!-- Sector Grid: stacked -->
			<div class="col-span-12 lg:col-span-4 grid grid-cols-1 gap-4 content-start auto-rows-min self-start">
				<?php $economypost_banking_finance_cards = array_slice($economypost_banking_finance_query->posts, 1, 4); ?>

				<?php if (! empty($economypost_banking_finance_cards)) : ?>
					<?php foreach ($economypost_banking_finance_cards as $economypost_post) : ?>
						<?php
						$economypost_banking_finance_card_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_banking_finance_term instanceof WP_Term ? (int) $economypost_banking_finance_term->term_id : 0);
						$economypost_banking_finance_card_term_link = $economypost_banking_finance_card_term instanceof WP_Term ? get_term_link($economypost_banking_finance_card_term) : '';
						?>
						<div class="bg-white/50 p-6 border-t border-outline-variant/30 hover:bg-white transition-colors self-start">
							<div class="flex items-start gap-4">
								<img
									class="h-24 w-24 shrink-0 object-cover"
									src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>"
									alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>"
									onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />

								<div>
									<p class="label-mono text-[11px] font-black text-stone-400 mb-2">
										<?php if ($economypost_banking_finance_card_term instanceof WP_Term && ! is_wp_error($economypost_banking_finance_card_term_link)) : ?>
											<a href="<?php echo esc_url($economypost_banking_finance_card_term_link); ?>">
												<?php echo esc_html($economypost_banking_finance_card_term->name); ?>
											</a>
										<?php else : ?>
											<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_post->ID, $economypost_banking_finance_term instanceof WP_Term ? (int) $economypost_banking_finance_term->term_id : 0)); ?>
										<?php endif; ?>
									</p>

									<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
										<h3 class="font-bold text-sm leading-tight">
											<?php echo esc_html(get_the_title($economypost_post)); ?>
										</h3>
									</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="bg-white/50 p-6 border-t border-outline-variant/30 self-start">
						<div class="flex items-start gap-4">
							<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Banking and Finance', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<div>
								<p class="label-mono text-[11px] font-black text-stone-400 mb-2">Banking &amp; Finance</p>
								<h3 class="font-bold text-sm leading-tight">Supporting Banking &amp; Finance stories will appear here as soon as posts are published.</h3>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Third Column: Energy and Power -->
			<div class="col-span-12 lg:col-span-4 bg-on-tertiary-fixed-variant/20 text-on-primary-fixed p-6 space-y-8 relative overflow-hidden self-start">
				<div class="absolute top-0 right-0 p-4 opacity-10">
					<span class="material-symbols-outlined text-[12rem]" data-weight="fill">policy</span>
				</div>

				<div class="space-y-2 relative z-10">
					<h2 class="text-2xl font-extrabold tracking-tight">
						<a href="<?php echo esc_url($economypost_energy_power_url); ?>">Energy and Power</a>
					</h2>
					<p class="label-mono text-[10px] font-bold tracking-[0.2em]"><?php echo esc_html($economypost_energy_power_term instanceof WP_Term ? $economypost_energy_power_term->name . ' desk' : 'Latest energy desk coverage'); ?></p>
				</div>

				<div class="space-y-8 relative z-10">
					<?php if ($economypost_energy_power_query->have_posts()) : ?>
						<?php foreach ($economypost_energy_power_query->posts as $economypost_post) : ?>
							<?php
							$economypost_energy_power_card_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_energy_power_term instanceof WP_Term ? (int) $economypost_energy_power_term->term_id : 0);
							$economypost_energy_power_card_term_link = $economypost_energy_power_card_term instanceof WP_Term ? get_term_link($economypost_energy_power_card_term) : '';
							?>
							<article class="flex items-start gap-4 border-b border-white/20 pb-8">
								<a class="shrink-0" href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
									<img class="h-24 w-24 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
								</a>
								<div>
									<?php if ($economypost_energy_power_card_term instanceof WP_Term && ! is_wp_error($economypost_energy_power_card_term_link)) : ?>
										<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em]">
											<a href="<?php echo esc_url($economypost_energy_power_card_term_link); ?>"><?php echo esc_html($economypost_energy_power_card_term->name); ?></a>
										</p>
									<?php endif; ?>
									<h4 class="text-lg font-bold leading-tight">
										<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a>
									</h4>
								</div>
							</article>
						<?php endforeach; ?>
					<?php else : ?>
						<article class="flex items-start gap-4 border-b border-white/20 pb-8">
							<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Energy and Power', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<div>
								<h4 class="text-lg font-bold leading-tight">Energy and Power stories will appear here as soon as posts are published.</h4>
							</div>
						</article>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

	<!-- 2. Economy -->
	<section class="space-y-12 py-20">
		<div class="max-w-7xl mx-auto w-full">
			<div class="flex justify-between items-end border-b border-on-surface/10 pb-4">
				<h2 class="text-4xl font-extrabold tracking-tight">Economy</h2>
				<a class="label-mono text-xs font-bold text-primary hover:underline" href="<?php echo esc_url($economypost_economy_parent_url); ?>">View All Policy Intelligence</a>
			</div>
			<?php
			$economypost_economy_posts         = $economypost_economy_parent_query->posts;
			$economypost_economy_column_one    = array_slice($economypost_economy_posts, 0, 2);
			$economypost_economy_column_two    = array_slice($economypost_economy_posts, 2, 2);
			$economypost_economy_featured_post = $economypost_economy_posts[4] ?? null;
			?>
			<div class="grid grid-cols-1 md:grid-cols-3 gap-12 pt-10">
				<!-- Group: Economy Column One -->
				<div class="space-y-6">
					<div class="space-y-8">
						<?php if (! empty($economypost_economy_column_one)) : ?>
							<?php foreach ($economypost_economy_column_one as $economypost_post) : ?>
								<?php
								$economypost_economy_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0);
								$economypost_economy_term_link = $economypost_economy_term instanceof WP_Term ? get_term_link($economypost_economy_term) : '';
								?>
								<article class="group flex items-start gap-4">
									<div class="flex-1">
										<span class="text-[10px] text-primary font-bold label-mono">
											<?php if ($economypost_economy_term instanceof WP_Term && ! is_wp_error($economypost_economy_term_link)) : ?>
												<a href="<?php echo esc_url($economypost_economy_term_link); ?>"><?php echo esc_html($economypost_economy_term->name); ?></a>
											<?php else : ?>
												<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0)); ?>
											<?php endif; ?>
										</span>
										<h4 class="mt-2 text-xl font-bold leading-tight transition-colors group-hover:text-primary">
											<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a>
										</h4>
									</div>
									<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
										<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<article class="group flex items-start gap-4">
								<div class="flex-1">
									<span class="text-[10px] text-primary font-bold label-mono">Economy</span>
									<h4 class="mt-2 text-xl font-bold leading-tight transition-colors group-hover:text-primary">Economy stories will appear here as soon as posts are published.</h4>
								</div>
								<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Economy', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</article>
						<?php endif; ?>
					</div>
				</div>
				<!-- Group: Economy Column Two -->
				<div class="space-y-6 border-l border-outline-variant/20 pl-8">
					<div class="space-y-8">
						<?php if (! empty($economypost_economy_column_two)) : ?>
							<?php foreach ($economypost_economy_column_two as $economypost_post) : ?>
								<?php
								$economypost_economy_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0);
								$economypost_economy_term_link = $economypost_economy_term instanceof WP_Term ? get_term_link($economypost_economy_term) : '';
								?>
								<article class="group flex items-start gap-4">
									<div class="flex-1">
										<span class="text-[10px] text-primary font-bold label-mono">
											<?php if ($economypost_economy_term instanceof WP_Term && ! is_wp_error($economypost_economy_term_link)) : ?>
												<a href="<?php echo esc_url($economypost_economy_term_link); ?>"><?php echo esc_html($economypost_economy_term->name); ?></a>
											<?php else : ?>
												<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0)); ?>
											<?php endif; ?>
										</span>
										<h4 class="mt-2 text-xl font-bold leading-tight transition-colors group-hover:text-primary">
											<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a>
										</h4>
									</div>
									<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
										<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
									</a>
								</article>
							<?php endforeach; ?>
						<?php else : ?>
							<article class="group flex items-start gap-4">
								<div class="flex-1">
									<span class="text-[10px] text-primary font-bold label-mono">Economy</span>
									<h4 class="mt-2 text-xl font-bold leading-tight transition-colors group-hover:text-primary">More economy stories will appear here as soon as posts are published.</h4>
								</div>
								<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Economy', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</article>
						<?php endif; ?>
					</div>
				</div>
				<!-- Group: Featured Economy -->
				<div class="space-y-6 border-l border-outline-variant/20 pl-8">
					<?php if ($economypost_economy_featured_post instanceof WP_Post) : ?>
						<?php
						$economypost_economy_featured_term      = economypost_get_post_category_term_for_parent($economypost_economy_featured_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0);
						$economypost_economy_featured_term_link = $economypost_economy_featured_term instanceof WP_Term ? get_term_link($economypost_economy_featured_term) : '';
						?>
						<div class="bg-surface-container-low space-y-4">
							<a href="<?php echo esc_url(get_permalink($economypost_economy_featured_post)); ?>">
								<img class="aspect-[16/9] w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_economy_featured_post->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_economy_featured_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
							<div class="space-y-3">
								<p class="text-[10px] font-label font-bold uppercase tracking-widest text-primary">
									<?php if ($economypost_economy_featured_term instanceof WP_Term && ! is_wp_error($economypost_economy_featured_term_link)) : ?>
										<a href="<?php echo esc_url($economypost_economy_featured_term_link); ?>"><?php echo esc_html($economypost_economy_featured_term->name); ?></a>
									<?php else : ?>
										<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_economy_featured_post->ID, $economypost_economy_parent_term instanceof WP_Term ? (int) $economypost_economy_parent_term->term_id : 0)); ?>
									<?php endif; ?>
								</p>
								<h4 class="text-2xl font-bold leading-tight text-on-surface">
									<a href="<?php echo esc_url(get_permalink($economypost_economy_featured_post)); ?>"><?php echo esc_html(get_the_title($economypost_economy_featured_post)); ?></a>
								</h4>
								<p class="text-sm leading-relaxed text-stone-600"><?php echo esc_html(economypost_get_post_summary($economypost_economy_featured_post->ID, 20)); ?></p>
							</div>
						</div>
					<?php else : ?>
						<div class="bg-surface-container-low space-y-4">
							<img class="aspect-[16/9] w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Economy', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<div class="space-y-3">
								<p class="text-[10px] font-label font-bold uppercase tracking-widest text-primary">Economy Watch</p>
								<h4 class="text-2xl font-bold leading-tight text-on-surface">Economy feature stories will appear here as soon as posts are published.</h4>
								<p class="text-sm leading-relaxed text-stone-600">Publish more Economy posts and this feature card will populate automatically.</p>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Section: Oil and Gas -->
	<section id="<?php echo esc_attr($economypost_sections_by_key['oil-and-gas']['anchor']); ?>" class="mb-24 px-4 md:px-8">
		<?php $economypost_focus_lead = $economypost_oilgas_query->posts[0] ?? null; ?>
		<?php
		$economypost_oilgas_term      = $economypost_sections_by_key['oil-and-gas']['term'] ?? null;
		$economypost_oilgas_term_id   = $economypost_oilgas_term instanceof WP_Term ? (int) $economypost_oilgas_term->term_id : 0;
		$economypost_oilgas_term_link = $economypost_oilgas_term instanceof WP_Term ? get_term_link($economypost_oilgas_term) : '';
		$economypost_oilgas_url       = ! is_wp_error($economypost_oilgas_term_link) && is_string($economypost_oilgas_term_link) ? $economypost_oilgas_term_link : '#';
		$economypost_focus_lead_term      = $economypost_focus_lead instanceof WP_Post ? economypost_get_post_category_term_for_parent($economypost_focus_lead->ID, $economypost_oilgas_term_id) : null;
		$economypost_focus_lead_term_link = $economypost_focus_lead_term instanceof WP_Term ? get_term_link($economypost_focus_lead_term) : '';
		?>
		<div class="mx-auto w-full max-w-7xl">
			<div class="flex justify-between items-end border-b border-on-surface/10 pb-4">
				<h2 class="text-4xl font-extrabold tracking-tight"><a href="<?php echo esc_url($economypost_oilgas_url); ?>">Oil and Gas</a></h2>
				<a class="label-mono text-[10px] font-bold text-stone-400 hover:text-primary" href="<?php echo esc_url($economypost_oilgas_url); ?>">View All</a>
			</div>
			<div class="flex flex-col gap-12 border-on-surface p-12 lg:flex-row">
				<div class="lg:w-1/3">
					<div class="mb-4 aspect-video overflow-hidden bg-neutral-100">
						<?php if ($economypost_focus_lead instanceof WP_Post) : ?>
							<a href="<?php echo esc_url(get_permalink($economypost_focus_lead)); ?>">
								<img class="h-full w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_focus_lead->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_focus_lead)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
						<?php else : ?>
							<img class="h-full w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Oil and Gas', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<?php endif; ?>
					</div>
					<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary">
						<?php if ($economypost_focus_lead_term instanceof WP_Term && ! is_wp_error($economypost_focus_lead_term_link)) : ?>
							<a href="<?php echo esc_url($economypost_focus_lead_term_link); ?>"><?php echo esc_html($economypost_focus_lead_term->name); ?></a>
						<?php else : ?>
							<?php echo esc_html($economypost_focus_lead instanceof WP_Post ? economypost_get_post_category_label_for_parent($economypost_focus_lead->ID, $economypost_oilgas_term_id) : __('Oil and Gas', 'economypost')); ?>
						<?php endif; ?>
					</p>
					<h3 class="font-headline text-xl font-bold group-hover:underline">
						<?php if ($economypost_focus_lead instanceof WP_Post) : ?>
							<a href="<?php echo esc_url(get_permalink($economypost_focus_lead)); ?>"><?php echo esc_html(get_the_title($economypost_focus_lead)); ?></a>
						<?php else : ?>
							<?php esc_html_e('Oil and Gas lead story will appear here.', 'economypost'); ?>
						<?php endif; ?>
					</h3>
					<p class="mt-3 text-sm leading-relaxed text-secondary">
						<?php echo $economypost_focus_lead instanceof WP_Post ? esc_html(economypost_get_post_summary($economypost_focus_lead->ID, 18)) : esc_html__('A lead sector story summary will appear here once content is published.', 'economypost'); ?>
					</p>
				</div>
				<div class="grid grid-cols-1 gap-8 lg:w-2/3 md:grid-cols-2">
					<!-- Feature: spotlight lead story -->
					<div class="group">
						<div class="mb-4 aspect-video overflow-hidden bg-neutral-100">
							<?php if ($economypost_focus_lead instanceof WP_Post) : ?>
								<a href="<?php echo esc_url(get_permalink($economypost_focus_lead)); ?>">
									<img class="h-full w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_focus_lead->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_focus_lead)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
								</a>
							<?php else : ?>
								<img class="h-full w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Oil and Gas', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<?php endif; ?>
						</div>
						<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary">
							<?php if ($economypost_focus_lead_term instanceof WP_Term && ! is_wp_error($economypost_focus_lead_term_link)) : ?>
								<a href="<?php echo esc_url($economypost_focus_lead_term_link); ?>"><?php echo esc_html($economypost_focus_lead_term->name); ?></a>
							<?php else : ?>
								<?php echo esc_html($economypost_focus_lead instanceof WP_Post ? economypost_get_post_category_label_for_parent($economypost_focus_lead->ID, $economypost_oilgas_term_id) : __('Oil and Gas', 'economypost')); ?>
							<?php endif; ?>
						</p>
						<h3 class="font-headline text-xl font-bold group-hover:underline">
							<?php if ($economypost_focus_lead instanceof WP_Post) : ?>
								<a href="<?php echo esc_url(get_permalink($economypost_focus_lead)); ?>"><?php echo esc_html(get_the_title($economypost_focus_lead)); ?></a>
							<?php else : ?>
								<?php esc_html_e('Oil and Gas lead story will appear here.', 'economypost'); ?>
							<?php endif; ?>
						</h3>
						<p class="mt-3 text-sm leading-relaxed text-secondary">
							<?php echo $economypost_focus_lead instanceof WP_Post ? esc_html(economypost_get_post_summary($economypost_focus_lead->ID, 22)) : esc_html__('Use this larger feature card for the week’s defining sector story and a slightly longer standfirst.', 'economypost'); ?>
						</p>
					</div>
					<!-- Feature: supporting spotlight headlines -->
					<div class="flex flex-col gap-6">
						<?php foreach (array_slice($economypost_oilgas_query->posts, 1, 3) as $economypost_post) : ?>
							<?php
							$economypost_oilgas_card_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_oilgas_term_id);
							$economypost_oilgas_card_term_link = $economypost_oilgas_card_term instanceof WP_Term ? get_term_link($economypost_oilgas_card_term) : '';
							?>
							<div class="flex items-start gap-4 border-b border-outline-variant pb-4">
								<div class="flex-1">
									<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary">
										<?php if ($economypost_oilgas_card_term instanceof WP_Term && ! is_wp_error($economypost_oilgas_card_term_link)) : ?>
											<a href="<?php echo esc_url($economypost_oilgas_card_term_link); ?>"><?php echo esc_html($economypost_oilgas_card_term->name); ?></a>
										<?php else : ?>
											<?php echo esc_html(economypost_get_post_category_label_for_parent($economypost_post->ID, $economypost_oilgas_term_id)); ?>
										<?php endif; ?>
									</p>
									<h4 class="font-headline font-bold"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h4>
								</div>
								<a class="block shrink-0" href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
									<img class="h-20 w-20 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'thumbnail')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
								</a>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Business and Capital Market -->
	<section class="mx-auto grid max-w-7xl grid-cols-12 gap-16">
		<?php
		$economypost_business_posts      = $economypost_business_parent_query->posts;
		$economypost_capital_market_posts = $economypost_capital_market_parent_query->posts;
		?>

		<!-- Business -->
		<div class="col-span-12 lg:col-span-7 space-y-12">
			<div class="flex justify-between items-end border-b border-on-surface/10 pb-4">
				<h2 class="text-4xl font-extrabold tracking-tight">Business</h2>
				<a class="label-mono text-[10px] font-bold text-stone-400 hover:text-primary" href="<?php echo esc_url($economypost_business_parent_url); ?>">View All</a>
			</div>
			<div class="space-y-12">
				<div class="grid grid-cols-2 gap-8">
					<?php foreach (array_slice($economypost_business_posts, 0, 2) as $economypost_post) : ?>
						<?php
						$economypost_business_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_business_parent_term instanceof WP_Term ? (int) $economypost_business_parent_term->term_id : 0);
						$economypost_business_term_link = $economypost_business_term instanceof WP_Term ? get_term_link($economypost_business_term) : '';
						?>
						<article class="space-y-4">
							<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
								<img alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" class="w-full aspect-video object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'large')); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
							<?php if ($economypost_business_term instanceof WP_Term && ! is_wp_error($economypost_business_term_link)) : ?>
								<p class="label-mono text-[10px] font-bold tracking-[0.2em] text-primary"><a href="<?php echo esc_url($economypost_business_term_link); ?>"><?php echo esc_html($economypost_business_term->name); ?></a></p>
							<?php endif; ?>
							<h4 class="text-2xl font-bold leading-tight"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h4>
							<p class="text-sm text-stone-600 line-clamp-3"><?php echo esc_html(economypost_get_post_summary($economypost_post->ID, 18)); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<ul class="grid grid-cols-1 gap-6 md:grid-cols-2">
					<?php foreach (array_slice($economypost_business_posts, 2, 2) as $economypost_post) : ?>
						<li class="group flex items-center gap-4 border border-outline-variant/10 p-4">
							<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
								<img class="h-20 w-20 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
							<div class="flex-1">
								<h3 class="font-bold text-lg leading-tight transition-colors hover:text-primary"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h3>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<!-- Capital Market -->
		<div class="col-span-12 lg:col-span-5 bg-outline-variant/20 text-on-primary-fixed p-6 space-y-8 relative overflow-hidden">
			<div class="absolute top-0 right-0 p-4 opacity-10">
				<span class="material-symbols-outlined text-[12rem]" data-weight="fill">policy</span>
			</div>
			<div class="space-y-2 relative z-10">
				<h2 class="text-4xl font-extrabold tracking-tight"><a href="<?php echo esc_url($economypost_capital_market_url); ?>">Capital Market</a></h2>
				<p class="label-mono text-[10px] font-bold tracking-[0.2em]"><?php echo esc_html($economypost_capital_market_term instanceof WP_Term ? $economypost_capital_market_term->name . ' desk' : 'Latest capital market coverage'); ?></p>
			</div>
			<div class="space-y-8 relative z-10">
				<?php if (! empty($economypost_capital_market_posts)) : ?>
					<?php foreach ($economypost_capital_market_posts as $economypost_post) : ?>
						<?php
						$economypost_capital_market_card_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_capital_market_term instanceof WP_Term ? (int) $economypost_capital_market_term->term_id : 0);
						$economypost_capital_market_card_term_link = $economypost_capital_market_card_term instanceof WP_Term ? get_term_link($economypost_capital_market_card_term) : '';
						?>
						<article class="flex items-start gap-4 border-b border-white/20 pb-8">
							
								<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<div>
								<?php if ($economypost_capital_market_card_term instanceof WP_Term && ! is_wp_error($economypost_capital_market_card_term_link)) : ?>
									<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em]"><a href="<?php echo esc_url($economypost_capital_market_card_term_link); ?>"><?php echo esc_html($economypost_capital_market_card_term->name); ?></a></p>
								<?php endif; ?>
								<h4 class="text-xl font-bold leading-tight"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h4>
							</div>
						</article>
					<?php endforeach; ?>
				<?php else : ?>
					<article class="flex items-start gap-4 border-b border-white/20 pb-8">
						<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Capital Market', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<div>
							<h4 class="text-xl font-bold leading-tight">Capital Market stories will appear here as soon as posts are published.</h4>
						</div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>



	<!-- Section: Replace this section with Real Sector and Manufacturing, Environment, Education respectively-->
	<section class="my-24 mx-auto w-full max-w-7xl">
		<?php
		$economypost_real_sector_posts = $economypost_real_sector_query->posts;
		$economypost_environment_posts = $economypost_environment_query->posts;
		$economypost_education_posts   = $economypost_education_parent_query->posts;
		?>
		<div class="flex items-center gap-4 mb-12">
			<h2 class="font-headline text-3xl font-black tracking-tighter whitespace-nowrap"><?php esc_html_e('Sector Watch', 'economypost'); ?></h2>
			<div class="h-[2px] w-full bg-on-surface"></div>
		</div>
		<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-16 gap-x-12">
			<div class="flex flex-col gap-5">
				<div class="flex items-center gap-2 border-b border-outline-variant/30 pb-2">
					<span class="material-symbols-outlined text-primary text-sm">payments</span>
					<h3 class="font-label text-xs font-black uppercase tracking-widest"><a href="<?php echo esc_url($economypost_real_sector_url); ?>">Real Sector &amp; Manufacturing</a></h3>
				</div>
				<?php $economypost_real_sector_lead = $economypost_real_sector_posts[0] ?? null; ?>
				<div class="group cursor-pointer">
					<?php if ($economypost_real_sector_lead instanceof WP_Post) : ?>
						<?php
						$economypost_real_sector_lead_term      = economypost_get_post_category_term_for_parent($economypost_real_sector_lead->ID, $economypost_real_sector_term instanceof WP_Term ? (int) $economypost_real_sector_term->term_id : 0);
						$economypost_real_sector_lead_term_link = $economypost_real_sector_lead_term instanceof WP_Term ? get_term_link($economypost_real_sector_lead_term) : '';
						?>
						<a href="<?php echo esc_url(get_permalink($economypost_real_sector_lead)); ?>">
							<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_real_sector_lead->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_real_sector_lead)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						</a>
						<?php if ($economypost_real_sector_lead_term instanceof WP_Term && ! is_wp_error($economypost_real_sector_lead_term_link)) : ?>
							<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary"><a href="<?php echo esc_url($economypost_real_sector_lead_term_link); ?>"><?php echo esc_html($economypost_real_sector_lead_term->name); ?></a></p>
						<?php endif; ?>
						<h3 class="font-headline text-xl font-bold group-hover:text-primary transition-colors"><a href="<?php echo esc_url(get_permalink($economypost_real_sector_lead)); ?>"><?php echo esc_html(get_the_title($economypost_real_sector_lead)); ?></a></h3>
						<p class="text-sm text-secondary mt-2"><?php echo esc_html(economypost_get_post_summary($economypost_real_sector_lead->ID, 18)); ?></p>
					<?php else : ?>
						<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Real Sector and Manufacturing', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<h3 class="font-headline text-xl font-bold group-hover:text-primary transition-colors">Real Sector and Manufacturing stories will appear here.</h3>
						<p class="text-sm text-secondary mt-2"><?php esc_html_e('Publish posts in this category to populate the sector watch column.', 'economypost'); ?></p>
					<?php endif; ?>
				</div>
				<div class="flex flex-col gap-3">
					<?php foreach (array_slice($economypost_real_sector_posts, 1, 2) as $economypost_post) : ?>
						<h3 class="text-lg font-bold border-l-2 border-outline-variant pl-4 hover:border-primary transition-colors cursor-pointer<?php echo $economypost_post === ($economypost_real_sector_posts[1] ?? null) ? ' mb-4' : ''; ?>"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h3>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="flex flex-col gap-5">
				<div class="flex items-center gap-2 border-b border-outline-variant/30 pb-2">
					<span class="material-symbols-outlined text-primary text-sm">bolt</span>
					<h3 class="font-label text-xs font-black uppercase tracking-widest"><a href="<?php echo esc_url($economypost_environment_url); ?>">Environment</a></h3>
				</div>
				<?php $economypost_environment_lead = $economypost_environment_posts[0] ?? null; ?>
				<div class="group cursor-pointer">
					<?php if ($economypost_environment_lead instanceof WP_Post) : ?>
						<?php
						$economypost_environment_lead_term      = economypost_get_post_category_term_for_parent($economypost_environment_lead->ID, $economypost_environment_term instanceof WP_Term ? (int) $economypost_environment_term->term_id : 0);
						$economypost_environment_lead_term_link = $economypost_environment_lead_term instanceof WP_Term ? get_term_link($economypost_environment_lead_term) : '';
						?>
						<a href="<?php echo esc_url(get_permalink($economypost_environment_lead)); ?>">
							<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_environment_lead->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_environment_lead)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						</a>
						<?php if ($economypost_environment_lead_term instanceof WP_Term && ! is_wp_error($economypost_environment_lead_term_link)) : ?>
							<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary"><a href="<?php echo esc_url($economypost_environment_lead_term_link); ?>"><?php echo esc_html($economypost_environment_lead_term->name); ?></a></p>
						<?php endif; ?>
						<h4 class="font-headline text-xl font-bold group-hover:text-primary transition-colors"><a href="<?php echo esc_url(get_permalink($economypost_environment_lead)); ?>"><?php echo esc_html(get_the_title($economypost_environment_lead)); ?></a></h4>
						<p class="text-sm text-secondary mt-2"><?php echo esc_html(economypost_get_post_summary($economypost_environment_lead->ID, 18)); ?></p>
					<?php else : ?>
						<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Environment', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<h4 class="font-headline text-xl font-bold group-hover:text-primary transition-colors">Environment stories will appear here.</h4>
						<p class="text-sm text-secondary mt-2"><?php esc_html_e('Publish posts in this category to populate the environment column.', 'economypost'); ?></p>
					<?php endif; ?>
				</div>
				<div class="flex flex-col gap-3">
					<?php foreach (array_slice($economypost_environment_posts, 1, 2) as $economypost_post) : ?>
						<h3 class="text-lg font-bold border-l-2 border-outline-variant pl-4 hover:border-primary transition-colors cursor-pointer<?php echo $economypost_post === ($economypost_environment_posts[1] ?? null) ? ' mb-4' : ''; ?>"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h3>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="flex flex-col gap-5">
				<div class="flex items-center gap-2 border-b border-outline-variant/30 pb-2">
					<span class="material-symbols-outlined text-primary text-sm">sensors</span>
					<h3 class="font-label text-xs font-black uppercase tracking-widest"><a href="<?php echo esc_url($economypost_education_parent_url); ?>">Education</a></h3>
				</div>
				<?php $economypost_education_lead = $economypost_education_posts[0] ?? null; ?>
				<div class="group cursor-pointer">
					<?php if ($economypost_education_lead instanceof WP_Post) : ?>
						<?php
						$economypost_education_lead_term      = economypost_get_post_category_term_for_parent($economypost_education_lead->ID, $economypost_education_parent_term instanceof WP_Term ? (int) $economypost_education_parent_term->term_id : 0);
						$economypost_education_lead_term_link = $economypost_education_lead_term instanceof WP_Term ? get_term_link($economypost_education_lead_term) : '';
						?>
						<a href="<?php echo esc_url(get_permalink($economypost_education_lead)); ?>">
							<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_education_lead->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_education_lead)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						</a>
						<?php if ($economypost_education_lead_term instanceof WP_Term && ! is_wp_error($economypost_education_lead_term_link)) : ?>
							<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em] text-primary"><a href="<?php echo esc_url($economypost_education_lead_term_link); ?>"><?php echo esc_html($economypost_education_lead_term->name); ?></a></p>
						<?php endif; ?>
						<h4 class="font-headline text-xl font-bold group-hover:text-primary transition-colors"><a href="<?php echo esc_url(get_permalink($economypost_education_lead)); ?>"><?php echo esc_html(get_the_title($economypost_education_lead)); ?></a></h4>
						<p class="text-sm text-secondary mt-2"><?php echo esc_html(economypost_get_post_summary($economypost_education_lead->ID, 18)); ?></p>
					<?php else : ?>
						<img class="mb-4 aspect-video w-full object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Education', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<h4 class="font-headline text-xl font-bold group-hover:text-primary transition-colors">Education stories will appear here.</h4>
						<p class="text-sm text-secondary mt-2"><?php esc_html_e('Publish posts in this category to populate the education column.', 'economypost'); ?></p>
					<?php endif; ?>
				</div>
				<div class="flex flex-col gap-3">
					<?php foreach (array_slice($economypost_education_posts, 1, 2) as $economypost_post) : ?>
						<h3 class="text-lg font-bold border-l-2 border-outline-variant pl-4 hover:border-primary transition-colors cursor-pointer<?php echo $economypost_post === ($economypost_education_posts[1] ?? null) ? ' mb-4' : ''; ?>"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h3>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- Section  -->
	<section class="mx-auto grid max-w-7xl grid-cols-12 gap-16">
		<?php
		$economypost_investigations_posts = $economypost_investigations_parent_query->posts;
		$economypost_factchecks_posts     = $economypost_factchecks_query->posts;
		?>

		<!-- Investigations -->
		<div class="col-span-12 lg:col-span-7 space-y-12">
			<div class="flex justify-between items-end border-b border-on-surface/10 pb-4">
				<h2 class="text-4xl font-extrabold tracking-tight"><a href="<?php echo esc_url($economypost_investigations_parent_url); ?>">Investigations</a></h2>
				<a class="label-mono text-[10px] font-bold text-stone-400 hover:text-primary" href="<?php echo esc_url($economypost_investigations_parent_url); ?>">View All</a>
			</div>
			<div class="space-y-12">
				<div class="grid grid-cols-2 gap-8">
					<?php if (! empty($economypost_investigations_posts)) : ?>
						<?php foreach ($economypost_investigations_posts as $economypost_post) : ?>
							<?php
							$economypost_investigation_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_investigations_parent_term instanceof WP_Term ? (int) $economypost_investigations_parent_term->term_id : 0);
							$economypost_investigation_term_link = $economypost_investigation_term instanceof WP_Term ? get_term_link($economypost_investigation_term) : '';
							?>
							<article class="space-y-4">
								<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
									<img alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" class="w-full aspect-video object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'large')); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
								</a>
								<?php if ($economypost_investigation_term instanceof WP_Term && ! is_wp_error($economypost_investigation_term_link)) : ?>
									<p class="label-mono text-[10px] font-bold tracking-[0.2em] text-primary"><a href="<?php echo esc_url($economypost_investigation_term_link); ?>"><?php echo esc_html($economypost_investigation_term->name); ?></a></p>
								<?php endif; ?>
								<h4 class="text-2xl font-bold leading-tight"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h4>
								<p class="text-sm text-stone-600 line-clamp-3"><?php echo esc_html(economypost_get_post_summary($economypost_post->ID, 18)); ?></p>
							</article>
						<?php endforeach; ?>
					<?php else : ?>
						<article class="space-y-4">
							<img alt="<?php esc_attr_e('Investigations', 'economypost'); ?>" class="w-full aspect-video object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<h4 class="text-2xl font-bold leading-tight">Investigation stories will appear here as soon as posts are published.</h4>
							<p class="text-sm text-stone-600 line-clamp-3"><?php esc_html_e('Publish posts in the investigations category to populate this section.', 'economypost'); ?></p>
						</article>
					<?php endif; ?>
				</div>
				
			</div>
		</div>
		<!-- Factchecks -->
		<div class="col-span-12 lg:col-span-5 bg-on-tertiary-fixed-variant/20 text-on-primary-fixed p-6 space-y-8 relative overflow-hidden">
			<div class="absolute top-0 right-0 p-4 opacity-10">
				<span class="material-symbols-outlined text-[12rem]" data-weight="fill">policy</span>
			</div>
			<div class="space-y-2 relative z-10">
				<h2 class="text-4xl font-extrabold tracking-tight"><a href="<?php echo esc_url($economypost_factchecks_url); ?>">Factchecks</a></h2>
				<p class="label-mono text-[10px] font-bold tracking-[0.2em]"><?php echo esc_html($economypost_factchecks_term instanceof WP_Term ? $economypost_factchecks_term->name . ' desk' : 'Latest factchecks'); ?></p>
			</div>
			<div class="space-y-8 relative z-10">
				<?php if (! empty($economypost_factchecks_posts)) : ?>
					<?php foreach ($economypost_factchecks_posts as $economypost_post) : ?>
						<?php
						$economypost_factcheck_term      = economypost_get_post_category_term_for_parent($economypost_post->ID, $economypost_factchecks_term instanceof WP_Term ? (int) $economypost_factchecks_term->term_id : 0);
						$economypost_factcheck_term_link = $economypost_factcheck_term instanceof WP_Term ? get_term_link($economypost_factcheck_term) : '';
						?>
						<article class="flex items-start gap-4 border-b border-white/20 pb-8">
								<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'medium')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							<div>
								<?php if ($economypost_factcheck_term instanceof WP_Term && ! is_wp_error($economypost_factcheck_term_link)) : ?>
									<p class="label-mono mb-2 text-[10px] font-bold tracking-[0.2em]"><a href="<?php echo esc_url($economypost_factcheck_term_link); ?>"><?php echo esc_html($economypost_factcheck_term->name); ?></a></p>
								<?php endif; ?>
								<h4 class="text-xl font-bold leading-tight"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h4>
							</div>
						</article>
					<?php endforeach; ?>
				<?php else : ?>
					<article class="flex items-start gap-4 border-b border-white/20 pb-8">
						<img class="h-24 w-24 shrink-0 object-cover" src="<?php echo esc_url(economypost_get_default_featured_image_url()); ?>" alt="<?php esc_attr_e('Factchecks', 'economypost'); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
						<div>
							<h4 class="text-xl font-bold leading-tight">Factcheck stories will appear here as soon as posts are published.</h4>
						</div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Section: interviews -->
	<section id="<?php echo esc_attr($economypost_sections_by_key['interviews']['anchor']); ?>" class="mb-24 bg-surface-container-low px-16 py-12 md:px-18">
		<div class="mx-auto w-full max-w-6xl">
			<div class="mb-12 flex items-center gap-4">
				<h2 class="whitespace-nowrap font-headline text-3xl font-black tracking-tighter"><?php esc_html_e('Interviews', 'economypost'); ?></h2>
				<div class="h-px flex-grow bg-outline-variant/30"></div>
			</div>
			<div class="grid grid-cols-1 gap-10 md:grid-cols-3">
				<?php foreach ($economypost_interviews_query->posts as $economypost_post) : ?>
					<!-- Feature: interview card -->
					<article class="group flex cursor-pointer flex-col gap-6">
						<div class="aspect-[16/9] overflow-hidden bg-neutral-200">
							<a href="<?php echo esc_url(get_permalink($economypost_post)); ?>">
								<img class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105" src="<?php echo esc_url(economypost_get_post_image_url($economypost_post->ID, 'large')); ?>" alt="<?php echo esc_attr(get_the_title($economypost_post)); ?>" onerror="<?php echo esc_attr(economypost_get_image_fallback_onerror()); ?>" />
							</a>
						</div>
						<div class="flex flex-col gap-3">
							<span class="font-label text-[10px] font-bold uppercase tracking-[0.2em] text-primary">[<?php esc_html_e('Interview', 'economypost'); ?>]</span>
							<h3 class="font-headline text-2xl font-bold leading-tight italic transition-colors group-hover:text-primary"><a href="<?php echo esc_url(get_permalink($economypost_post)); ?>"><?php echo esc_html(get_the_title($economypost_post)); ?></a></h3>
							<p class="font-body text-sm leading-relaxed text-secondary"><?php echo esc_html(economypost_get_post_summary($economypost_post->ID, 18)); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>


<!-- Section: desk directory so users can immediately see and navigate all homepage categories -->
	<section class="mt-8 mb-14 px-4 md:px-8" aria-labelledby="homepage-desks">
		<div class="mx-auto w-full max-w-7xl">
			<div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
				<div>
					<p class="font-label text-[10px] font-bold uppercase tracking-[0.28em] text-primary"><?php esc_html_e('Coverage Map', 'economypost'); ?></p>
					<h2 id="homepage-desks" class="mt-2 font-headline text-3xl font-black tracking-tighter"><?php esc_html_e('Explore Every Editorial Desk', 'economypost'); ?></h2>
				</div>
				<p class="w-full max-w-xl font-body text-sm leading-relaxed text-secondary">
					<?php esc_html_e('Each desk below links directly to its coverage stream and is represented in the homepage layout.', 'economypost'); ?>
				</p>
			</div>

			<div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
				<?php foreach ($economypost_sections as $economypost_section) : ?>
					<?php
					$economypost_section_url = economypost_get_homepage_section_url($economypost_section);
					$economypost_term        = $economypost_section['term'];
					$economypost_count_label = $economypost_term instanceof WP_Term
						? sprintf(
							_n('%d post', '%d posts', (int) $economypost_term->count, 'economypost'),
							(int) $economypost_term->count
						)
						: __('Section preview', 'economypost');
					?>
					<a class="group flex min-h-[110px] flex-col justify-between border border-outline-variant/20 bg-surface-container-lowest p-5 transition-colors hover:border-primary" href="<?php echo esc_url($economypost_section_url); ?>">
						<div class="flex items-start justify-between gap-4">
							<div>
								<p class="font-label text-[10px] font-bold uppercase tracking-[0.22em] text-primary"><?php esc_html_e('Desk', 'economypost'); ?></p>
								<h3 class="mt-3 font-headline text-2xl font-black leading-tight tracking-tight transition-colors group-hover:text-primary"><?php echo esc_html($economypost_section['label']); ?></h3>
							</div>
							<span class="material-symbols-outlined text-primary"><?php echo esc_html($economypost_section['icon']); ?></span>
						</div>
						<div class="mt-4 flex items-center justify-between gap-4">
							<span class="font-label text-[10px] uppercase tracking-[0.2em] text-secondary"><?php echo esc_html($economypost_count_label); ?></span>
							<span class="inline-flex items-center gap-1 font-label text-[10px] font-bold uppercase tracking-[0.22em] text-primary"><?php esc_html_e('Open', 'economypost'); ?><span class="material-symbols-outlined text-sm">arrow_forward</span></span>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>


	<!-- Section: newsletter signup call-to-action -->
	<section class="bg-primary px-4 py-20 text-on-primary md:px-8">
		<div class="mx-auto flex w-full max-w-7xl flex-col items-center px-4 text-center md:px-8">
			<h2 class="mb-4 font-headline text-5xl font-black tracking-tighter"><?php esc_html_e('Get weekly insights on Nigeria’s business and economic landscape', 'economypost'); ?></h2>
			<p class="mb-10 max-w-2xl font-body text-lg opacity-90"><?php esc_html_e('Join 50,000+ decision-makers who rely on Economy Post for actionable intelligence. No noise, just the data that matters.', 'economypost'); ?></p>
			<form class="flex w-full max-w-md flex-col gap-0 md:flex-row">
				<input class="flex-grow border-none bg-on-primary px-6 py-4 text-neutral-900 placeholder:text-neutral-400 focus:ring-0" placeholder="<?php esc_attr_e('Email Address', 'economypost'); ?>" type="email" />
				<button class="bg-neutral-900 px-8 py-4 font-label font-bold uppercase tracking-widest text-on-primary transition-colors hover:bg-neutral-800" type="submit"><?php esc_html_e('Subscribe', 'economypost'); ?></button>
			</form>
			<p class="mt-6 font-label text-[10px] uppercase tracking-widest opacity-60"><?php esc_html_e('Sent every Monday morning. Unsubscribe anytime.', 'economypost'); ?></p>
		</div>
	</section>
</main>

<?php
get_footer();

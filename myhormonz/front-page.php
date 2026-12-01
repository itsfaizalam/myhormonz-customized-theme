<?php
/**
 * Front Page Template (Home Page)
 *
 * 1:1 WordPress conversion of https://mh-website-black.vercel.app/
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hero_badge    = get_theme_mod( 'myhormonz_hero_badge', 'Launching Late 2026' );
$hero_subtitle = get_theme_mod(
	'myhormonz_hero_subtitle',
	'Track and monitor individual hormones, and receive educational insights based on your inputs — guided by research, science, and functionally trained AI.'
);
$youtube_id    = myhormonz_extract_youtube_id(
	get_theme_mod( 'myhormonz_youtube_embed', 'https://www.youtube.com/embed/ag4fqJR9Xrc' )
);

$features = array(
	array(
		'icon'        => 'icon-hormone-purple.svg',
		'title'       => 'Hormone Lab Insights',
		'description' => 'Upload your hormone labs and get each value explained in plain language.',
	),
	array(
		'icon'        => 'icon-track-purple.svg',
		'title'       => 'Track On The Go',
		'description' => 'Log how you feel and mood changes anywhere. Visualize trends.',
	),
	array(
		'icon'        => 'icon-ai-purple.svg',
		'title'       => "Nisha's AI Wellness Coach",
		'description' => 'Your AI assistant identifies patterns to support learning and maintaining levels.',
	),
	array(
		'icon'        => 'icon-longevity-purple.svg',
		'title'       => 'Longevity Guidance',
		'description' => 'Daily tips on Weight, Mood, Sleep, Diet, Stress, and Wellness.',
	),
);

$phones = array(
	array(
		'src'   => 'phone-sleep-article.png',
		'alt'   => 'Health Blogs screen',
		'label' => 'Health Blogs',
	),
	array(
		'src'   => 'phone-wellbeing-checkin.png',
		'alt'   => 'Wellbeing Checkin screen',
		'label' => 'Wellbeing Checkin',
	),
	array(
		'src'   => 'phone-get-insights.png',
		'alt'   => 'Get Insights screen',
		'label' => 'Get Insights',
	),
	array(
		'src'   => 'phone-upload-lab.png',
		'alt'   => 'Upload Lab Reports screen',
		'label' => 'Upload Lab Reports',
	),
	array(
		'src'   => 'phone-track-mood.png',
		'alt'   => 'Track Mood screen',
		'label' => 'Track Mood',
	),
	array(
		'src'   => 'phone-hormone-details.png',
		'alt'   => 'Hormone Details screen',
		'label' => 'Hormone Details',
	),
	array(
		'src'   => 'phone-ai-coach.png',
		'alt'   => 'Ask Nisha Chatbot screen',
		'label' => 'Ask Nisha Chatbot',
	),
	array(
		'src'   => 'phone-nutrition.png',
		'alt'   => 'Log Your Food screen',
		'label' => 'Log Your Food',
	),
);

$process_steps = array(
	array(
		'number'      => 1,
		'title'       => 'Notice',
		'description' => 'Track symptoms, lifestyle factors, and gather your lab data. Start seeing the patterns.',
	),
	array(
		'number'      => 2,
		'title'       => 'Learn',
		'description' => 'Understand how your hormones influence your energy, mood, weight, and sleep.',
	),
	array(
		'number'      => 3,
		'title'       => 'Adapt',
		'description' => 'Receive insights tailored to your unique hormonal profile to make informed changes.',
	),
	array(
		'number'      => 4,
		'title'       => 'Act',
		'description' => 'Take informed steps backed by science to work directly with your own health care provider.',
	),
	array(
		'number'      => 5,
		'title'       => 'Optimize',
		'description' => 'Sustain energy, clarity, and well-being over the long term.',
	),
);

$stats = array(
	array(
		'value' => get_theme_mod( 'myhormonz_stat_1_value', '2,000+' ),
		'label' => get_theme_mod( 'myhormonz_stat_1_label', 'Early Supporters' ),
	),
	array(
		'value' => get_theme_mod( 'myhormonz_stat_2_value', 'Late 2026' ),
		'label' => get_theme_mod( 'myhormonz_stat_2_label', 'Target Launch' ),
	),
	array(
		'value' => get_theme_mod( 'myhormonz_stat_3_value', '35+ Years' ),
		'label' => get_theme_mod( 'myhormonz_stat_3_label', 'of Clinical Experience' ),
	),
);
?>

<!-- ─── Section 1: Hero ──────────────────────────────────────────────────── -->
<section
	class="min-h-[60vh] md:min-h-[70vh] flex items-center px-4 md:px-8 lg:px-20 pt-28 md:pt-36 pb-16 md:pb-24 overflow-hidden"
	style="background: radial-gradient(ellipse 900px 800px at 70% 30%, rgba(233,30,99,0.06) 0%, rgba(233,30,99,0) 70%), linear-gradient(to bottom, #ffffff 0%, #fffdf9 100%);"
>
	<div class="max-w-[1280px] mx-auto w-full flex flex-col lg:flex-row items-center gap-12 lg:gap-16">
		<!-- Left content -->
		<div data-stagger data-immediate class="flex flex-col gap-6 flex-1">
			<!-- Badge -->
			<div data-reveal="fade-up">
				<span class="inline-flex items-center gap-2 bg-[rgba(233,30,99,0.05)] border border-[rgba(233,30,99,0.1)] rounded-full px-4 py-1.5">
					<span class="w-2 h-2 rounded-full bg-[#e91e63]"></span>
					<span class="font-figtree font-bold text-[12px] text-[#e91e63] tracking-[1.2px] uppercase">
						<?php echo esc_html( $hero_badge ); ?>
					</span>
				</span>
			</div>

			<!-- Heading -->
			<h1
				data-reveal="fade-up"
				class="font-junge font-semibold text-[32px] sm:text-[44px] md:text-[56px] lg:text-[64px] xl:text-[72px] text-[#1a1a2e] leading-[1.1] break-words"
			>
				<?php esc_html_e( 'Hormonal Intelligence', 'myhormonz' ); ?>
				<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'on your phone for everyone.', 'myhormonz' ); ?></em>
			</h1>

			<!-- Subtitle -->
			<p
				data-reveal="fade-up"
				class="font-figtree text-[18px] md:text-[20px] text-[#4b5563] leading-[1.5] tracking-[0.5px] max-w-[512px]"
			>
				<?php echo esc_html( $hero_subtitle ); ?>
			</p>

			<!-- Waitlist Card -->
			<div
				data-reveal="fade-up"
				class="bg-white border border-[#f3f4f6] rounded-3xl p-5 sm:p-6 md:p-8 w-full max-w-[575px] shadow-[0px_25px_50px_-12px_rgba(229,231,235,0.5)]"
			>
				<?php
				myhormonz_render_waitlist_form(
					array(
						'variant' => 'light',
						'source'  => 'homepage-hero',
					)
				);
				?>
			</div>
		</div>

		<!-- Right — Phone mockup -->
		<div
			data-reveal="fade-right"
			data-immediate
			data-delay="300"
			class="flex-1 flex justify-center lg:justify-end lg:-mt-12 xl:-mt-16"
		>
			<div class="relative w-[300px] sm:w-[360px] md:w-[400px] lg:w-[440px] xl:w-[480px] lg:mr-8 xl:mr-12">
				<div class="absolute -inset-16 bg-[rgba(233,30,99,0.06)] rounded-full blur-[50px]"></div>
				<img
					src="<?php echo myhormonz_asset( 'phone-hero.png' ); ?>"
					alt="<?php esc_attr_e( 'Hormones app screen', 'myhormonz' ); ?>"
					class="relative w-full h-auto object-contain"
				/>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 2: Features ──────────────────────────────────────────────── -->
<section class="bg-white py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col items-center gap-20">
			<!-- Heading -->
			<div class="flex flex-col items-center gap-6 text-center">
				<h2
					data-reveal="fade-up"
					class="font-junge font-semibold text-[36px] md:text-[48px] text-[#30083a] leading-[1.15] md:leading-[48px]"
				>
					<?php echo nl2br( esc_html( "Pocket-Sized Hormonal\nIntelligence" ) ); ?>
				</h2>
				<p
					data-reveal="fade-up"
					class="font-figtree text-[18px] md:text-[20px] text-[#4b5563] leading-[28px] tracking-[0.5px] max-w-[672px]"
				>
					<?php esc_html_e( 'A smarter, simpler way to understand your body — powered by research, science, and intelligent technology.', 'myhormonz' ); ?>
				</p>
			</div>

			<!-- Cards -->
			<div data-stagger class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 w-full">
				<?php foreach ( $features as $feature ) : ?>
					<div
						data-reveal="fade-up"
						class="mh-card-lift bg-[#f9fafb] rounded-[32px] p-8 flex flex-col gap-6 flex-1 min-w-[220px]"
					>
						<div class="bg-[#ece7ed] rounded-2xl w-14 h-14 flex items-center justify-center">
							<img src="<?php echo myhormonz_asset( $feature['icon'] ); ?>" alt="" class="w-[25px] h-[25px]" />
						</div>
						<div class="flex flex-col gap-2.5">
							<h3 class="font-junge font-semibold text-[20px] text-[#1a1a2e] leading-[28px]">
								<?php echo esc_html( $feature['title'] ); ?>
							</h3>
							<p class="font-figtree text-[14px] text-[#4b5563] leading-[1.5] tracking-[0.5px]">
								<?php echo esc_html( $feature['description'] ); ?>
							</p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 3: Sneak Peek (8-Screen Coverflow Carousel) ──────────────── -->
<section class="bg-[#fffdf9] py-16 md:py-24 overflow-hidden">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col items-center gap-12">
			<div class="flex flex-col items-center gap-4">
				<div data-reveal="fade-up">
					<?php myhormonz_section_label( 'Sneak Peek' ); ?>
				</div>
				<h2
					data-reveal="fade-up"
					class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] text-center leading-[1]"
				>
					<?php esc_html_e( 'Designed for Clarity', 'myhormonz' ); ?>
				</h2>
			</div>

			<!-- Interactive 8-screen Coverflow Carousel -->
			<div class="relative w-full" id="mh-carousel-wrapper">
				<!-- Desktop Left Arrow -->
				<div
					id="mh-carousel-prev-wrap"
					class="hidden md:flex absolute left-2 top-1/2 -translate-y-1/2 z-10 transition-opacity duration-200 opacity-0 pointer-events-none"
				>
					<button
						type="button"
						id="mh-carousel-prev"
						aria-label="<?php esc_attr_e( 'Scroll left', 'myhormonz' ); ?>"
						class="flex w-12 h-12 rounded-full bg-[#60346b] hover:bg-[#774184] hover:scale-110 active:scale-95 text-white border border-black/10 shadow-[0_8px_12px_rgba(0,0,0,0.25)] items-center justify-center transition-[transform,background-color] duration-200 ease-out cursor-pointer"
					>
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
							<path d="M8.75 10.5L5.25 7L8.75 3.5" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</button>
				</div>

				<!-- Desktop Right Arrow -->
				<div
					id="mh-carousel-next-wrap"
					class="hidden md:flex absolute right-2 top-1/2 -translate-y-1/2 z-10 transition-opacity duration-200 opacity-100"
				>
					<button
						type="button"
						id="mh-carousel-next"
						aria-label="<?php esc_attr_e( 'Scroll right', 'myhormonz' ); ?>"
						class="flex w-12 h-12 rounded-full bg-[#60346b] hover:bg-[#774184] hover:scale-110 active:scale-95 text-white border border-black/10 shadow-[0_8px_12px_rgba(0,0,0,0.25)] items-center justify-center transition-[transform,background-color] duration-200 ease-out cursor-pointer"
					>
						<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
							<path d="M5.25 10.5L8.75 7L5.25 3.5" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
						</svg>
					</button>
				</div>

				<!-- Horizontal scroll strip -->
				<div
					id="mh-phone-carousel"
					class="mh-carousel-strip flex items-end overflow-x-auto snap-x snap-mandatory no-scrollbar pt-16 pb-2 scroll-smooth"
					style="width: 100vw; margin-inline: calc(50% - 50vw); mask-image: linear-gradient(to right, transparent 0%, black 14%, black 86%, transparent 100%); -webkit-mask-image: linear-gradient(to right, transparent 0%, black 14%, black 86%, transparent 100%);"
				>
					<?php foreach ( $phones as $i => $phone ) : ?>
						<div
							class="mh-carousel-item shrink-0 snap-center flex flex-col items-center cursor-pointer"
							data-carousel-index="<?php echo esc_attr( $i ); ?>"
							style="transform: scale(1); transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1); transform-origin: bottom center;"
						>
							<img
								src="<?php echo myhormonz_asset( $phone['src'] ); ?>"
								alt="<?php echo esc_attr( $phone['alt'] ); ?>"
								class="w-full h-auto"
							/>
							<p class="mh-carousel-label font-junge italic mt-3 text-center transition-colors duration-300 text-[14px] md:text-[16px] <?php echo 4 === $i ? 'text-[#e91e63] font-semibold' : 'text-[#4b5563]'; ?>">
								<?php echo esc_html( $phone['label'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 4: Research Foundation ───────────────────────────────────── -->
<section class="bg-white py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
			<!-- Left — Images -->
			<div data-reveal="fade-left" class="flex-1 flex gap-4 relative w-full">
				<div class="flex-1 pt-20">
					<div class="aspect-square rounded-3xl shadow-book overflow-hidden">
						<img src="<?php echo myhormonz_asset( 'lab-equipment.png' ); ?>" alt="Lab equipment" class="w-full h-full object-cover" />
					</div>
				</div>
				<div class="flex-1">
					<div class="aspect-square rounded-3xl shadow-book overflow-hidden">
						<img src="<?php echo myhormonz_asset( 'dr-nisha-home.png' ); ?>" alt="Dr. Nisha Jackson-Woods" class="w-full h-full object-cover" />
					</div>
				</div>
				<!-- Research Backed badge -->
				<div class="absolute bottom-14 right-0 md:right-[-12px] bg-white border border-[#f3f4f6] rounded-xl md:rounded-2xl px-2.5 py-1.5 sm:px-3 sm:py-2 md:px-4 md:py-3 flex items-center gap-1.5 sm:gap-2 md:gap-3 shadow-[0px_25px_50px_-12px_rgba(0,0,0,0.25)]">
					<img src="<?php echo myhormonz_asset( 'icon-research.svg' ); ?>" alt="" class="w-[14px] h-[13px] sm:w-[18px] sm:h-[17px] md:w-[22px] md:h-[21px]" />
					<span class="font-junge font-extrabold text-[12px] sm:text-[14px] md:text-[18px] text-[#1a1a2e] whitespace-nowrap"><?php esc_html_e( 'Research Backed', 'myhormonz' ); ?></span>
				</div>
			</div>

			<!-- Right — Text -->
			<div data-stagger class="flex-1 flex flex-col gap-8">
				<div data-reveal="fade-up">
					<?php myhormonz_section_label( 'Research Foundation' ); ?>
				</div>
				<h2
					data-reveal="fade-up"
					class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] leading-[1.2] md:leading-[60px]"
				>
					<?php esc_html_e( "You're not alone with your", 'myhormonz' ); ?>
					<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'hormone labs.', 'myhormonz' ); ?></em>
				</h2>
				<div data-reveal="fade-up" class="flex flex-col gap-6">
					<p class="font-figtree text-[18px] text-[#4b5563] leading-[1.5] tracking-[0.5px]">
						<?php esc_html_e( "Lab reports can feel confusing, overwhelming, or contradictory—especially when symptoms don't seem to match the numbers.", 'myhormonz' ); ?>
					</p>
					<p class="font-figtree text-[18px] text-[#4b5563] leading-[1.5] tracking-[0.5px]">
						<?php esc_html_e( '"MyHormonz" helps you understand what steps you can take to move towards optimal balance, combining your hormones and lifestyle habits.', 'myhormonz' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 5: Hormone Strategist (Purple Gradient + Ornaments) ──────── -->
<section class="relative bg-gradient-to-t from-[#60346b] via-[#774184] to-[#8e4d9e] py-16 md:py-24 overflow-hidden">
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute -left-16 -top-10 w-36 h-36 rotate-[32deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-32 -top-8 w-11 h-11 rotate-[32deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-28 top-24 w-8 h-8 -rotate-[13deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-8 top-4 w-44 h-44 rotate-[17deg] opacity-40 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-0 top-16 w-12 h-12 rotate-[17deg] opacity-40 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-2 top-56 w-10 h-10 -rotate-[28deg] opacity-40 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-4 bottom-8 w-44 h-44 rotate-[32deg] opacity-20 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-56 bottom-16 w-12 h-12 rotate-[32deg] opacity-20 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-52 bottom-0 w-9 h-9 -rotate-[13deg] opacity-20 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute -right-10 bottom-0 w-64 h-64 rotate-[178deg] opacity-30 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-16 bottom-4 w-20 h-20 rotate-[178deg] opacity-30 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-24 -bottom-6 w-16 h-16 rotate-[133deg] opacity-30 pointer-events-none select-none" />

	<div class="relative max-w-[1024px] mx-auto px-4 md:px-8">
		<div data-stagger class="flex flex-col items-center gap-12">
			<div class="flex flex-col items-center gap-6 text-center">
				<h2
					data-reveal="fade-up"
					class="font-junge font-semibold text-[36px] md:text-[48px] text-white leading-[1.15] md:leading-[48px]"
				>
					<?php esc_html_e( 'Meet Your Hormone Strategist', 'myhormonz' ); ?>
				</h2>
				<p
					data-reveal="fade-up"
					class="font-figtree text-[18px] md:text-[20px] text-white/80 leading-[1.5] tracking-[0.5px] max-w-[672px]"
				>
					<?php esc_html_e( 'Watch how this platform can educate you about hormones and personalizing your own path to optimal health.', 'myhormonz' ); ?>
				</p>
			</div>

			<!-- Cookie-gated YouTube video -->
			<div
				data-reveal="scale-in"
				class="relative w-full max-w-[831px] rounded-[40px] border-[3px] border-white overflow-hidden shadow-hero"
			>
				<?php
				myhormonz_render_youtube_embed(
					array(
						'video_id' => $youtube_id,
						'title'    => 'Dr. Nisha Jackson-Woods video',
						'class'    => 'aspect-video',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 6: Process (5 Steps) ─────────────────────────────────────── -->
<section class="bg-white py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
			<!-- Left — Steps -->
			<div data-stagger class="flex-1 flex flex-col gap-12">
				<div class="flex flex-col gap-4">
					<div data-reveal="fade-up">
						<?php myhormonz_section_label( 'The Process' ); ?>
					</div>
					<h2
						data-reveal="fade-up"
						class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] leading-[1.15] md:leading-[48px]"
					>
						<?php echo nl2br( esc_html( "Your Path to\nHormonal Harmony" ) ); ?>
					</h2>
				</div>

				<div class="relative flex flex-col gap-10" data-step-group data-step-theme="purple">
					<!-- Vertical line -->
					<div class="absolute left-[18px] top-2 bottom-2 w-[2px] bg-[#f3f4f6]"></div>

					<?php foreach ( $process_steps as $step ) : ?>
						<?php $is_first = ( 1 === $step['number'] ); ?>
						<div data-reveal="fade-up">
							<div
								class="flex gap-8 items-start cursor-pointer mh-step-item <?php echo $is_first ? 'is-active' : ''; ?>"
								data-step-item
								data-step-number="<?php echo esc_attr( $step['number'] ); ?>"
							>
								<div
									class="mh-step-circle relative z-10 w-[37px] h-12 rounded-full flex items-center justify-center shrink-0 transition-all duration-300 <?php echo $is_first ? 'bg-[#60346b] shadow-[0px_10px_7.5px_rgba(96,52,107,0.25),0px_4px_3px_rgba(96,52,107,0.25)]' : 'bg-white border-2 border-[#ece7ed]'; ?>"
								>
									<span class="mh-step-num font-figtree font-bold text-[16px] transition-colors duration-300 <?php echo $is_first ? 'text-white' : 'text-[#60346b]'; ?>">
										<?php echo esc_html( $step['number'] ); ?>
									</span>
								</div>
								<div class="flex flex-col gap-2 flex-1">
									<h3 class="font-junge font-semibold text-[24px] text-[#1a1a2e] leading-[32px]">
										<?php echo esc_html( $step['title'] ); ?>
									</h3>
									<p class="font-figtree text-[16px] text-[#4b5563] leading-[1.5] tracking-[0.5px]">
										<?php echo esc_html( $step['description'] ); ?>
									</p>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Right — Images -->
			<div data-reveal="fade-right" class="flex-1 flex gap-4 justify-center w-full">
				<div class="flex-1 max-w-[276px] pt-6 md:pt-12">
					<div class="aspect-[276/400] rounded-3xl shadow-hero overflow-hidden">
						<img src="<?php echo myhormonz_asset( 'mindfulness.png' ); ?>" alt="Mindfulness" class="w-full h-full object-cover" />
					</div>
				</div>
				<div class="flex-1 max-w-[276px]">
					<div class="aspect-[276/400] rounded-3xl shadow-hero overflow-hidden">
						<img src="<?php echo myhormonz_asset( 'wellness.png' ); ?>" alt="Wellness" class="w-full h-full object-cover" />
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 7: CTA (Treadmill Full-Bleed Card) ───────────────────────── -->
<section class="bg-white py-16 md:py-24 px-4 md:px-8 lg:px-20">
	<div class="max-w-[1280px] mx-auto">
		<div
			data-reveal="fade-up"
			class="bg-[#1a1a2e] rounded-[48px] p-8 md:p-12 flex flex-col lg:flex-row items-stretch gap-12 overflow-hidden relative min-h-[460px] lg:h-[511px]"
		>
			<!-- Background image + dark fade overlay (desktop) -->
			<div class="hidden lg:block absolute inset-0">
				<div class="absolute top-0 right-0 bottom-0 w-[57.03%]">
					<img
						src="<?php echo myhormonz_asset( 'cta-treadmill.png' ); ?>"
						alt="<?php esc_attr_e( 'Two people running on treadmills in a gym', 'myhormonz' ); ?>"
						class="object-cover"
						style="position: absolute; height: 100%; width: 100%; left: 0; top: 0; right: 0; bottom: 0;"
					/>
				</div>
				<div
					class="absolute inset-0"
					style="background: linear-gradient(90deg, #1a1a2e 45.8%, rgba(26,26,46,0.75) 52.3%, rgba(26,26,46,0.5) 57.05%, rgba(26,26,46,0.25) 63.24%, rgba(26,26,46,0) 69.5%);"
				></div>
			</div>

			<!-- Left content -->
			<div class="flex-1 flex flex-col gap-8 relative z-10 lg:max-w-[55%]">
				<h2 class="font-junge font-semibold text-[32px] sm:text-[40px] md:text-[60px] text-white leading-[1.2]">
					<?php esc_html_e( 'Secure Your Early Access', 'myhormonz' ); ?>
					<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'Before We Launch.', 'myhormonz' ); ?></em>
				</h2>
				<p class="font-figtree text-[18px] text-white/70 leading-[1.5] tracking-[0.5px] max-w-[512px]">
					<?php esc_html_e( 'Join the MyHormonz waitlist now. Founding waitlist members get their first month free when we go live in late 2026.', 'myhormonz' ); ?>
				</p>
				<div class="max-w-[480px]">
					<?php
					myhormonz_render_waitlist_form(
						array(
							'variant' => 'dark',
							'compact' => true,
							'source'  => 'homepage-cta',
						)
					);
					?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 8: Stats ─────────────────────────────────────────────────── -->
<section class="bg-white border-t border-[#f3f4f6] py-16">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8">
		<div
			data-stagger
			class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-12"
		>
			<?php foreach ( $stats as $stat ) : ?>
				<div data-reveal="fade-up" class="flex flex-col items-center gap-2 flex-1">
					<span class="font-junge font-semibold text-[36px] md:text-[48px] text-[#e91e63] leading-[48px]">
						<?php echo esc_html( $stat['value'] ); ?>
					</span>
					<span class="font-figtree font-medium text-[12px] text-[#6b7280] tracking-[1.2px] uppercase">
						<?php echo esc_html( $stat['label'] ); ?>
					</span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
get_footer();

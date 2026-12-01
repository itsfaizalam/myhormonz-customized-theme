<?php
/**
 * Template Name: About Page
 *
 * 1:1 WordPress conversion of https://mh-website-black.vercel.app/about
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$youtube_id = myhormonz_extract_youtube_id(
	get_theme_mod( 'myhormonz_youtube_embed', 'https://www.youtube.com/embed/ag4fqJR9Xrc' )
);

$educator_items = array(
	array(
		'icon'  => 'icon-author-purple.svg',
		'w'     => 24,
		'h'     => 12,
		'title' => 'Author & Speaker',
		'body'  => 'Dr. Jackson-Woods has authored three books on hormone balance and is writing her fourth about sympathetic overdrive and chronic stress.',
	),
	array(
		'icon'  => 'icon-training-purple.svg',
		'w'     => 21,
		'h'     => 17,
		'title' => 'Wellness Professional Training',
		'body'  => 'She created the "Healthcare Provider Education Program" and certified hundreds of health professionals, raising the standard of hormone care.',
	),
	array(
		'icon'  => 'icon-radio-purple.svg',
		'w'     => 14,
		'h'     => 19,
		'title' => 'Host of Radio Show',
		'body'  => 'She hosted a wellness radio show for 18 years and served as a television expert, helping the public with hormone balance and sustainable aging.',
	),
);

$books = array(
	array(
		'src'      => 'book-1.png',
		'title'    => 'The Hormone Survival Guide For Perimenopause',
		'badge'    => 'National Bestseller',
		'href'     => 'https://www.amazon.com/Hormone-Survival-Guide-Perimenopause-Naturally/dp/0974206709?ref_=ast_author_dp&th=1&psc=1',
		'featured' => false,
		'wrapper'  => 'flex items-center justify-center md:self-stretch w-[180px] sm:w-[200px] md:w-auto',
	),
	array(
		'src'      => 'book-2.png',
		'title'    => 'Brilliant Burnout',
		'badge'    => 'New Release',
		'href'     => 'https://www.amazon.com/Brilliant-Burnout-Successful-Rewiring-Hormones-ebook/dp/B07NSFLLC5?ref_=ast_author_dp&th=1&psc=1',
		'featured' => true,
		'wrapper'  => 'flex justify-center w-[200px] sm:w-[240px] md:w-auto',
	),
	array(
		'src'      => 'book-3.png',
		'title'    => 'Surviving The Teenage Hormone Takeover',
		'badge'    => 'National Bestseller',
		'href'     => 'https://www.amazon.com/Surviving-Teenage-Hormone-Takeover-Guide/dp/0849913128?ref_=ast_author_dp&th=1&psc=1',
		'featured' => false,
		'wrapper'  => 'flex items-center justify-center md:self-stretch w-[180px] sm:w-[200px] md:w-auto',
	),
);
?>

<!-- ─── Section 1: HeroSection ───────────────────────────────────────────── -->
<section class="relative min-h-0 lg:min-h-[888px] bg-white overflow-hidden flex items-center pt-16 md:pt-20">
	<div class="absolute inset-0 pointer-events-none">
		<div
			class="absolute right-0 top-0 h-full w-1/2 opacity-30"
			style="background: linear-gradient(to left, #fdf2f8, transparent);"
		></div>
	</div>

	<div class="max-w-[1280px] mx-auto px-4 md:px-8 w-full py-10 md:py-24">
		<div class="flex flex-col lg:flex-row items-center gap-8 lg:gap-16">
			<!-- Portrait -->
			<div class="relative flex-shrink-0 w-full lg:w-auto">
				<div class="absolute inset-[-16px] rounded-[9999px] bg-primary/10 blur-[32px] pointer-events-none"></div>
				<div
					data-reveal="fade-left"
					data-immediate
					class="relative rounded-3xl overflow-hidden shadow-hero w-full max-w-[380px] md:max-w-[420px] lg:w-[469px] lg:max-w-none aspect-[469/630] mx-auto lg:mx-0"
				>
					<img
						src="<?php echo myhormonz_asset( 'dr-nisha-hero.png' ); ?>"
						alt="Dr. Nisha Jackson-Woods, Ph.D."
						class="w-full h-full object-cover"
					/>
				</div>
			</div>

			<!-- Text content -->
			<div data-stagger data-immediate class="flex-1 flex flex-col gap-4 md:gap-6">
				<div
					data-reveal="fade-up"
					class="inline-flex items-center gap-2 bg-primary-muted px-3 md:px-4 py-1.5 md:py-2 rounded-full self-start"
				>
					<img src="<?php echo myhormonz_asset( 'icon-badge.svg' ); ?>" alt="" class="w-3 h-3" />
					<span class="font-figtree font-bold text-primary text-[12px] md:text-[14px] tracking-[0.35px] uppercase">
						<?php esc_html_e( '35+ Years of Wellness Excellence', 'myhormonz' ); ?>
					</span>
				</div>

				<h1
					data-reveal="fade-up"
					class="font-junge text-[32px] sm:text-[36px] md:text-[48px] lg:text-[61px] text-[#1f2937] leading-[1.2]"
				>
					<?php esc_html_e( 'Meet', 'myhormonz' ); ?>
					<span class="text-primary italic">Dr. Nisha Jackson-Woods</span>,<br />Ph.D.
				</h1>

				<p
					data-reveal="fade-up"
					class="font-figtree text-[16px] md:text-[20px] text-[#6b7280] leading-[1.5] max-w-[560px]"
				>
					<?php esc_html_e( 'A pioneer in functional medicine, hormone health educator, and founder of OnePeak Medical, Dr. Nisha Jackson-Woods is dedicated to transforming healthcare by addressing underlying lifestyle factors, not just the symptoms.', 'myhormonz' ); ?>
				</p>

				<div data-reveal="fade-up" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 md:gap-4 pt-2">
					<button
						type="button"
						data-open-waitlist="about-hero"
						class="mh-btn-hover flex items-center justify-center gap-2 bg-primary text-white font-figtree font-semibold text-[14px] md:text-[16px] px-6 md:px-8 py-3 md:py-[15px] rounded-full shadow-card transition-all duration-200 border-0 cursor-pointer"
					>
						<?php esc_html_e( 'Start Your Journey', 'myhormonz' ); ?>
						<img src="<?php echo myhormonz_asset( 'icon-arrow.svg' ); ?>" alt="" class="w-2.5 h-2.5" />
					</button>

					<button
						type="button"
						data-scroll-to="#publications"
						class="mh-btn-hover flex items-center justify-center gap-2 bg-white border border-[#e5e7eb] hover:border-[#ca1670] text-[#1f2937] hover:text-[#ca1670] font-figtree font-semibold text-[14px] md:text-[16px] px-6 md:px-8 py-3 md:py-[15px] rounded-full transition-all duration-200 cursor-pointer"
					>
						<?php esc_html_e( 'View Publications', 'myhormonz' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 2: PioneerSection ────────────────────────────────────────── -->
<section class="bg-[#fafafa] py-12 md:py-20 px-4 md:px-8">
	<div class="max-w-[1280px] mx-auto">
		<div class="flex flex-col md:flex-row gap-8 md:gap-12 items-start">
			<div data-stagger class="flex flex-col gap-6 w-full md:w-[300px] lg:w-[373px] flex-shrink-0">
				<div data-reveal="fade-left" class="flex flex-col gap-0">
					<h2 class="font-junge text-[28px] md:text-[36px] text-[#1f2937] leading-[32px] md:leading-[40px]">
						<?php esc_html_e( 'A Pioneer in', 'myhormonz' ); ?>
					</h2>
					<h2 class="font-junge text-[28px] md:text-[36px] text-primary italic leading-[32px] md:leading-[40px]">
						<?php esc_html_e( 'Functional Wellness', 'myhormonz' ); ?>
					</h2>
				</div>

				<div data-reveal="fade-left" class="h-1 w-20 bg-primary rounded-full"></div>

				<div data-reveal="fade-left" class="rounded-2xl overflow-hidden shadow-card h-48 md:h-64 relative">
					<img
						src="<?php echo myhormonz_asset( 'lab-research.png' ); ?>"
						alt="<?php esc_attr_e( 'Lab research', 'myhormonz' ); ?>"
						class="w-full h-full object-cover transition-transform duration-700 hover:scale-105"
					/>
				</div>
			</div>

			<div class="flex flex-col md:flex-row gap-6 md:gap-8 flex-1 items-start">
				<div data-stagger class="flex flex-col gap-6 flex-1">
					<p data-reveal="fade-up" class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] leading-[24px] md:leading-[26px]">
						<?php esc_html_e( 'Dr. Jackson-Woods began her career frustrated by the limitations of conventional healthcare approaches. She noticed that many individuals, especially women, were being dismissed with "normal" lab results despite suffering from debilitating fatigue, brain fog, and weight gain.', 'myhormonz' ); ?>
					</p>
					<p data-reveal="fade-up" class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] leading-[24px] md:leading-[26px]">
						<?php esc_html_e( 'Driven to find answers, she pursued advanced degrees in functional wellness and hormone health. Her research revealed a critical gap in how hormonal health is traditionally evaluated, focusing on disease markers rather than optimization markers.', 'myhormonz' ); ?>
					</p>
				</div>

				<div data-stagger class="flex flex-col gap-6 flex-1">
					<p data-reveal="fade-right" class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] leading-[24px] md:leading-[26px]">
						<?php esc_html_e( "Today, Dr. Jackson-Woods is recognized globally for her personalized approaches that combine cutting-edge assessments with holistic lifestyle guidance. She doesn't just support individuals; she empowers them to understand their own biology.", 'myhormonz' ); ?>
					</p>

					<div data-reveal="fade-right" class="border-l-4 border-primary pl-5">
						<p class="font-junge text-[16px] md:text-[18px] text-[#1f2937] leading-[26px] md:leading-[28px]">
							<?php esc_html_e( '"The human body has an incredible capacity to thrive when given the right tools. My job is to help you understand what\'s needed and provide those tools."', 'myhormonz' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 3: QuoteSection ──────────────────────────────────────────── -->
<section class="bg-white py-16 md:py-24 px-4 md:px-12 overflow-hidden">
	<div class="max-w-[896px] mx-auto flex flex-col items-center gap-6">
		<div class="relative w-full flex justify-center px-4 md:px-4">
			<div
				data-reveal="scale-in"
				class="absolute left-0 md:left-0 -top-2 w-[24px] h-[15px] md:w-[40px] md:h-[25px]"
				style="transform: scaleX(-1);"
			>
				<img src="<?php echo myhormonz_asset( 'quote-open.svg' ); ?>" alt="" class="w-full h-full" />
			</div>

			<h2
				data-reveal="fade-up"
				data-delay="150"
				class="font-junge text-[24px] sm:text-[28px] md:text-[42px] lg:text-[60px] text-primary text-center leading-[32px] sm:leading-[36px] md:leading-[48px] lg:leading-[64px] px-6 sm:px-8 md:px-12"
			>
				<?php esc_html_e( "Balanced hormones don't just improve how you feel. They transform your life.", 'myhormonz' ); ?>
			</h2>

			<div
				data-reveal="scale-in"
				class="absolute right-0 md:right-0 bottom-0 w-[24px] h-[15px] md:w-[40px] md:h-[25px]"
			>
				<img src="<?php echo myhormonz_asset( 'quote-close.svg' ); ?>" alt="" class="w-full h-full" />
			</div>
		</div>

		<div data-reveal="fade-up" data-delay="300" class="flex items-center gap-4 pt-4">
			<div class="h-px w-10 md:w-16 bg-[#d1d5db]"></div>
			<span class="font-junge text-[16px] md:text-[18px] text-[#1f2937] text-center whitespace-nowrap">
				Dr. Nisha Jackson-Woods, Ph.D.
			</span>
			<div class="h-px w-10 md:w-16 bg-[#d1d5db]"></div>
		</div>
	</div>
</section>

<!-- ─── Section 4: FounderSection ────────────────────────────────────────── -->
<section class="bg-[#fffdf9] py-16">
	<div class="max-w-[1280px] mx-auto px-4 sm:px-6 md:px-8 flex flex-col items-center gap-9">
		<p
			data-reveal="fade-up"
			class="font-figtree font-semibold text-primary text-[16px] uppercase tracking-[1.4px] text-center"
		>
			<?php esc_html_e( 'Founder & Wellness Director of', 'myhormonz' ); ?>
		</p>

		<div data-reveal="fade-up" class="flex flex-col items-center gap-3 opacity-70">
			<img src="<?php echo myhormonz_asset( 'onepeak-logo.png' ); ?>" alt="OnePeak Medical" class="h-14 w-auto" />
			<div class="flex flex-col items-center gap-0.5">
				<span class="font-figtree text-[18px] text-[#1f2937]">OnePeak Medical</span>
				<span class="font-figtree text-[12px] text-[#6b7280]">Founder</span>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 5: EducatorSection ───────────────────────────────────────── -->
<section class="bg-white py-12 md:py-20 px-4 sm:px-6 md:px-8 lg:px-20">
	<div class="max-w-[1280px] mx-auto flex flex-col lg:flex-row gap-10 lg:gap-16 items-center">
		<!-- Left: list -->
		<div data-stagger class="flex-1 flex flex-col gap-6 md:gap-8">
			<h3
				data-reveal="fade-left"
				class="font-junge text-[26px] md:text-[30px] text-[#1a1a2e] leading-[32px] md:leading-[36px]"
			>
				<?php esc_html_e( 'Educator and National Voice', 'myhormonz' ); ?>
			</h3>

			<div class="flex flex-col gap-6 md:gap-8">
				<?php foreach ( $educator_items as $i => $item ) : ?>
					<div data-reveal="fade-up">
						<div class="flex gap-4 items-start">
							<div class="flex-shrink-0 w-10 md:w-12 h-10 md:h-12 rounded-full bg-[#ece7ed] flex items-center justify-center">
								<img
									src="<?php echo myhormonz_asset( $item['icon'] ); ?>"
									alt=""
									style="width: <?php echo esc_attr( $item['w'] ); ?>px; height: <?php echo esc_attr( $item['h'] ); ?>px;"
								/>
							</div>
							<div class="flex flex-col gap-1.5 md:gap-2">
								<h4 class="font-figtree font-bold text-[16px] md:text-[18px] text-[#1f2937] leading-[24px] md:leading-[28px]">
									<?php echo esc_html( $item['title'] ); ?>
								</h4>
								<p class="font-figtree text-[14px] text-[#6b7280] leading-[20px]">
									<?php echo esc_html( $item['body'] ); ?>
								</p>
							</div>
						</div>
						<?php if ( $i < count( $educator_items ) - 1 ) : ?>
							<div class="h-px bg-[#f3f4f6] mt-6 md:mt-8"></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Right: video card -->
		<div data-reveal="fade-right" class="flex-shrink-0 relative w-full lg:w-[576px]">
			<div class="relative rounded-[24px] md:rounded-[40px] overflow-hidden border-2 border-white shadow-hero aspect-[576/390]">
				<?php
				myhormonz_render_youtube_embed(
					array(
						'video_id' => $youtube_id,
						'title'    => 'Dr. Nisha Jackson-Woods presenting',
						'class'    => 'absolute inset-0',
					)
				);
				?>
			</div>

			<!-- Floating card -->
			<div
				data-reveal="fade-up"
				data-delay="250"
				class="absolute bottom-[-16px] md:bottom-[-20px] left-3 md:left-5 right-3 md:right-[-16px] bg-white/95 backdrop-blur-sm border border-[#f3f4f6] rounded-xl md:rounded-2xl p-3 md:p-4 shadow-card flex items-center gap-3"
			>
				<img src="<?php echo myhormonz_asset( 'icon-play.svg' ); ?>" alt="" class="w-4 md:w-5 h-4 md:h-5 flex-shrink-0" />
				<span class="font-figtree font-medium text-[13px] md:text-[14px] text-[#1f2937]">
					<?php esc_html_e( 'Watch her presenting her concept.', 'myhormonz' ); ?>
				</span>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 6: PublishedWorksSection ─────────────────────────────────── -->
<section id="publications" class="bg-[#fafafa] py-12 md:py-20">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8">
		<div data-reveal="fade-up" class="flex flex-col items-center gap-3 mb-8 md:mb-12">
			<h2 class="font-junge text-[28px] md:text-[36px] text-[#1a1a2e] text-center leading-[34px] md:leading-[40px]">
				<?php esc_html_e( 'Published Works', 'myhormonz' ); ?>
			</h2>
			<p class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] text-center">
				<?php esc_html_e( 'Translating complex science into actionable guides for everyday living.', 'myhormonz' ); ?>
			</p>
		</div>

		<div
			data-stagger
			class="flex flex-col md:flex-row items-center justify-center gap-10 md:gap-8 lg:gap-[72px]"
		>
			<?php foreach ( $books as $book ) : ?>
				<div class="<?php echo esc_attr( $book['wrapper'] ); ?>">
					<a
						href="<?php echo esc_url( $book['href'] ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						data-reveal="fade-up"
						class="mh-book-card flex flex-col items-center gap-3 md:gap-4 cursor-pointer no-underline <?php echo $book['featured'] ? 'w-full md:w-[322px]' : 'w-full md:w-64'; ?>"
					>
						<div
							class="w-full bg-white border-l-4 border-[#d1d5db] rounded-sm rounded-r-lg overflow-hidden transition-shadow duration-300 <?php echo $book['featured'] ? 'shadow-[0px_25px_31px_-6px_rgba(0,0,0,0.1),0px_10px_12px_-8px_rgba(0,0,0,0.1)]' : 'shadow-book'; ?>"
							style="aspect-ratio: 2/3;"
						>
							<img src="<?php echo myhormonz_asset( $book['src'] ); ?>" alt="<?php echo esc_attr( $book['title'] ); ?>" class="w-full h-full object-cover" />
						</div>

						<div class="flex flex-col items-center gap-1 w-full">
							<h4 class="font-figtree font-bold text-[16px] md:text-[18px] text-[#1f2937] text-center leading-[24px] md:leading-[28px]">
								<?php echo esc_html( $book['title'] ); ?>
							</h4>
							<span class="font-figtree text-[13px] md:text-[14px] text-[#6b7280] text-center">
								<?php echo esc_html( $book['badge'] ); ?>
							</span>
						</div>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ─── Section 7: BeyondClinicSection ───────────────────────────────────── -->
<section class="bg-white py-12 md:py-20 px-4 md:px-8">
	<div class="max-w-[1280px] mx-auto">
		<div
			data-reveal="fade-up"
			class="bg-[#fafafa] rounded-2xl md:rounded-3xl p-5 sm:p-8 md:p-12 lg:p-16 flex flex-col md:flex-row gap-8 md:gap-12 items-center"
		>
			<div data-stagger class="flex gap-3 md:gap-4 flex-1 w-full">
				<div
					data-reveal="fade-left"
					class="flex-1 h-40 sm:h-44 md:h-48 lg:h-56 rounded-2xl md:rounded-3xl overflow-hidden"
				>
					<img
						src="<?php echo myhormonz_asset( 'yoga.png' ); ?>"
						alt="<?php esc_attr_e( 'Yoga and mindfulness', 'myhormonz' ); ?>"
						class="w-full h-full object-cover transition-transform duration-700 hover:scale-110"
					/>
				</div>

				<div data-reveal="fade-left" data-delay="100" class="flex-1 flex flex-col pt-6 md:pt-8">
					<div class="h-40 sm:h-44 md:h-48 lg:h-56 rounded-2xl md:rounded-3xl overflow-hidden">
						<img
							src="<?php echo myhormonz_asset( 'hiking.png' ); ?>"
							alt="<?php esc_attr_e( 'Hiking in nature', 'myhormonz' ); ?>"
							class="w-full h-full object-cover transition-transform duration-700 hover:scale-110"
						/>
					</div>
				</div>
			</div>

			<div data-stagger class="flex-1 flex flex-col gap-2">
				<p
					data-reveal="fade-right"
					class="font-figtree font-bold text-primary text-[13px] md:text-[14px] tracking-[1.4px] uppercase"
				>
					<?php esc_html_e( 'Beyond the Practice', 'myhormonz' ); ?>
				</p>

				<h3
					data-reveal="fade-right"
					class="font-junge text-[28px] md:text-[36px] text-[#1f2937] leading-[34px] md:leading-[40px]"
				>
					<?php esc_html_e( 'Living the Principles', 'myhormonz' ); ?>
				</h3>

				<p
					data-reveal="fade-up"
					class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] leading-[24px] md:leading-[26px] pt-3 md:pt-4"
				>
					<?php esc_html_e( "When she's not researching or supporting individuals, Dr. Jackson-Woods is an avid hiker in the Pacific Northwest. She believes that connection with nature is a fundamental pillar of hormonal health.", 'myhormonz' ); ?>
				</p>

				<p
					data-reveal="fade-up"
					class="font-figtree text-[15px] md:text-[16px] text-[#6b7280] leading-[24px] md:leading-[26px]"
				>
					<?php esc_html_e( '"I don\'t just recommend these practices — I live them. From cold plunging in mountain lakes to prioritizing sleep to knowing when to simply rest."', 'myhormonz' ); ?>
				</p>

				<div data-reveal="fade-up" class="flex flex-wrap gap-3 md:gap-4 pt-4">
					<div class="mh-pill-hover flex items-center gap-2 bg-white rounded-full px-3 md:px-4 py-1.5 md:py-2 shadow-sm">
						<img src="<?php echo myhormonz_asset( 'icon-nature.svg' ); ?>" alt="" class="w-3 h-3.5" />
						<span class="font-figtree font-medium text-[13px] md:text-[14px] text-[#1f2937]">Nature Enthusiast</span>
					</div>

					<div class="mh-pill-hover flex items-center gap-2 bg-white rounded-full px-3 md:px-4 py-1.5 md:py-2 shadow-sm">
						<img src="<?php echo myhormonz_asset( 'icon-heart.svg' ); ?>" alt="" class="w-3.5 h-3" />
						<span class="font-figtree font-medium text-[13px] md:text-[14px] text-[#1f2937]">Mother of 2</span>
					</div>

					<div class="mh-pill-hover flex items-center gap-2 bg-white rounded-full px-3 md:px-4 py-1.5 md:py-2 shadow-sm">
						<img src="<?php echo myhormonz_asset( 'icon-loom.svg' ); ?>" alt="" class="w-3.5 h-3.5" />
						<span class="font-figtree font-medium text-[13px] md:text-[14px] text-[#1f2937]">Loom Weaver</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 8: MissionSection (Purple Gradient + Ornaments) ──────────── -->
<section class="relative bg-gradient-to-t from-[#60346b] via-[#774184] to-[#8e4d9e] overflow-hidden py-16 md:py-24 px-4 sm:px-8 md:px-16 lg:px-48">
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute -left-16 -top-10 w-36 h-36 rotate-[32deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-32 -top-8 w-11 h-11 rotate-[32deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-28 top-24 w-8 h-8 -rotate-[13deg] opacity-80 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute -right-10 top-4 w-64 h-64 rotate-[178deg] opacity-30 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-16 top-16 w-20 h-20 rotate-[178deg] opacity-30 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute right-24 top-56 w-16 h-16 rotate-[133deg] opacity-30 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-5.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-4 bottom-8 w-44 h-44 rotate-[32deg] opacity-20 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-6.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-56 bottom-16 w-12 h-12 rotate-[32deg] opacity-20 pointer-events-none select-none" />
	<img src="<?php echo myhormonz_asset( 'ornament-7.png' ); ?>" alt="" aria-hidden="true" class="hidden lg:block absolute left-52 bottom-0 w-9 h-9 -rotate-[13deg] opacity-20 pointer-events-none select-none" />

	<div class="relative max-w-[896px] mx-auto">
		<div data-stagger class="flex flex-col items-center gap-6 md:gap-8">
			<h2
				data-reveal="fade-up"
				class="font-junge text-[36px] md:text-[60px] text-white text-center leading-[40px] md:leading-[60px]"
			>
				<?php esc_html_e( 'Her Mission', 'myhormonz' ); ?>
			</h2>

			<p
				data-reveal="fade-up"
				class="font-figtree font-light text-[18px] md:text-[24px] text-white/90 text-center leading-7 md:leading-8"
			>
				<?php esc_html_e( 'To help people live longer, healthier, more vibrant lives by demystifying their own biology.', 'myhormonz' ); ?>
			</p>

			<div data-reveal="fade-up" class="pt-2 md:pt-4">
				<button
					type="button"
					data-open-waitlist="about-mission"
					class="mh-btn-hover bg-white text-primary font-figtree font-bold text-[16px] md:text-[18px] px-8 md:px-10 py-4 md:py-[18px] rounded-full shadow-[0px_20px_25px_-5px_rgba(0,0,0,0.1),0px_8px_10px_-6px_rgba(0,0,0,0.1)] transition-all duration-200 border-0 cursor-pointer"
				>
					<?php esc_html_e( 'Join the Movement', 'myhormonz' ); ?>
				</button>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

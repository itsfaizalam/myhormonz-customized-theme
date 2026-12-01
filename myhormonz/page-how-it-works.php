<?php
/**
 * Template Name: How It Works Page
 *
 * 1:1 WordPress conversion of https://mh-website-black.vercel.app/how-it-works
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$concerns = array(
	'Fatigue',
	'Brain Fog',
	'Stress Overload',
	'Weight Resistance',
	'Sleep Issues',
	'Mood Swings',
	'Low Libido',
);

$feature_cards = array(
	array(
		'icon'        => 'icon-hormone-purple.svg',
		'title'       => 'Hormone & Lab Intelligence',
		'description' => "Get optimized by understanding how hormones work together — it's not just a lab number, it's the balance of the hormones that brings you into optimal wellness. Learn the insights into this.",
		'items'       => array(
			'Lab Result Insights',
			'Holistic Hormonal Wellness',
			'Personalized Reference Ranges',
			'Multi-Hormone Pattern Analysis',
			'Plain-Language Explanations',
		),
	),
	array(
		'icon'        => 'icon-metabolism-purple.svg',
		'title'       => 'Metabolism & Body Composition',
		'description' => 'Align your lifestyle with your hormones to support healthy, sustainable physical changes.',
		'items'       => array(
			'Weight Loss Support',
			'Macro Tracking Guidance',
			'Cycle-Synced Performance',
			'Selfie-Based Body Fat Estimates',
			'Hydration Tracking',
			'Step Tracking',
		),
	),
	array(
		'icon'        => 'icon-sleep-purple.svg',
		'title'       => 'Stress & Sleep',
		'description' => 'Manage your cortisol and optimize recovery for vital hormonal repair.',
		'items'       => array(
			'Cortisol Awareness Tools',
			'Nervous System Calming Techniques',
			'Deep Sleep Insights',
			'Recovery Optimization',
		),
	),
	array(
		'icon'        => 'icon-ai-purple.svg',
		'title'       => 'Brain & Longevity',
		'description' => 'Clear the fog, find your emotional balance, and create a foundation for lasting vitality.',
		'items'       => array(
			'Brain Clarity & Focus',
			'Mood Wellness',
			'Healthy Aging Strategies',
			'Sustained Vitality Practices',
		),
	),
);

$journey_steps = array(
	array(
		'number'      => 1,
		'title'       => 'Notice',
		'description' => 'Log how you feel easily and spot the initial signs.',
	),
	array(
		'number'      => 2,
		'title'       => 'Learn',
		'description' => 'Upload labs for personalized education.',
	),
	array(
		'number'      => 3,
		'title'       => 'Adapt',
		'description' => 'Get insights based on your data.',
	),
	array(
		'number'      => 4,
		'title'       => 'Act',
		'description' => 'Follow guidance and watch your score rise.',
	),
	array(
		'number'      => 5,
		'title'       => 'Optimize',
		'description' => 'Sustain energy, clarity, and well-being.',
	),
);

$why_cards = array(
	array(
		'icon'        => 'icon-clarity-purple.svg',
		'icon_class'  => 'w-6 h-5',
		'title'       => 'Clarity Over Complexity',
		'description' => 'We distill complex terminology into plain language so you can clearly understand your wellness data.',
	),
	array(
		'icon'        => 'icon-body-purple.svg',
		'icon_class'  => 'w-7 h-7',
		'title'       => 'Whole Body Perspective',
		'description' => 'We look at the interconnected web of your hormones, not just isolated numbers, for true holistic wellness.',
	),
	array(
		'icon'        => 'icon-action-purple.svg',
		'icon_class'  => 'w-6 h-5',
		'title'       => 'Actionable, Not Overwhelming',
		'description' => 'Small, daily steps that fit into your life, designed to create massive shifts in how you feel over time.',
	),
);
?>

<!-- ─── Section 1: Hero Header ───────────────────────────────────────────── -->
<section
	class="min-h-[60vh] md:min-h-[70vh] flex items-center justify-center px-4 md:px-8 pt-28 md:pt-32 pb-20"
	style="background: radial-gradient(ellipse 900px 800px at 70% 30%, rgba(233,30,99,0.08) 0%, rgba(233,30,99,0) 70%), linear-gradient(to bottom, #ffffff 0%, #fffdf9 100%);"
>
	<div
		data-stagger
		data-immediate
		class="max-w-[896px] mx-auto flex flex-col items-center gap-8 px-4 md:px-8"
	>
		<h1
			data-reveal="fade-up"
			class="font-junge font-semibold text-[32px] sm:text-[40px] md:text-[72px] text-[#1a1a2e] text-center leading-[1.1] md:leading-[72px] md:whitespace-nowrap"
		>
			<?php esc_html_e( 'How MyHormonz', 'myhormonz' ); ?>
			<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'Works', 'myhormonz' ); ?></em>
		</h1>

		<p
			data-reveal="fade-up"
			class="font-figtree text-[18px] md:text-[20px] text-[#4b5563] text-center leading-[1.5] tracking-[0.5px] max-w-[672px]"
		>
			<?php esc_html_e( 'Track hormones, understand lab results, and receive insights based on your inputs—guided by science, research and AI.', 'myhormonz' ); ?>
		</p>

		<div data-reveal="fade-up" class="flex flex-col items-center gap-4">
			<div class="flex flex-col sm:flex-row items-center gap-4">
				<button
					type="button"
					data-open-waitlist="how-it-works-hero"
					class="mh-btn-hover bg-[#ca1670] text-white font-figtree font-semibold text-[16px] h-[54px] px-8 rounded-full shadow-[0px_10px_15px_-3px_rgba(233,30,99,0.3),0px_4px_6px_-4px_rgba(233,30,99,0.3)] border-0 cursor-pointer transition-all duration-200"
				>
					<?php esc_html_e( 'Explore the App', 'myhormonz' ); ?>
				</button>
				<button
					type="button"
					data-scroll-to="#features"
					class="mh-btn-hover bg-white text-[#1a1a2e] font-figtree font-semibold text-[16px] h-[54px] px-8 rounded-full border border-[#e5e7eb] shadow-[0px_1px_2px_0px_rgba(0,0,0,0.05)] cursor-pointer transition-all duration-200"
				>
					<?php esc_html_e( 'See Features', 'myhormonz' ); ?>
				</button>
			</div>
			<p class="font-figtree text-[12px] text-[#4b5563] italic tracking-[0.5px] text-center">
				<?php esc_html_e( 'Disclaimer: Insights provided are educational and not medical advice.', 'myhormonz' ); ?>
			</p>
		</div>
	</div>
</section>

<!-- ─── Section 2: Know Yourself ─────────────────────────────────────────── -->
<section class="bg-[#fffdf9] border-b border-[#f3f4f6] pb-16">
	<div
		data-stagger
		class="max-w-[896px] mx-auto px-4 md:px-8 pt-16 flex flex-col items-center gap-4"
	>
		<h2
			data-reveal="fade-up"
			class="font-junge font-semibold text-[26px] md:text-[30px] text-[#1a1a2e] text-center leading-[36px]"
		>
			<?php esc_html_e( 'Know your hormones. Know yourself.', 'myhormonz' ); ?>
		</h2>
		<p
			data-reveal="fade-up"
			class="font-figtree text-[16px] text-[#4b5563] text-center leading-[26px] max-w-[672px]"
		>
			<?php esc_html_e( 'Your body communicates through how you feel. What feels like an isolated issue is often a vital clue to your hormone wellness patterns. We help you connect the dots.', 'myhormonz' ); ?>
		</p>
	</div>

	<!-- Concerns ticker -->
	<div data-reveal="fade-up" class="mt-12 flex flex-col items-center gap-6">
		<?php myhormonz_section_label( 'Common wellness concerns we address', 'tracking-[2.4px] text-center' ); ?>
		<div class="w-full border-t border-b border-[rgba(233,30,99,0.1)] bg-[#fffdf9] py-4 overflow-hidden">
			<div class="mh-marquee flex items-center gap-10 w-max">
				<?php for ( $rep = 0; $rep < 3; $rep++ ) : ?>
					<?php foreach ( $concerns as $concern ) : ?>
						<span class="font-figtree font-medium text-[16px] md:text-[18px] text-[#e91e63] whitespace-nowrap">
							&bull; <?php echo esc_html( $concern ); ?>
						</span>
					<?php endforeach; ?>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 3: Resources & Tools ─────────────────────────────────────── -->
<section id="features" class="bg-white py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col items-center gap-4 mb-12 md:mb-16">
			<div data-reveal="fade-up">
				<?php myhormonz_section_label( 'Comprehensive Support', 'tracking-[2.4px] text-center' ); ?>
			</div>
			<h2
				data-reveal="fade-up"
				class="font-junge font-semibold text-[32px] md:text-[48px] text-[#1a1a2e] text-center leading-[1]"
			>
				<?php esc_html_e( 'Resources and Tools for Achieving Balance', 'myhormonz' ); ?>
			</h2>
		</div>

		<div data-stagger class="grid grid-cols-1 md:grid-cols-2 gap-8">
			<?php foreach ( $feature_cards as $card ) : ?>
				<div
					data-reveal="fade-up"
					class="bg-[#f9fafb] rounded-[32px] p-6 sm:p-8 md:p-10 flex flex-col sm:flex-row gap-5 sm:gap-6"
				>
					<div class="bg-[#ece7ed] rounded-2xl w-16 h-16 flex items-center justify-center shrink-0">
						<img src="<?php echo myhormonz_asset( $card['icon'] ); ?>" alt="" class="w-[22px] h-[22px]" />
					</div>
					<div class="flex flex-col gap-6">
						<div class="flex flex-col gap-2">
							<h3 class="font-junge font-semibold text-[24px] text-[#1a1a2e] leading-[32px]">
								<?php echo esc_html( $card['title'] ); ?>
							</h3>
							<p class="font-figtree text-[16px] text-[#4b5563] leading-[1.5] tracking-[0.5px]">
								<?php echo esc_html( $card['description'] ); ?>
							</p>
						</div>
						<ul class="flex flex-col gap-4 list-none m-0 p-0">
							<?php foreach ( $card['items'] as $item ) : ?>
								<li class="flex items-center gap-3">
									<img src="<?php echo myhormonz_asset( 'icon-check-purple.svg' ); ?>" alt="" class="w-3.5 h-3.5 shrink-0" />
									<span class="font-figtree font-medium text-[14px] text-[#1a1a2e] tracking-[0.5px] leading-[1.2]">
										<?php echo esc_html( $item ); ?>
									</span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ─── Section 4: Why This Matters ──────────────────────────────────────── -->
<section class="bg-[#fffdf9] py-16 md:py-24">
	<div
		data-stagger
		class="max-w-[768px] mx-auto px-4 md:px-8 flex flex-col items-center gap-6"
	>
		<h2
			data-reveal="fade-up"
			class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] text-center leading-[1]"
		>
			<?php esc_html_e( 'Why This Matters', 'myhormonz' ); ?>
		</h2>
		<p
			data-reveal="fade-up"
			class="font-figtree text-[16px] md:text-[18px] text-[#4b5563] text-center leading-[29px]"
		>
			<?php esc_html_e( 'For too long, people have been told their lab results are "normal" while still feeling terrible. We believe "normal" isn\'t the same as "optimal." MyHormonz empowers you to understand your labs better, bridging the gap between lab data and how you actually feel every day.', 'myhormonz' ); ?>
		</p>
		<p
			data-reveal="fade-up"
			class="font-junge font-bold text-[18px] md:text-[20px] text-[#e91e63] italic text-center leading-[28px]"
		>
			<?php esc_html_e( 'This is your path to living personally optimized.', 'myhormonz' ); ?>
		</p>
	</div>
</section>

<!-- ─── Section 5: Journey to Optimization ───────────────────────────────── -->
<section class="bg-white py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<div data-stagger class="flex flex-col items-center gap-4 mb-12 md:mb-16">
			<div data-reveal="fade-up">
				<?php myhormonz_section_label( 'The Process', 'tracking-[2.4px] text-center' ); ?>
			</div>
			<h2
				data-reveal="fade-up"
				class="font-junge font-semibold text-[32px] md:text-[48px] text-[#1a1a2e] text-center leading-[1]"
			>
				<?php esc_html_e( 'Your journey to optimization', 'myhormonz' ); ?>
			</h2>
		</div>

		<div data-stagger class="relative">
			<div class="hidden md:block absolute top-6 left-0 right-0 h-[2px] bg-[#f3f4f6]"></div>

			<div
				class="flex flex-col md:flex-row items-center md:items-start justify-between gap-10 md:gap-6"
				data-step-group
				data-step-theme="purple"
			>
				<?php foreach ( $journey_steps as $step ) : ?>
					<?php $is_first = ( 1 === $step['number'] ); ?>
					<div
						data-reveal="fade-up"
						data-step-item
						data-step-number="<?php echo esc_attr( $step['number'] ); ?>"
						class="mh-step-item flex flex-col items-center w-full md:w-[176px] cursor-pointer <?php echo $is_first ? 'is-active' : ''; ?>"
					>
						<div
							class="mh-step-circle relative z-10 w-12 h-12 rounded-full flex items-center justify-center mb-6 transition-all duration-300 <?php echo $is_first ? 'bg-[#60346b] shadow-[0px_10px_7.5px_rgba(96,52,107,0.25),0px_4px_3px_rgba(96,52,107,0.25)]' : 'bg-white border-2 border-[#ece7ed]'; ?>"
						>
							<span class="mh-step-num font-figtree font-bold text-[16px] transition-colors duration-300 <?php echo $is_first ? 'text-white' : 'text-[#60346b]'; ?>">
								<?php echo esc_html( $step['number'] ); ?>
							</span>
						</div>
						<h3 class="mh-step-title font-junge font-bold text-[18px] text-center leading-[28px] mb-3 transition-colors duration-300 <?php echo $is_first ? 'text-[#60346b]' : 'text-[#1a1a2e]'; ?>">
							<?php echo esc_html( $step['title'] ); ?>
						</h3>
						<p class="font-figtree text-[14px] text-[#4b5563] text-center leading-[20px]">
							<?php echo esc_html( $step['description'] ); ?>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- ─── Section 6: Why Choose Us ─────────────────────────────────────────── -->
<section class="bg-[#fffdf9] py-16 md:py-24">
	<div class="max-w-[1280px] mx-auto px-4 md:px-8 lg:px-20">
		<h2
			data-reveal="fade-up"
			class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] text-center leading-[1] mb-12 md:mb-16"
		>
			<?php esc_html_e( 'Why Choose Us', 'myhormonz' ); ?>
		</h2>

		<div data-stagger class="flex flex-col md:flex-row gap-8">
			<?php foreach ( $why_cards as $card ) : ?>
				<div
					data-reveal="fade-up"
					class="mh-card-lift bg-white border border-[#f3f4f6] rounded-3xl shadow-[0px_1px_2px_0px_rgba(0,0,0,0.05)] p-8 flex flex-col items-center gap-6 flex-1"
				>
					<div class="bg-[#ece7ed] rounded-full w-16 h-16 flex items-center justify-center">
						<img src="<?php echo myhormonz_asset( $card['icon'] ); ?>" alt="" class="<?php echo esc_attr( $card['icon_class'] ); ?>" />
					</div>
					<div class="flex flex-col items-center gap-4">
						<h3 class="font-junge font-semibold text-[20px] text-[#1a1a2e] text-center leading-[28px]">
							<?php echo esc_html( $card['title'] ); ?>
						</h3>
						<p class="font-figtree text-[14px] text-[#4b5563] text-center leading-[1.5]">
							<?php echo esc_html( $card['description'] ); ?>
						</p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ─── Section 7: Expert Guidance ───────────────────────────────────────── -->
<section class="bg-white py-16 md:py-24 px-4 md:px-8">
	<div
		data-stagger
		class="max-w-[1216px] mx-auto flex flex-col md:flex-row items-center gap-12 md:gap-20"
	>
		<div data-reveal="scale-in" class="relative flex-1 w-full max-w-[568px]">
			<div class="aspect-square rounded-[32px] overflow-hidden shadow-hero">
				<img
					src="<?php echo myhormonz_asset( 'dr-nisha-hiw.png' ); ?>"
					alt="Dr. Nisha Jackson-Woods"
					class="w-full h-full object-cover object-top"
				/>
			</div>
			<div class="absolute -bottom-4 right-0 sm:-right-4 md:-right-6 bg-white border border-[#f3f4f6] rounded-xl md:rounded-2xl px-2.5 py-1.5 sm:px-3 sm:py-2 md:px-4 md:py-3 shadow-hero flex items-center gap-1.5 sm:gap-2 md:gap-3">
				<img src="<?php echo myhormonz_asset( 'icon-research.svg' ); ?>" alt="" class="w-[14px] h-[13px] sm:w-[18px] sm:h-[17px] md:w-[22px] md:h-[21px]" />
				<span class="font-junge font-extrabold text-[12px] sm:text-[14px] md:text-[18px] text-[#1a1a2e] whitespace-nowrap">
					<?php esc_html_e( 'Research Backed', 'myhormonz' ); ?>
				</span>
			</div>
		</div>

		<div data-reveal="fade-up" class="flex-1 flex flex-col gap-8">
			<?php myhormonz_section_label( 'Expert Guidance', 'tracking-[2.4px]' ); ?>

			<h2 class="font-junge font-semibold text-[36px] md:text-[48px] text-[#1a1a2e] leading-[1.2]">
				<?php esc_html_e( "You're Not Alone With Your", 'myhormonz' ); ?>
				<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'Labs', 'myhormonz' ); ?></em><span class="text-[#e91e63]">.</span>
			</h2>

			<div class="flex flex-col gap-6">
				<p class="font-figtree text-[16px] md:text-[18px] text-[#4b5563] leading-[29px]">
					<?php esc_html_e( 'Created by Dr. Nisha Jackson-Woods, Ph.D., a nationally recognized hormone expert with over 35 years of clinical experience, MyHormonz brings science-backed insights directly to your phone.', 'myhormonz' ); ?>
				</p>
				<p class="font-figtree text-[16px] md:text-[18px] text-[#4b5563] leading-[29px]">
					<?php esc_html_e( 'Our mission is to eliminate the guesswork around what hormones do in the human body. We help you work with your healthcare provider to achieve optimal hormonal balance — supporting your brain, body, and long-term vitality.', 'myhormonz' ); ?>
				</p>
			</div>

			<div class="border-t border-[#f3f4f6] pt-4 flex flex-col">
				<span class="font-junge font-semibold text-[24px] text-[#1a1a2e] leading-[32px]">
					Dr. Nisha Jackson-Woods, Ph.D.
				</span>
				<span class="font-figtree font-medium text-[16px] text-[#6b7280] leading-[24px]">
					Founder
				</span>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();

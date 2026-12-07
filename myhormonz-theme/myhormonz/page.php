<?php
/**
 * Standard Page Template (used for Privacy Policy, Terms, Disclaimer, and general pages).
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section
	class="pt-28 md:pt-36 pb-16 md:pb-24 px-4 md:px-8"
	style="background: radial-gradient(ellipse 900px 500px at 70% 10%, rgba(233,30,99,0.06) 0%, rgba(233,30,99,0) 70%), linear-gradient(to bottom, #ffffff 0%, #fffdf9 100%);"
>
	<div class="max-w-[896px] mx-auto">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'flex flex-col gap-8' ); ?>>
				<header class="flex flex-col gap-4 border-b border-[#f3f4f6] pb-8">
					<h1 class="font-junge font-semibold text-[32px] sm:text-[40px] md:text-[52px] text-[#1a1a2e] leading-[1.15]">
						<?php the_title(); ?>
					</h1>
				</header>

				<div class="mh-prose font-figtree text-[16px] md:text-[18px] text-[#4b5563] leading-[1.7] flex flex-col gap-6">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</section>

<?php
get_footer();

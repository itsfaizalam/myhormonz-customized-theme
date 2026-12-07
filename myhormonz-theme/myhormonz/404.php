<?php
/**
 * 404 Not Found Template.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section
	class="min-h-[70vh] flex items-center justify-center px-4 md:px-8 pt-28 pb-20"
	style="background: radial-gradient(ellipse 900px 800px at 70% 30%, rgba(233,30,99,0.06) 0%, rgba(233,30,99,0) 70%), linear-gradient(to bottom, #ffffff 0%, #fffdf9 100%);"
>
	<div class="max-w-[640px] mx-auto text-center flex flex-col items-center gap-6">
		<?php myhormonz_section_label( '404 Error' ); ?>
		<h1 class="font-junge font-semibold text-[40px] md:text-[64px] text-[#1a1a2e] leading-[1.1]">
			<?php esc_html_e( 'Page Not', 'myhormonz' ); ?>
			<em class="font-medium italic text-[#e91e63]"><?php esc_html_e( 'Found', 'myhormonz' ); ?></em>
		</h1>
		<p class="font-figtree text-[18px] text-[#4b5563] leading-[1.5]">
			<?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'myhormonz' ); ?>
		</p>
		<div class="flex flex-wrap items-center justify-center gap-4 pt-2">
			<a
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
				class="mh-btn-hover bg-[#ca1670] text-white font-figtree font-semibold text-[16px] px-8 py-3.5 rounded-full shadow-card no-underline"
			>
				<?php esc_html_e( 'Return Home', 'myhormonz' ); ?>
			</a>
			<button
				type="button"
				data-open-waitlist="404"
				class="mh-btn-hover bg-white text-[#1a1a2e] border border-[#e5e7eb] font-figtree font-semibold text-[16px] px-8 py-3.5 rounded-full cursor-pointer"
			>
				<?php esc_html_e( 'Join Waitlist', 'myhormonz' ); ?>
			</button>
		</div>
	</div>
</section>

<?php
get_footer();

<?php
/**
 * Cookie Consent Banner partial.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! get_theme_mod( 'myhormonz_cookie_enabled', true ) ) {
	return;
}

$cookie_text = get_theme_mod(
	'myhormonz_cookie_text',
	'We use cookies to enhance your browsing experience and analyze site traffic. Rejecting will block third-party embeds (e.g. videos).'
);
?>
<div
	id="mh-cookie-consent"
	class="fixed bottom-0 left-0 right-0 z-[90] px-4 pb-4 sm:px-6 sm:pb-6 hidden"
	role="region"
	aria-label="<?php esc_attr_e( 'Cookie consent', 'myhormonz' ); ?>"
>
	<div class="max-w-[1280px] mx-auto bg-white border border-[#e5e7eb] rounded-3xl p-5 sm:p-6 md:p-8 shadow-[0px_25px_50px_-12px_rgba(229,231,235,0.5)] flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
		<!-- Icon -->
		<div class="flex-shrink-0 w-10 h-10 rounded-full bg-[rgba(233,30,99,0.08)] flex items-center justify-center">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<circle cx="12" cy="12" r="10" stroke="#e91e63" stroke-width="1.5" />
				<circle cx="8" cy="10" r="1.5" fill="#e91e63" />
				<circle cx="14" cy="8" r="1" fill="#e91e63" />
				<circle cx="16" cy="14" r="1.5" fill="#e91e63" />
				<circle cx="10" cy="15" r="1" fill="#e91e63" />
				<circle cx="12" cy="12" r="0.75" fill="#e91e63" />
			</svg>
		</div>

		<!-- Text -->
		<div class="flex-1">
			<p class="font-figtree text-[15px] sm:text-[16px] text-[#1f2937] leading-[1.5]">
				<?php echo esc_html( $cookie_text ); ?>
				<a
					href="<?php echo esc_url( myhormonz_get_page_url( 'privacy-policy' ) ); ?>"
					class="text-[#e91e63] underline underline-offset-2 hover:text-[#b01460] transition-colors"
				>
					<?php esc_html_e( 'Learn more', 'myhormonz' ); ?>
				</a>
			</p>
		</div>

		<!-- Buttons -->
		<div class="flex items-center gap-3 flex-shrink-0 w-full sm:w-auto">
			<button
				type="button"
				id="mh-cookie-reject"
				class="mh-btn-hover flex-1 sm:flex-initial px-5 py-2.5 rounded-full font-figtree font-semibold text-[14px] text-[#6b7280] border border-[#e5e7eb] bg-white hover:bg-[#f9fafb] transition-colors duration-150 cursor-pointer"
			>
				<?php esc_html_e( 'Reject', 'myhormonz' ); ?>
			</button>
			<button
				type="button"
				id="mh-cookie-accept"
				class="mh-btn-hover flex-1 sm:flex-initial px-5 py-2.5 rounded-full font-figtree font-semibold text-[14px] text-white bg-[#e91e63] hover:bg-[#b01460] border-0 transition-colors duration-150 cursor-pointer"
			>
				<?php esc_html_e( 'Accept', 'myhormonz' ); ?>
			</button>
		</div>
	</div>
</div>

<?php
/**
 * Global Waitlist Modal dialog.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div
	id="mh-waitlist-modal"
	class="fixed inset-0 z-[100] hidden items-center justify-center px-4"
	aria-hidden="true"
>
	<!-- Backdrop -->
	<div
		id="mh-waitlist-backdrop"
		class="absolute inset-0 bg-black/50 backdrop-blur-sm transition-opacity duration-200"
		aria-hidden="true"
	></div>

	<!-- Modal card -->
	<div
		id="mh-waitlist-dialog"
		role="dialog"
		aria-modal="true"
		aria-labelledby="waitlist-modal-title"
		class="relative bg-white border border-[#f3f4f6] rounded-3xl p-5 sm:p-6 md:p-8 w-[575px] max-w-full shadow-[0px_25px_50px_-12px_rgba(229,231,235,0.5)] z-10 mh-modal-card"
	>
		<!-- Close button -->
		<button
			type="button"
			id="mh-waitlist-close"
			aria-label="<?php esc_attr_e( 'Close waitlist modal', 'myhormonz' ); ?>"
			class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-full bg-transparent border-0 hover:bg-[#f3f4f6] transition-colors duration-150 z-10 cursor-pointer"
		>
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
				<path d="M1 1L13 13M13 1L1 13" stroke="#6b7280" stroke-width="2" stroke-linecap="round" />
			</svg>
		</button>

		<?php
		myhormonz_render_waitlist_form(
			array(
				'variant'    => 'light',
				'compact'    => false,
				'source'     => 'modal',
				'auto_focus' => true,
			)
		);
		?>
	</div>
</div>

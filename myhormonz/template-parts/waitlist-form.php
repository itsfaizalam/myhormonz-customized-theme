<?php
/**
 * Reusable Waitlist Form partial.
 *
 * Expects $mh_waitlist_args via get_query_var('mh_waitlist_args'):
 * - variant: 'light' | 'dark'
 * - compact: bool
 * - source: string
 * - auto_focus: bool
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = get_query_var( 'mh_waitlist_args', array() );
$args = wp_parse_args(
	$args,
	array(
		'variant'    => 'light',
		'compact'    => false,
		'source'     => 'website',
		'auto_focus' => false,
	)
);

$is_dark      = ( 'dark' === $args['variant'] );
$compact      = (bool) $args['compact'];
$source       = sanitize_text_field( $args['source'] );
$auto_focus   = (bool) $args['auto_focus'];
$heading_text = get_theme_mod( 'myhormonz_waitlist_title', 'Join the Waitlist' );
$social_proof = get_theme_mod( 'myhormonz_waitlist_social_proof', 'Join 2,000+ already on the waitlist' );

$input_classes = $is_dark
	? 'bg-white/10 border border-white/20 text-white placeholder:text-white/40 focus:border-white/40'
	: 'bg-[#f9fafb] border border-[#e5e7eb] text-[#1a1a2e] placeholder:text-[#6b7280] focus:border-primary';

$btn_classes = $is_dark
	? 'bg-[#e91e63] text-white'
	: 'bg-[#ca1670] text-white shadow-[0px_10px_15px_-3px_rgba(233,30,99,0.3),0px_4px_6px_-4px_rgba(233,30,99,0.3)]';
?>
<div
	class="mh-waitlist-widget <?php echo $compact ? '' : 'flex flex-col gap-2'; ?>"
	data-waitlist-widget
	data-variant="<?php echo esc_attr( $args['variant'] ); ?>"
	data-source="<?php echo esc_attr( $source ); ?>"
>
	<?php if ( ! $compact ) : ?>
		<h3
			<?php echo $auto_focus ? 'id="waitlist-modal-title"' : ''; ?>
			class="font-figtree font-semibold text-[20px] <?php echo $is_dark ? 'text-white' : 'text-[#1a1a2e]'; ?>"
		>
			<?php echo esc_html( $heading_text ); ?>
		</h3>
		<p class="font-figtree text-[16px] tracking-[0.5px] <?php echo $is_dark ? 'text-white/70' : 'text-[#6b7280]'; ?>">
			<?php esc_html_e( 'Founding waitlist members get', 'myhormonz' ); ?>
			<span class="font-semibold text-[#e91e63]"><?php esc_html_e( 'their first month free.', 'myhormonz' ); ?></span>
		</p>
	<?php endif; ?>

	<!-- Default / Error / Submitting form state -->
	<form
		data-waitlist-form
		novalidate
		class="flex flex-col sm:flex-row gap-3 <?php echo $compact ? '' : 'pt-4'; ?>"
	>
		<input
			type="email"
			name="email"
			data-waitlist-input
			<?php echo $auto_focus ? 'data-autofocus="true"' : ''; ?>
			placeholder="<?php esc_attr_e( 'Enter email address', 'myhormonz' ); ?>"
			class="w-full sm:flex-1 rounded-full h-[54px] px-5 font-figtree text-[16px] outline-none transition-colors duration-200 <?php echo esc_attr( $input_classes ); ?>"
			required
		/>
		<button
			type="submit"
			data-waitlist-submit
			class="mh-btn-hover font-figtree font-semibold text-[16px] h-[54px] px-6 rounded-full whitespace-nowrap flex items-center justify-center gap-2 border-0 cursor-pointer transition-all duration-200 <?php echo esc_attr( $btn_classes ); ?>"
		>
			<span data-waitlist-btn-label>
				<?php echo esc_html( $is_dark ? __( 'Join Waitlist', 'myhormonz' ) : __( 'Get Early Access', 'myhormonz' ) ); ?>
			</span>
			<span data-waitlist-spinner class="hidden items-center gap-2">
				<svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
					<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
				</svg>
				<span><?php esc_html_e( 'Joining...', 'myhormonz' ); ?></span>
			</span>
		</button>
	</form>

	<!-- Error message -->
	<p
		data-waitlist-error
		role="alert"
		class="hidden font-figtree text-[13px] mt-2 <?php echo $is_dark ? 'text-red-300' : 'text-red-500'; ?>"
	></p>

	<!-- Success state (shown after submit) -->
	<div data-waitlist-success class="hidden items-center gap-3 py-4 mh-scale-pop">
		<div class="w-10 h-10 rounded-full bg-[#10b981] flex items-center justify-center shrink-0">
			<svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
				<path d="M1 7L6.5 12.5L17 1.5" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
			</svg>
		</div>
		<div class="flex flex-col">
			<span
				data-waitlist-success-title
				class="font-figtree font-semibold text-[16px] <?php echo $is_dark ? 'text-white' : 'text-[#1a1a2e]'; ?>"
			>
				<?php esc_html_e( "You're on the list!", 'myhormonz' ); ?>
			</span>
			<span class="font-figtree text-[14px] <?php echo $is_dark ? 'text-white/60' : 'text-[#6b7280]'; ?>">
				<?php esc_html_e( "We'll notify you when we launch.", 'myhormonz' ); ?>
			</span>
		</div>
	</div>

	<?php if ( ! $compact ) : ?>
		<div class="flex items-center gap-4 pt-4">
			<div class="flex -space-x-2">
				<img src="<?php echo myhormonz_asset( 'user-1.png' ); ?>" alt="" class="w-8 h-8 rounded-full border-2 border-white object-cover" />
				<img src="<?php echo myhormonz_asset( 'user-2.png' ); ?>" alt="" class="w-8 h-8 rounded-full border-2 border-white object-cover" />
				<img src="<?php echo myhormonz_asset( 'user-3.png' ); ?>" alt="" class="w-8 h-8 rounded-full border-2 border-white object-cover" />
			</div>
			<span class="font-figtree font-medium text-[14px] <?php echo $is_dark ? 'text-white/70' : 'text-[#4b5563]'; ?>">
				<?php echo esc_html( $social_proof ); ?>
			</span>
		</div>
	<?php endif; ?>
</div>

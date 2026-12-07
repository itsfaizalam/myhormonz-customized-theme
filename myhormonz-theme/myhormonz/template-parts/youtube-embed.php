<?php
/**
 * Cookie-gated YouTube Embed partial.
 *
 * Shows the cookie consent placeholder until the user accepts cookies,
 * matching https://mh-website-black.vercel.app/.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = get_query_var( 'mh_youtube_args', array() );
$args = wp_parse_args(
	$args,
	array(
		'video_id' => 'ag4fqJR9Xrc',
		'title'    => 'Dr. Nisha Jackson-Woods video',
		'class'    => 'aspect-video',
	)
);

$video_id = sanitize_text_field( $args['video_id'] );
$title    = sanitize_text_field( $args['title'] );
$extra    = sanitize_text_field( $args['class'] );
?>
<div
	class="w-full h-full <?php echo esc_attr( $extra ); ?>"
	data-yt-embed
	data-video-id="<?php echo esc_attr( $video_id ); ?>"
	data-video-title="<?php echo esc_attr( $title ); ?>"
>
	<!-- Cookie gate placeholder (swapped for iframe when consent === 'accepted') -->
	<div
		data-yt-placeholder
		class="w-full h-full bg-[#fde9f3] flex flex-col items-center justify-center gap-4 p-6 <?php echo esc_attr( $extra ); ?>"
	>
		<div class="w-14 h-14 rounded-full bg-white border border-[rgba(233,30,99,0.15)] flex items-center justify-center shadow-sm">
			<svg width="28" height="28" viewBox="0 0 24 24" fill="none" aria-hidden="true">
				<circle cx="12" cy="12" r="10" stroke="#e91e63" stroke-width="1.5"></circle>
				<circle cx="8" cy="10" r="1.5" fill="#e91e63"></circle>
				<circle cx="14" cy="8" r="1" fill="#e91e63"></circle>
				<circle cx="16" cy="14" r="1.5" fill="#e91e63"></circle>
				<circle cx="10" cy="15" r="1" fill="#e91e63"></circle>
				<circle cx="12" cy="12" r="0.75" fill="#e91e63"></circle>
			</svg>
		</div>
		<div class="text-center max-w-[280px]">
			<p class="font-figtree font-semibold text-[15px] text-[#1a1a2e] mb-1">
				<?php esc_html_e( 'Video blocked', 'myhormonz' ); ?>
			</p>
			<p class="font-figtree text-[13px] text-[#6b7280] leading-[1.5]">
				<?php esc_html_e( 'This video is hosted by YouTube which uses cookies. Accept cookies to watch it here.', 'myhormonz' ); ?>
			</p>
		</div>
		<button
			type="button"
			data-yt-accept
			class="mh-btn-hover px-5 py-2.5 rounded-full font-figtree font-semibold text-[13px] text-white bg-[#e91e63] hover:bg-[#b01460] border-0 transition-colors duration-150 cursor-pointer"
		>
			<?php esc_html_e( 'Accept cookies & watch', 'myhormonz' ); ?>
		</button>
		<a
			href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . rawurlencode( $video_id ) ); ?>"
			target="_blank"
			rel="noopener noreferrer"
			class="font-figtree text-[12px] text-[#6b7280] underline underline-offset-2 hover:text-[#e91e63] transition-colors"
		>
			<?php esc_html_e( 'Or watch on YouTube ↗', 'myhormonz' ); ?>
		</a>
	</div>

	<!-- Live iframe (hidden until consent === 'accepted') -->
	<iframe
		data-yt-iframe
		class="hidden w-full h-full <?php echo esc_attr( $extra ); ?>"
		data-src="<?php echo esc_url( 'https://www.youtube.com/embed/' . rawurlencode( $video_id ) ); ?>"
		title="<?php echo esc_attr( $title ); ?>"
		frameborder="0"
		allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
		allowfullscreen
	></iframe>
</div>

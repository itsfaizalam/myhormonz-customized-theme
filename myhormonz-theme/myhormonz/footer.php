<?php
/**
 * The template for displaying the footer.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tagline       = get_theme_mod( 'myhormonz_footer_tagline', 'Empowering you with the science of yourself.' );
$instagram_url = get_theme_mod( 'myhormonz_instagram_url', 'https://www.instagram.com/myhormonz/?utm_source=ig_web_button_share_sheet' );
$youtube_url   = get_theme_mod( 'myhormonz_youtube_channel_url', 'https://www.youtube.com/@NishaJackson-mf5yu' );
$copyright     = get_theme_mod( 'myhormonz_footer_copyright', '© 2026 MyHormonz. All rights reserved.' );
$disclaimer    = get_theme_mod( 'myhormonz_footer_disclaimer', 'Disclaimer: Content is for educational purposes only and does not constitute medical advice.' );
?>
	</main>

	<footer class="bg-[#fafafa] border-t border-[#e5e7eb] pt-12 md:pt-16 pb-8">
		<div class="max-w-[1280px] mx-auto px-4 md:px-8">
			<div
				data-stagger
				class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 pb-8 md:pb-12"
			>
				<!-- Brand -->
				<div data-reveal="fade-up" class="col-span-2 md:col-span-1 flex flex-col gap-4">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-1.5 no-underline">
						<img src="<?php echo myhormonz_asset( 'logo-icon.png' ); ?>" alt="MyHormonz" class="h-[30px] w-auto" />
						<span class="font-junge text-[21px] text-[#1f2937]">
							<?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'MyHormonz' ); ?>
						</span>
					</a>
					<p class="font-figtree text-[14px] text-[#6b7280] leading-[20px]">
						<?php echo esc_html( $tagline ); ?>
					</p>
				</div>

				<!-- Discover -->
				<div data-reveal="fade-up" class="flex flex-col gap-4">
					<h5 class="font-figtree font-bold text-[16px] text-[#1f2937] leading-[24px]">
						<?php esc_html_e( 'Discover', 'myhormonz' ); ?>
					</h5>
					<?php
					if ( has_nav_menu( 'footer_discover' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_discover',
								'container'      => false,
								'menu_class'     => 'mh-footer-menu flex flex-col gap-2 list-none m-0 p-0',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					} else {
						?>
						<ul class="flex flex-col gap-2 list-none m-0 p-0">
							<li>
								<a
									href="<?php echo esc_url( myhormonz_get_page_url( 'how-it-works' ) ); ?>"
									class="font-figtree text-[14px] text-[#6b7280] hover:text-primary transition-colors duration-200 leading-[20px] no-underline"
								>
									<?php esc_html_e( 'MyHormonz App', 'myhormonz' ); ?>
								</a>
							</li>
						</ul>
						<?php
					}
					?>
				</div>

				<!-- Connect -->
				<div data-reveal="fade-up" class="flex flex-col gap-4">
					<h5 class="font-figtree font-bold text-[16px] text-[#1f2937] leading-[24px]">
						<?php esc_html_e( 'Connect', 'myhormonz' ); ?>
					</h5>
					<div class="flex items-center gap-2">
						<a
							href="<?php echo esc_url( $instagram_url ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'MyHormonz on Instagram', 'myhormonz' ); ?>"
							class="mh-social-icon relative w-8 h-8 rounded-lg overflow-hidden cursor-pointer block"
							style="background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);"
						>
							<img src="<?php echo myhormonz_asset( 'icon-instagram.svg' ); ?>" alt="Instagram" class="absolute inset-[18.75%] w-[62.5%] h-[62.5%]" />
						</a>
						<a
							href="<?php echo esc_url( $youtube_url ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							aria-label="<?php esc_attr_e( 'Dr. Nisha Jackson-Woods on YouTube', 'myhormonz' ); ?>"
							class="mh-social-icon relative w-8 h-8 rounded-lg overflow-hidden cursor-pointer bg-[#FF0000] flex items-center justify-center"
						>
							<img src="<?php echo myhormonz_asset( 'icon-youtube.svg' ); ?>" alt="YouTube" class="w-[55%] h-[55%] ml-[2px]" />
						</a>
					</div>
				</div>

				<!-- Legal -->
				<div data-reveal="fade-up" class="col-span-2 md:col-span-1 flex flex-col gap-4">
					<h5 class="font-figtree font-bold text-[16px] text-[#1f2937] leading-[24px]">
						<?php esc_html_e( 'Legal', 'myhormonz' ); ?>
					</h5>
					<?php
					if ( has_nav_menu( 'footer_legal' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer_legal',
								'container'      => false,
								'menu_class'     => 'mh-footer-menu flex flex-col gap-2 list-none m-0 p-0',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
					} else {
						?>
						<ul class="flex flex-col gap-2 list-none m-0 p-0">
							<li>
								<a
									href="<?php echo esc_url( myhormonz_get_page_url( 'privacy-policy' ) ); ?>"
									class="font-figtree text-[14px] text-[#6b7280] hover:text-primary transition-colors duration-200 leading-[20px] no-underline"
								>
									<?php esc_html_e( 'Privacy Policy', 'myhormonz' ); ?>
								</a>
							</li>
						</ul>
						<?php
					}
					?>
				</div>
			</div>

			<!-- Bottom bar -->
			<div class="border-t border-[#e5e7eb] pt-6 md:pt-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-0">
				<span class="font-figtree text-[12px] text-[#6b7280] leading-[16px]">
					<?php echo esc_html( $copyright ); ?>
				</span>
				<span class="font-figtree text-[12px] text-[#6b7280] leading-[16px] md:text-right max-w-md">
					<?php echo esc_html( $disclaimer ); ?>
				</span>
			</div>
		</div>
	</footer>

	<?php get_template_part( 'template-parts/waitlist-modal' ); ?>
	<?php get_template_part( 'template-parts/cookie-consent' ); ?>
</div>

<?php wp_footer(); ?>
</body>
</html>

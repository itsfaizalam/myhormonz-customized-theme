<?php
/**
 * The header for the MyHormonz theme.
 *
 * @package myhormonz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$how_it_works_url = myhormonz_get_page_url( 'how-it-works' );
$about_url        = myhormonz_get_page_url( 'about' );
$is_how_it_works  = myhormonz_is_page_slug( 'how-it-works' );
$is_about         = myhormonz_is_page_slug( 'about' );
$cta_label        = get_theme_mod( 'myhormonz_nav_cta_text', 'Join Waitlist' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" href="<?php echo myhormonz_asset( 'icon.png' ); ?>" type="image/png" sizes="512x512" />
	<link rel="apple-touch-icon" href="<?php echo myhormonz_asset( 'apple-icon.png' ); ?>" type="image/png" sizes="180x180" />
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-[#1f2937] antialiased' ); ?>>
<?php wp_body_open(); ?>

<div class="min-h-screen bg-white overflow-x-hidden">
	<nav
		id="mh-navbar"
		class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md border-b border-[#f3f4f6] px-4 md:px-8 lg:px-20 transition-all duration-200"
		style="background-color: rgba(255,255,255,0.8);"
		aria-label="<?php esc_attr_e( 'Primary Navigation', 'myhormonz' ); ?>"
	>
		<div class="max-w-[1280px] mx-auto h-16 md:h-20 flex items-center justify-between">
			<!-- Logo -->
			<div class="mh-nav-logo">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 no-underline">
					<?php if ( has_custom_logo() ) : ?>
						<?php
						$custom_logo_id = get_theme_mod( 'custom_logo' );
						$logo_src       = wp_get_attachment_image_url( $custom_logo_id, 'full' );
						?>
						<img src="<?php echo esc_url( $logo_src ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="h-8 md:h-10 w-auto" />
					<?php else : ?>
						<img src="<?php echo myhormonz_asset( 'logo-icon.png' ); ?>" alt="MyHormonz" class="h-8 md:h-10 w-auto" />
					<?php endif; ?>
					<span class="font-junge text-[22px] md:text-[28px] text-[#1f2937] leading-none whitespace-nowrap">
						<?php echo esc_html( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'MyHormonz' ); ?>
					</span>
				</a>
			</div>

			<!-- Nav links + CTA – desktop -->
			<div class="hidden md:flex items-center gap-10 mh-nav-links">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'mh-primary-menu flex items-center gap-10 list-none m-0 p-0',
							'depth'          => 2,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<a
						href="<?php echo esc_url( $how_it_works_url ); ?>"
						class="font-figtree text-[16px] transition-colors duration-200 no-underline <?php echo $is_how_it_works ? 'text-primary font-medium' : 'text-[#1f2937] hover:text-primary'; ?>"
					>
						<?php esc_html_e( 'How it works', 'myhormonz' ); ?>
					</a>
					<a
						href="<?php echo esc_url( $about_url ); ?>"
						class="font-figtree text-[16px] transition-colors duration-200 no-underline <?php echo $is_about ? 'text-primary font-medium' : 'text-[#1f2937] hover:text-primary'; ?>"
					>
						<?php esc_html_e( 'About Nisha', 'myhormonz' ); ?>
					</a>
					<?php
				}
				?>
				<button
					type="button"
					data-open-waitlist="navbar-desktop"
					class="mh-btn-hover bg-primary text-white font-figtree font-semibold text-[14px] px-6 py-2.5 rounded-full shadow-card transition-shadow duration-200 cursor-pointer border-0"
				>
					<?php echo esc_html( $cta_label ); ?>
				</button>
			</div>

			<!-- Hamburger – mobile -->
			<button
				type="button"
				id="mh-mobile-toggle"
				class="md:hidden flex flex-col justify-center items-center w-10 h-10 gap-1.5 bg-transparent border-0 cursor-pointer"
				aria-label="<?php esc_attr_e( 'Toggle menu', 'myhormonz' ); ?>"
				aria-expanded="false"
				aria-controls="mh-mobile-menu"
			>
				<span class="mh-bar mh-bar-top block w-6 h-0.5 bg-[#1f2937] rounded-full origin-center transition-transform duration-200"></span>
				<span class="mh-bar mh-bar-mid block w-6 h-0.5 bg-[#1f2937] rounded-full transition-opacity duration-200"></span>
				<span class="mh-bar mh-bar-bot block w-6 h-0.5 bg-[#1f2937] rounded-full origin-center transition-transform duration-200"></span>
			</button>
		</div>

		<!-- Mobile menu -->
		<div
			id="mh-mobile-menu"
			class="md:hidden hidden overflow-hidden bg-white/95 backdrop-blur-md border-t border-[#f3f4f6]"
		>
			<div class="flex flex-col gap-4 px-4 py-6">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location'   => 'primary',
							'container'        => false,
							'menu_class'       => 'mh-mobile-menu-list flex flex-col gap-4 list-none m-0 p-0',
							'depth'            => 2,
							'fallback_cb'      => false,
							'myhormonz_mobile' => true,
						)
					);
				} else {
					?>
					<a
						href="<?php echo esc_url( $how_it_works_url ); ?>"
						class="font-figtree text-[18px] transition-colors no-underline <?php echo $is_how_it_works ? 'text-primary font-medium' : 'text-[#1f2937] hover:text-primary'; ?>"
					>
						<?php esc_html_e( 'How it works', 'myhormonz' ); ?>
					</a>
					<a
						href="<?php echo esc_url( $about_url ); ?>"
						class="font-figtree text-[18px] transition-colors no-underline <?php echo $is_about ? 'text-primary font-medium' : 'text-[#1f2937] hover:text-primary'; ?>"
					>
						<?php esc_html_e( 'About Nisha', 'myhormonz' ); ?>
					</a>
					<?php
				}
				?>
				<button
					type="button"
					data-open-waitlist="navbar-mobile"
					class="self-start bg-primary text-white font-figtree font-semibold text-[14px] px-6 py-2 rounded-full shadow-card mt-2 border-0 cursor-pointer"
				>
					<?php echo esc_html( $cta_label ); ?>
				</button>
			</div>
		</div>
	</nav>

	<main id="primary">

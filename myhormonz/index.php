<?php
/**
 * Main Index / Blog Archive Fallback Template.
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
	<div class="max-w-[1280px] mx-auto flex flex-col gap-12">
		<header class="flex flex-col gap-4 max-w-[768px]">
			<?php myhormonz_section_label( 'MyHormonz Journal' ); ?>
			<h1 class="font-junge font-semibold text-[36px] md:text-[52px] text-[#1a1a2e] leading-[1.15]">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} elseif ( is_archive() ) {
					the_archive_title();
				} elseif ( is_search() ) {
					printf( esc_html__( 'Search Results for: %s', 'myhormonz' ), esc_html( get_search_query() ) );
				} else {
					esc_html_e( 'Latest Articles', 'myhormonz' );
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-[#f9fafb] border border-[#f3f4f6] rounded-3xl p-6 md:p-8 flex flex-col gap-4 justify-between' ); ?>>
						<div class="flex flex-col gap-4">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="block rounded-2xl overflow-hidden aspect-video">
									<?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
								</a>
							<?php endif; ?>
							<span class="font-figtree text-[12px] font-bold text-[#e91e63] uppercase tracking-[1.2px]">
								<?php echo esc_html( get_the_date() ); ?>
							</span>
							<h2 class="font-junge font-semibold text-[22px] text-[#1a1a2e] leading-[1.3]">
								<a href="<?php the_permalink(); ?>" class="text-[#1a1a2e] hover:text-primary no-underline transition-colors">
									<?php the_title(); ?>
								</a>
							</h2>
							<div class="font-figtree text-[15px] text-[#4b5563] leading-[1.6]">
								<?php the_excerpt(); ?>
							</div>
						</div>
						<a href="<?php the_permalink(); ?>" class="font-figtree font-semibold text-[14px] text-primary hover:text-primary-dark no-underline inline-flex items-center gap-1 pt-2">
							<?php esc_html_e( 'Read more', 'myhormonz' ); ?> &rarr;
						</a>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<div class="pt-4">
				<?php the_posts_pagination(); ?>
			</div>
		<?php else : ?>
			<div class="bg-[#f9fafb] rounded-3xl p-8 md:p-12 text-center max-w-[640px] mx-auto flex flex-col gap-4 items-center">
				<h2 class="font-junge font-semibold text-[28px] text-[#1a1a2e]">
					<?php esc_html_e( 'Nothing found here', 'myhormonz' ); ?>
				</h2>
				<p class="font-figtree text-[16px] text-[#4b5563]">
					<?php esc_html_e( 'It seems we cannot find what you are looking for.', 'myhormonz' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="bg-primary text-white font-figtree font-semibold text-[14px] px-6 py-2.5 rounded-full no-underline">
					<?php esc_html_e( 'Back to Home', 'myhormonz' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();

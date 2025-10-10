<?php
/**
 * The template for displaying single posts and pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

get_header();
?>

<main id="site-content">

	<?php
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			?>

			<!-- Main Layout: 3 columns -->
			<div class="singular-layout" style="display: flex; gap: 20px; max-width: 1200px; margin: 0 auto; padding: 20px 0;">
				
				<!-- Categories Section (Left Sidebar) -->
				<aside class="categories-sidebar" style="flex: 0 0 200px;">
					<div class="categories-widget">
						<h3><?php _e('Categories', 'twentytwenty'); ?></h3>
						<ul>
							<?php
							wp_list_categories( array(
								'title_li' => '',
								'show_count' => true,
							) );
							?>
						</ul>
					</div>
				</aside>

				<!-- Detail Section (Middle - Main Content) -->
				<article class="detail-content" style="flex: 1;">
					<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
				</article>

				<!-- Recent Posts Section (Right Sidebar) -->
				<aside class="recent-posts-sidebar" style="flex: 0 0 200px;">
					<div class="recent-posts-widget">
						<h3><?php _e('Recent Posts', 'twentytwenty'); ?></h3>
						<ul>
							<?php
							$recent_posts = wp_get_recent_posts( array(
								'numberposts' => 10,
								'post_status' => 'publish'
							) );
							
							foreach( $recent_posts as $post_item ) {
								echo '<li>';
								echo '<a href="' . get_permalink( $post_item['ID'] ) . '">';
								echo $post_item['post_title'];
								echo '</a>';
								echo '</li>';
							}
							wp_reset_query();
							?>
						</ul>
					</div>
				</aside>

			</div><!-- .singular-layout -->

			<!-- Prev - Next Post Section -->
			<div class="post-navigation" style="max-width: 1200px; margin: 20px auto; padding: 20px; border: 1px solid #ddd;">
				<div style="display: flex; justify-content: space-between;">
					<div class="nav-previous">
						<?php
						$prev_post = get_previous_post();
						if ( $prev_post ) {
							echo '<a href="' . get_permalink( $prev_post->ID ) . '">&laquo; ' . get_the_title( $prev_post->ID ) . '</a>';
						}
						?>
					</div>
					<div class="nav-next">
						<?php
						$next_post = get_next_post();
						if ( $next_post ) {
							echo '<a href="' . get_permalink( $next_post->ID ) . '">' . get_the_title( $next_post->ID ) . ' &raquo;</a>';
						}
						?>
					</div>
				</div>
			</div><!-- .post-navigation -->

			<!-- Comments Section -->
			<div class="comments-section" style="max-width: 1200px; margin: 20px auto; padding: 20px; border: 1px solid #ddd;">
				<?php
				// Nếu comments được mở hoặc có comments, hiển thị comments template
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div><!-- .comments-section -->

			<?php
		}
	}
	?>

</main><!-- #site-content -->

<?php get_template_part( 'template-parts/footer-menus-widgets' ); ?>

<?php get_footer(); ?>

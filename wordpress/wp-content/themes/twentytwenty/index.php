<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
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
	// Khởi tạo biến
	$archive_title    = '';
	$archive_subtitle = '';
	
	// Xử lý tiêu đề tìm kiếm
	if ( is_search() ) {
		global $wp_query;
		$archive_title = sprintf(
			'%1$s %2$s',
			'<span class="color-accent">' . __( 'Search:', 'twentytwenty' ) . '</span>',
			'&ldquo;' . get_search_query() . '&rdquo;'
		);

		if ( $wp_query->found_posts ) {
			$archive_subtitle = sprintf(
				_n(
					'We found %s result for your search.',
					'We found %s results for your search.',
					$wp_query->found_posts,
					'twentytwenty'
				),
				number_format_i18n( $wp_query->found_posts )
			);
		} else {
			$archive_subtitle = __( 'We could not find any results for your search. You can give it another try through the search form below.', 'twentytwenty' );
		}
	} elseif ( is_archive() && ! have_posts() ) {
		$archive_title = __( 'Nothing Found', 'twentytwenty' );
	} elseif ( ! is_home() ) {
		$archive_title    = get_the_archive_title();
		$archive_subtitle = get_the_archive_description();
	}

	// Hiển thị header tìm kiếm nếu có
	if ( $archive_title || $archive_subtitle ) {
		?>
		<header class="archive-header has-text-align-center header-footer-group" style="padding: 40px 20px; background: #fff;">
			<div class="archive-header-inner section-inner medium">
				<?php if ( $archive_title ) { ?>
					<h1 class="archive-title" style="margin-bottom: 20px;"><?php echo wp_kses_post( $archive_title ); ?></h1>
				<?php } ?>

				<?php if ( $archive_subtitle ) { ?>
					<div class="archive-subtitle section-inner thin max-percentage intro-text" style="color: #666; margin-bottom: 30px;"><?php echo wp_kses_post( wpautop( $archive_subtitle ) ); ?></div>
				<?php } ?>

				<?php 
				// Hiển thị form tìm kiếm nếu không có kết quả
				if ( is_search() && ! have_posts() ) { 
					?>
					<div class="search-form-wrapper" style="max-width: 600px; margin: 0 auto; background: #f5f5f5; padding: 40px 30px; border-radius: 5px;">
						<?php get_search_form(); ?>
					</div>
					<?php
				}
				?>
			</div><!-- .archive-header-inner -->
		</header><!-- .archive-header -->
		<?php
	}
	?>

	<div class="main-layout" style="display: flex; gap: 20px; max-width: 1200px; margin: 0 auto; padding: 20px 0;">

		<!-- Archive Section (Left Sidebar) -->
		<aside class="archive-area" style="flex: 0 0 200px;">
			<div class="archive-widget">
				<h3><?php _e('Archive', 'twentytwenty'); ?></h3>
				<!-- Widget lưu trữ theo tháng/năm -->
				<?php wp_get_archives( array( 'type' => 'monthly', 'limit' => 12 ) ); ?>
	</div>
		</aside>

		<!-- Content Section (Middle) -->
		<div class="content-area" style="flex: 1;">
			<div class="post-row">
				<?php
				if ( have_posts() ) {
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/content', get_post_type() );
					}
				}
				?>
			</div>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		</div><!-- .content-area -->

		<!-- Comments Section (Right Sidebar) -->
		<aside class="comments-area" style="flex: 0 0 200px;">
			<div class="comments-widget">
				<h3><?php _e('Recent Comments', 'twentytwenty'); ?></h3>
				<?php
				// Hiển thị bình luận gần đây
				$recent_comments = get_comments( array(
					'number' => 6,
					'status' => 'approve'
				) );

				if ( $recent_comments ) {
					echo '<ul class="recent-comments-list">';
					foreach ( $recent_comments as $comment ) {
						echo '<li>';
						echo '<a href="' . get_comment_link( $comment ) . '">';
						echo get_avatar( $comment, 32 );
						echo '<span>' . get_comment_author( $comment ) . '</span>';
						echo '</a>';
						echo '</li>';
					}
					echo '</ul>';
				}
				?>
			</div>
		</aside>

	</div><!-- .main-layout -->
</main><!-- #site-content -->

<?php get_template_part( 'template-parts/footer-menus-widgets' ); ?>
<?php get_footer(); ?>
</main><!-- #site-content -->

<?php get_template_part( 'template-parts/footer-menus-widgets' ); ?>
<?php get_footer(); ?>
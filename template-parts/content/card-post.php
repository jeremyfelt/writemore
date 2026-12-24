<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package writemore
 */

use Writemore\Output;
use Writemore\Weeknotes;

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<header>
		<?php
		if ( is_singular() ) {
			the_title( '<h1 class="p-name">', '</h1>' );
		} else {
			the_title( '<h1><a href="' . get_the_permalink() . '" class="p-name">', '</a></h1>' );
		}

		the_post_thumbnail();
		?>
	</header>

	<?php if ( ! is_singular( 'post' ) ) : ?>
		<?php Output\published(); ?>
	<?php else : ?>
		<?php Output\published( 'full' ); ?>
		<?php Weeknotes\week_nav(); ?>
	<?php endif; ?>

	<div class="entry-content e-content">
		<?php
		if ( ! is_singular( 'post' ) ) {
			Output\excerpt();
		} else {
			the_content();
		}
		?>
	</div>

<?php if ( is_singular( 'post' ) ) : ?>
	<footer class="entry-footer">
		<?php
		Output\published();

		if ( has_tag( 'weeknotes' ) ) {
			?>
			<section class="other-weeks">
				<?php Output\this_week_in(); ?>
			</section>
			<?php
		}

		get_template_part( 'template-parts/author-bio' );
		?>
	</footer>
	<?php
	// If comments are open or there is at least one comment, load up the comment template.
	if ( comments_open() || get_comments_number() ) {
		comments_template(); // Outputs its own <section>.
	}
	?>
<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->

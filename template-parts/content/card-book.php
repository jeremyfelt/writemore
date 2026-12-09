<?php
/**
 * Template part for displaying a book from the Books plugin.
 *
 * The plugin adds a book's record and timeline to its content, so a single
 * book prints its title and content. In search results, a book prints its
 * title and excerpt, which the plugin fills with the book's status.
 *
 * The article skips post_class(): the timeline's entries are the h-entry
 * items, and the book is not one.
 *
 * @package writemore
 */

?>
<article id="post-<?php the_ID(); ?>" class="type-book">

	<header>
		<?php
		if ( is_singular() ) {
			the_title( '<h1>', '</h1>' );
		} else {
			the_title( '<h1><a href="' . esc_url( get_the_permalink() ) . '">', '</a></h1>' );
		}
		?>
	</header>

	<div class="entry-content">
		<?php
		if ( is_singular() ) {
			the_content();
		} else {
			the_excerpt();
		}
		?>
	</div>

	<?php if ( is_singular() ) : ?>
	<footer class="entry-footer">
		<?php get_template_part( 'template-parts/author-bio' ); ?>
	</footer>
	<?php endif; ?>

</article><!-- #post-<?php the_ID(); ?> -->

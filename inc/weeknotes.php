<?php
/**
 * Weekly notes: a heading for each day and a mark between thoughts.
 *
 * A note is written as plain paragraphs, with a day's name in bold and a mark alone on
 * its own line between thoughts. Feeds, the REST API and anything else that reads the
 * post get exactly that. Only the note's own page on this site gets what is added here.
 *
 * @package writemore
 */

namespace Writemore\Weeknotes;

use Writemore\Output;

/**
 * The tag that makes a post a weekly note.
 */
const TAG = 'weeknotes';

/**
 * Characters that separate two thoughts when they are alone in a paragraph.
 *
 * All of them are drawn as ⁂, by the hr styles in style.css. Notes from before
 * December 2026 use ✑. Add it here to have them match.
 */
const SEPARATORS = array( '⁂', '§' );

/**
 * Bold paragraphs that become headings.
 */
const DAYS     = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );
const SECTIONS = array( 'Postscript' );

// Run before do_blocks(), at 9, while a paragraph inside a quote is still easy to tell from one on its own.
add_filter( 'the_content', __NAMESPACE__ . '\add_sections', 8 );

/**
 * Determine if a post is a weekly note.
 *
 * @param \WP_Post|null $post The post. Defaults to the current post.
 * @return bool True if the post is a weekly note.
 */
function is_weeknote( ?\WP_Post $post = null ): bool {
	return 'post' === get_post_type( $post ) && has_tag( TAG, $post );
}

/**
 * Wrap each day of a weekly note in a section with a heading.
 *
 * @param string $content The post content, before its blocks are rendered.
 * @return string The content to render.
 */
function add_sections( string $content ): string {
	if ( is_feed() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! is_weeknote() ) {
		return $content;
	}

	$blocks   = get_blocks( $content );
	$sections = get_sections( $blocks );
	$html     = array();
	$is_open  = false;
	$changed  = false;

	foreach ( $blocks as $index => $block ) {
		if ( isset( $sections[ $index ] ) ) {
			$html[]  = ( $is_open ? '</div></section>' : '' ) . get_section_start( $sections[ $index ] );
			$is_open = true;
		} elseif ( is_separator( $block ) ) {
			// A heading already marks the change of day, so a separator right above one is dropped.
			$html[]  = isset( $sections[ $index + 1 ] ) ? '' : '<hr>';
			$changed = true;
		} else {
			$html[] = serialize_block( $block );
		}
	}

	// Leave a note with nothing to change exactly as it was written.
	if ( ! $is_open && ! $changed ) {
		return $content;
	}

	return implode( "\n\n", $html ) . ( $is_open ? '</div></section>' : '' );
}

/**
 * Display links to each day in a weekly note, with that evening's moon.
 *
 * @return void
 */
function week_nav(): void {
	if ( ! is_weeknote() || post_password_required() ) {
		return;
	}

	$days = array_filter( get_sections( get_blocks( get_post()->post_content ) ), fn( $section ) => null !== $section['date'] );

	if ( 2 > count( $days ) ) {
		return;
	}

	?>
	<nav class="week-nav" aria-label="Days in this note">
		<?php foreach ( $days as $day ) : ?>
			<a href="#<?php echo esc_attr( $day['id'] ); ?>" aria-label="<?php echo esc_attr( $day['date']->format( 'l, M j' ) ); ?>"><?php echo get_moon( $day['date'] ); ?><?php echo esc_html( substr( $day['name'], 0, 3 ) ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}

/**
 * Parse content into blocks, without the white space between them.
 *
 * @param string $content The post content.
 * @return array[] A list of parsed blocks.
 */
function get_blocks( string $content ): array {
	return array_values(
		array_filter(
			parse_blocks( $content ),
			fn( $block ) => null !== $block['blockName'] || '' !== trim( $block['innerHTML'] )
		)
	);
}

/**
 * Find the blocks that start a section, and work out the date of each day.
 *
 * Notes are written in order, so the last day named is the most recent one with that
 * name when the note was published, and each day before it is the most recent one
 * before the day that follows.
 *
 * @param array[] $blocks A list of parsed blocks.
 * @return array[] The name, ID and date of each section, by the index of its block.
 */
function get_sections( array $blocks ): array {
	$sections = array();
	$ids      = array();

	foreach ( $blocks as $index => $block ) {
		$name = get_section_name( $block );

		if ( '' === $name ) {
			continue;
		}

		$id         = sanitize_title( $name );
		$ids[ $id ] = ( $ids[ $id ] ?? 0 ) + 1;

		$sections[ $index ] = array(
			'name' => $name,
			'id'   => 1 === $ids[ $id ] ? $id : $id . '-' . $ids[ $id ],
			'date' => null,
		);
	}

	$date    = get_post_datetime();
	$is_last = true;

	foreach ( array_reverse( array_keys( $sections ) ) as $index ) {
		$name = $sections[ $index ]['name'];

		if ( ! $date || ! in_array( $name, DAYS, true ) ) {
			continue;
		}

		if ( ! $is_last || $name !== $date->format( 'l' ) ) {
			$date = $date->modify( 'last ' . $name );
		}

		$sections[ $index ]['date'] = $date;
		$is_last                    = false;
	}

	return $sections;
}

/**
 * Get the name of the section that a block starts.
 *
 * @param array $block A parsed block.
 * @return string The name, or an empty string if the block does not start a section.
 */
function get_section_name( array $block ): string {
	if (
		'core/paragraph' !== $block['blockName']
		|| ! preg_match( '#^\s*<p[^>]*>\s*<strong>([^<]+)</strong>\s*</p>\s*$#', get_html( $block ), $matches )
	) {
		return '';
	}

	$name = trim( $matches[1] );

	return in_array( $name, array_merge( DAYS, SECTIONS ), true ) ? $name : '';
}

/**
 * Determine if a block only separates two thoughts.
 *
 * @param array $block A parsed block.
 * @return bool True if the block is a separator.
 */
function is_separator( array $block ): bool {
	if ( 'core/separator' === $block['blockName'] ) {
		return true;
	}

	return 'core/paragraph' === $block['blockName'] && in_array( trim( wp_strip_all_tags( get_html( $block ) ) ), SEPARATORS, true );
}

/**
 * Get the HTML of a block with its non-breaking spaces made plain.
 *
 * Typing can leave one after a day or a separator, where neither trim() nor \s matches it.
 *
 * @param array $block A parsed block.
 * @return string The HTML, to compare and not to display.
 */
function get_html( array $block ): string {
	return str_replace( array( '&nbsp;', "\u{00A0}" ), ' ', $block['innerHTML'] );
}

/**
 * Get the opening markup of a section.
 *
 * @param array $section The section's name, ID and date.
 * @return string HTML that is closed with </div></section>.
 */
function get_section_start( array $section ): string {
	$date = '';

	if ( null !== $section['date'] ) {
		$date = sprintf(
			' <time datetime="%s">%s</time> %s',
			esc_attr( $section['date']->format( 'Y-m-d' ) ),
			esc_html( $section['date']->format( 'M j' ) ),
			get_moon( $section['date'] )
		);
	}

	return sprintf(
		'<section class="note-section"><h2 id="%s"><span>%s</span>%s</h2><div class="note-section-content">',
		esc_attr( $section['id'] ),
		esc_html( $section['name'] ),
		$date
	);
}

/**
 * Draw the moon as it was at 8pm on a day.
 *
 * The size is for reader modes and anywhere else that drops the theme's CSS.
 *
 * @param \DateTimeImmutable $date The day.
 * @return string An SVG image.
 */
function get_moon( \DateTimeImmutable $date ): string {
	$age   = Output\moon_age( $date->setTime( 20, 0 )->getTimestamp() ) / Output\LUNAR_MONTH; // 0 is new, 0.5 is full.
	$cos   = cos( 2 * M_PI * $age );
	$limb  = $age < 0.5 ? 1 : 0; // A waxing moon is lit from the right.
	$curve = $cos < 0 ? $limb : 1 - $limb;

	return sprintf(
		'<svg class="moon" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2A10 10 0 0 %d 12 22A%s 10 0 0 %d 12 2Z"/></svg>',
		$limb,
		round( 10 * abs( $cos ), 2 ),
		$curve
	);
}

# writemore

This is a WordPress theme.

## Views

* `/blog/` - Standard posts archive, uses `home.php`.
* `/2022/01/` - Date based archive, uses `archive.php`.
* `/2023/01/01/post-title` - Single post, uses `singular.php`.
* `/notes/abcdefghijklmnop` - Single note, uses `singular.php`.
* `/likes/a1b2c3d4e5f6g7h8i9j0` - Single like, uses `singular.php`.
* `/about/` - Page, uses `singular.php`.
* `/notes/` - Note archives, uses `archive.php`.
* `/likes/` - Like archives, uses `archive.php`.
* `/books/the-dispossessed/` - Single book from the Books plugin, uses `singular.php` and `card-book.php`. The plugin adds the book's record to its content.
* `/books/`, `/books/reading/`, `/books/author/…/` - Book lists, from the Books plugin's own templates. The theme has no `archive-book.php`.

## The Books plugin

* A book mentioned in text is `a.book-mention`: italic, in the link color, with a dotted underline.
* `add_theme_support( 'books-margin-cards' )` puts each mentioned book's card in the right margin on screens 75rem and wider.
* Inter's `@font-face` declares `font-style: oblique 0deg 10deg`, which maps `italic` to the font's slant axis. Without it, Safari draws italic text upright: the font has no italic face.
* `npm run build` re-prefixes `style.css` each time it runs, because it reads its own output. Edit `style.css` and `editor-style.css` the same way by hand.

## Weekly notes

* A post tagged `weeknotes` is written as plain paragraphs: a day's name in bold, and ⁂ (or §) alone on its own line between thoughts. Feeds and the REST API get exactly that.
* On the note's own page, `inc/weeknotes.php` turns each bold day into a heading with its date and that evening's moon, and each ⁂ or § into an `<hr>`. One right above a day is dropped, because the heading already marks the break. Each heading has an ID, so a link can go straight to a day, as in `#tuesday`.
* As a note is read, one moon stays in place and moves from each evening's phase to the next, until the phase it had when the note was published. The days are pushed past it, and each date slides behind the last one and replaces it. The CSS does this with `animation-timeline`. In browsers without it, and for anyone who prefers reduced motion, every day has its own still moon. The date above the note leaves its moon out.
* On screens too narrow for a margin, a day's heading stays in a line at the top while that day is read.
* The last day named is the most recent one with that name when the note was published. Each day before it is counted back from the day that follows.
* `hr` is drawn as ⁂ on single posts, so a Separator block looks the same. The glyph comes from Inter.
* Notes that use another mark, such as ✑, are left as they were written. To include one, add it to `SEPARATORS` in `inc/weeknotes.php`.
* Single posts are set in Literata, cut down to Latin characters and weights 400 to 700.

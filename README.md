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

# Theme change log.
Started since v1.1

### v1.3.11
2026-12-29

* Fix error class "BootstrapBasic" not found.

### v1.3.10
2026-12-23

* Add PSR-4 autoloader (`BootstrapBasic\Autoloader`) and organize theme classes with PHP namespaces under `inc/Controllers/`, `inc/Libraries/`, and `inc/Widgets/`. Keep backward-compatible class alias and deprecated shim for `BootstrapBasicMyWalkerNavMenu`.
* Add dismissible alert on Appearance > Themes page suggesting modern Bootstrap 3 when filter `bootstrap_basic_use_modern_bootstrap` is not `true`.
* Update modern Bootstrap 3 to v3.4.4 with security patches.
* Move `modernizr.min.js` into `assets/vendor/modernizr/` folder.
* Remove remaining Internet Explorer support (`header.php`, `assets/css/main.css`).
* Delete unused `npm.js` files.
* Update tested up to WordPress 7.2 and PHP 8.6.

### v1.3.9
2026-04-08

* [Fix incorrect escape URL](https://github.com/Rundiz-WP/bootstrap-basic/commit/3cfedeaa51e17a26c338b1b61316ec731198ecaf).

### v1.3.8
2026-04-07

* Fix incorrect translation in help page.

### v1.3.7
2026-04-01

* Add CSS to make it full working with theme unit test ( https://codex.wordpress.org/Theme_Unit_Test ).

### v1.3.6
2026-03-23

* Hot fix "Uncaught ArgumentCountError: is_array() expects exactly 1 argument, 2 given".

### v1.3.5
2026-03-23

* Update as per PHPCS's instructions.

### v1.3.4
2026-03-05

* Fix wrong bootstrap JS path.
* Fix call to undefined method.

### v1.3.2
2026-02-21

* Deleted files that is no longer use. (html5shiv.js, respond.js, fix-bootstrap.css).
* Moved css, js, fonts, img folders into assets folder. Make file structure clean and related.
* Update PHP register common styles and scripts into one method.
* Add modern Bootstrap 3 ( [Original source](https://github.com/Rundiz/bootstrap3) ). Use filter `bootstrap_basic_use_modern_bootstrap` to set that modern or original will be use. Default is still use original Bootstrap 3.

### v1.3.1
2025-12-21

* Fix prevent call `the_widget()` while certain widget is not registered.

### v1.3.0
2025-12-18

* Remove Internet Explorer supported.

### v1.2.6
2024-07-07

* Update style.css on these classes ( `.screen-reader-text`, `.aligncenter` ).

### v1.2.5
2023-12-25

* Add dropdown header supported in navbar.
* Update BootstrapBasic help message.

### v1.2.4
2022-12-29

* Remove paypal link as never use.
* Fix "Warning: Missing singular placeholder" error.
* Fix missing active class on parent menu item that have child item active.
* Update theme help page to properly use translation.
* Update help page, add link to Bootstrap 3 doc.

### v1.2.3
2022-12-18

* Fix incorrect check type scalar.
* Fix "Overriding WordPress globals is prohibited" error.
* Fix using `var_export()`.

### v1.2.2
2022-12-18

* Fix missing `$depth` argument cause fatal error in WP 6.2.

### v1.2.1
2022-01-24

* Add more condition to check calendar widget block.
* Removed fixed Bootstrap CSS.
* Add check function exists in inc/BootstrapBasicWp5.php.

### v1.2.0
2022-01-14

* Use common search elements from searchform.php template. The search form in these files were changed: **404.php**, **inc/widgets/BootstrapBasicSearchWidget.php**
* Add legacy search widget to use on sidebar.
* Add CSS to override widget block **calendar** to its original style.
* Wrap calendar table with responsive table class.
* Tested with WordPress 5.9-RC2-52567

### v1.1.7
2021-12-14

* Prevent PHP 8.1 non-string argument errors.
* Update `Tested up to` to `major.minor` version only as suggested by theme check plugin.

### v1.1.5
2021-08-18

* Fix errors in PHP 8.0.
* Minor bugs fix.
* Now supported PHP 8.0.
* Fix missing `wp_body_open()` function.

### v1.1.3
2019-03-14

* Fix comment-reply does not enqueue.

### v1.1.2
2019-03-14

* Un-depreacated wp_title
* Update Bootstrap, Modernizr

### v1.1.1
2018-12-14

* Update to [Bootstrap 3.4.0](https://blog.getbootstrap.com/2018/12/13/bootstrap-3-4-0/).
* Update Modernizr.
* Removed old, outdated, unnecessary document.

### v1.1
2018-12-08

This release is for WordPress 5.0+. It is still support older version of WordPress.
* Make better Gutenberg support.
* Add more help text.
* Add translators help message. `/* translators: xxx */`
* Add translation template file (.POT).
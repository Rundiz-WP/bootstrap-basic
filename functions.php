<?php
/**
 * Bootstrap Basic theme
 * 
 * @package bootstrap-basic
 */


/**
 * Required WordPress variable.
 */
if (!isset($content_width)) {
    $content_width = 1170;
}


/**
 * PSR-4 autoloader.
 */
require_once get_template_directory() . '/inc/Autoloader.php';
$BootstrapBasicAutoloader = new \BootstrapBasic\Autoloader();
$BootstrapBasicAutoloader->addNamespace('BootstrapBasic', get_template_directory() . '/inc');
$BootstrapBasicAutoloader->register();
unset($BootstrapBasicAutoloader);


/**
 * The Bootstrap Basic main class.
 */
require_once get_template_directory() . '/inc/BootstrapBasic.php';


/**
 * Register commonly use scripts and styles.
 */
$BootstrapBasic = new \BootstrapBasic();
unset($BootstrapBasic);


if (!function_exists('bootstrapBasicSetup')) {
    /**
     * Setup theme and register support wp features.
     */
    function bootstrapBasicSetup() 
    {
        /**
         * Make theme available for translation
         * Translations can be filed in the /languages/ directory
         * 
         * Copy from underscores theme
         */
        load_theme_textdomain('bootstrap-basic', get_template_directory() . '/languages');

        // add theme support title-tag
        add_theme_support('title-tag');

        // add theme support post and comment automatic feed links
        add_theme_support('automatic-feed-links');

        // enable support for post thumbnail or feature image on posts and pages
        add_theme_support('post-thumbnails');

        // allow the use of html5 markup
        // @link https://codex.wordpress.org/Theme_Markup
        add_theme_support('html5', ['caption', 'comment-form', 'comment-list', 'gallery', 'search-form']);

        // add support menu
        register_nav_menus([
            'primary' => __('Primary Menu', 'bootstrap-basic'),
        ]);

        // add post formats support
        add_theme_support('post-formats', ['aside', 'image', 'video', 'quote', 'link']);

        // add support custom background
        add_theme_support(
            'custom-background', 
            apply_filters(
                'bootstrap_basic_custom_background_args', 
                [
                    'default-color' => 'ffffff', 
                    'default-image' => '',
                ]
            )
        );

        // @since 1.1 or WordPress 5.0+
        // make gutenberg support. --------------------------------------------------------------------------------------
        // @link https://wordpress.org/gutenberg/handbook/extensibility/theme-support/ reference.
        // add wide alignment ( https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#wide-alignment )
        add_theme_support('align-wide');
        // support default block styles for front-end ( https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#default-block-styles )
        add_theme_support('wp-block-styles');
        // support editor styles ( https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#editor-styles )
        // this one make appearance in editor more close to Bootstrap 3.
        add_theme_support('editor-styles');
        // support responsive embeds for front-end ( https://wordpress.org/gutenberg/handbook/designers-developers/developers/themes/theme-support/#responsive-embedded-content )
        add_theme_support('responsive-embeds');
        // end make gutenberg support. ---------------------------------------------------------------------------------
    }// bootstrapBasicSetup
}
add_action('after_setup_theme', 'bootstrapBasicSetup');


if (!function_exists('bootstrapBasicWidgetsInit')) {
    /**
     * Register widget areas
     */
    function bootstrapBasicWidgetsInit() 
    {
        register_sidebar([
            'name' => __('Sidebar right', 'bootstrap-basic'),
            'id' => 'sidebar-right',
            'before_widget' => '<aside id="%1$s" class="widget %2$s">',
            'after_widget' => '</aside>',
            'before_title' => '<h1 class="widget-title">',
            'after_title' => '</h1>',
        ]);

        register_sidebar([
            'name' => __('Sidebar left', 'bootstrap-basic'),
            'id' => 'sidebar-left',
            'before_widget' => '<aside id="%1$s" class="widget %2$s">',
            'after_widget' => '</aside>',
            'before_title' => '<h1 class="widget-title">',
            'after_title' => '</h1>',
        ]);

        register_sidebar([
            'name' => __('Header right', 'bootstrap-basic'),
            'id' => 'header-right',
            'description' => __('Header widget area on the right side next to site title.', 'bootstrap-basic'),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h1 class="widget-title">',
            'after_title' => '</h1>',
        ]);

        register_sidebar([
            'name' => __('Navigation bar right', 'bootstrap-basic'),
            'id' => 'navbar-right',
            'before_widget' => '',
            'after_widget' => '',
            'before_title' => '',
            'after_title' => '',
        ]);

        register_sidebar([
            'name' => __('Footer left', 'bootstrap-basic'),
            'id' => 'footer-left',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h1 class="widget-title">',
            'after_title' => '</h1>',
        ]);

        register_sidebar([
            'name' => __('Footer right', 'bootstrap-basic'),
            'id' => 'footer-right',
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget' => '</div>',
            'before_title' => '<h1 class="widget-title">',
            'after_title' => '</h1>',
        ]);
    }// bootstrapBasicWidgetsInit
}
add_action('widgets_init', 'bootstrapBasicWidgetsInit');


if (!function_exists('bootstrapBasicEnqueueScripts')) {
    /**
     * Enqueue scripts & styles
     * 
     * @global \WP_Scripts $wp_scripts
     */
    function bootstrapBasicEnqueueScripts() 
    {
        global $wp_scripts;
        $Theme = wp_get_theme();
        $themeVersion = $Theme->get('Version');
        unset($Theme);

        /**
         * Use modern Bootstrap or not.
         * 
         * @param bool $useModernBootstrap Set to `true` to use modern Bootstrap. Default is `false`. The modern Bootstrap is from GitHub ( https://github.com/Rundiz/bootstrap3 ).
         */
        $useModernBootstrap = apply_filters('bootstrap_basic_use_modern_bootstrap', false);
        if (true === $useModernBootstrap) {
            wp_enqueue_style('bootstrap-basic-modern-bootstrap-style');
            wp_enqueue_style('bootstrap-basic-modern-bootstrap-theme-style');
        } else {
            wp_enqueue_style('bootstrap-style');
            wp_enqueue_style('bootstrap-theme-style');
        }
        wp_enqueue_style('fontawesome-style', get_template_directory_uri() . '/assets/css/font-awesome.min.css', [], '4.7.0');
        wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css', [], $themeVersion);

        // check if there are any calendar widget block.
        if (bootstrapBasicHasWidgetBlock('calendar') === true) {
            // if theme using widget blocks.
            // enqueue css to fix calendar widget block to render as non widget block.
            // if you would like it to be render as new widget block, please dequeue this handle.
            wp_enqueue_style('bootstrapbasic-widgetblocks-calendar', get_template_directory_uri() . '/assets/css/widget-blocks/calendar.css', [], $themeVersion);
        }

        // js that is useful for development.
        wp_enqueue_script('modernizr-script', get_template_directory_uri() . '/assets/vendor/modernizr/modernizr.min.js', [], '3.6.0-20190314', true);
        
        if (is_singular() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }

        if (true === $useModernBootstrap) {
            wp_enqueue_script('bootstrap-basic-modern-bootstrap-script');
        } else {
            wp_enqueue_script('bootstrap-script');
        }
        wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/main.js', ['jquery'], $themeVersion, true);
        wp_enqueue_style('bootstrap-basic-style', get_stylesheet_uri(), [], $themeVersion);

        // move jquery to bottom ( https://wordpress.stackexchange.com/a/225936/41315 )
        $wp_scripts->add_data('jquery', 'group', 1);
        $wp_scripts->add_data('jquery-core', 'group', 1);
        $wp_scripts->add_data('jquery-migrate', 'group', 1);
    }// bootstrapBasicEnqueueScripts
}
add_action('wp_enqueue_scripts', 'bootstrapBasicEnqueueScripts');


/**
 * Admin page displaying help.
 */
if (is_admin()) {
    require get_template_directory() . '/inc/BootstrapBasicAdminHelp.php';
    $bootstrap_basic_adminhelp = new BootstrapBasicAdminHelp();
    add_action('admin_menu', [$bootstrap_basic_adminhelp, 'themeHelpMenu']);
    unset($bootstrap_basic_adminhelp);

    $BootstrapBasicModernBootstrapAlert = new \BootstrapBasic\Admin\Appearance\Theme\ModernBootstrapAlert();
    $BootstrapBasicModernBootstrapAlert->registerHooks();
    unset($BootstrapBasicModernBootstrapAlert);
}


/**
 * Make WordPress 5 (Gutenberg) editor support Bootstrap CSS.
 */
require_once get_template_directory() . '/inc/BootstrapBasicWp5.php';
$bootstrap_basic_BbWp5 = new BootstrapBasicWp5();
unset($bootstrap_basic_BbWp5);


/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';


/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';


/**
 * Custom dropdown menu and navbar in walker class
 */
require get_template_directory() . '/inc/BootstrapBasicMyWalkerNavMenu.php';


/**
 * Template functions
 */
require get_template_directory() . '/inc/template-functions.php';


/**
 * --------------------------------------------------------------
 * Theme widget & widget hooks
 * --------------------------------------------------------------
 */
require get_template_directory() . '/inc/widgets/BootstrapBasicAutoRegisterWidgets.php';
$BootstrapBasicAutoRegisterWidgets = new BootstrapBasicAutoRegisterWidgets();
$BootstrapBasicAutoRegisterWidgets->registerAll();
unset($BootstrapBasicAutoRegisterWidgets);
require get_template_directory() . '/inc/template-widgets-hook.php';

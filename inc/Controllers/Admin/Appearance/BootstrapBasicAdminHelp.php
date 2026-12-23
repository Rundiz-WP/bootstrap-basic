<?php
/**
 * Bootstrap Basic theme help page.
 *
 * @package bootstrap-basic
 * @since 1.3.10 Moved from inc/BootstrapBasicAdminHelp.php
 */


namespace BootstrapBasic\Controllers\Admin\Appearance;


if (!class_exists('\\BootstrapBasic\\Controllers\\Admin\\Appearance\\BootstrapBasicAdminHelp', false)) {
    /**
     * Bootstrap Basic admin help page class.
     */
    class BootstrapBasicAdminHelp
    {


        /**
         * Add help menu to admin sidebar and add help page.
         *
         * @return void
         */
        public function themeHelpMenu()
        {
            add_theme_page(__('Bootstrap Basic help', 'bootstrap-basic'), __('Bootstrap Basic help', 'bootstrap-basic'), 'edit_posts', 'theme_help', [$this, 'themeHelpPage']);
        }// themeHelpMenu


        /**
         * Display theme help page.
         *
         * @return void
         */
        public function themeHelpPage()
        {
            // display page content to view file.
            include get_template_directory() . '/inc/views/Admin/Appearance/BootstrapBasicAdminHelp_v.php';
        }// themeHelpPage


    }// BootstrapBasicAdminHelp
}

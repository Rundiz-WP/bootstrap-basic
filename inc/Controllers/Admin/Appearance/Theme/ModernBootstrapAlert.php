<?php
/**
 * Admin Appearance > Themes page alert for modern Bootstrap 3.
 *
 * @package bootstrap-basic
 * @since 1.3.10
 */


namespace BootstrapBasic\Controllers\Admin\Appearance\Theme;


if (!class_exists('\\BootstrapBasic\\Controllers\\Admin\\Appearance\\Theme\\ModernBootstrapAlert', false)) {
    /**
     * Display a dismissible admin alert on `/wp-admin/themes.php` suggesting modern Bootstrap 3
     * when the `bootstrap_basic_use_modern_bootstrap` filter is not set to `true`.
     * 
     * @since 1.3.10
     */
    class ModernBootstrapAlert
    {


        /**
         * AJAX action name for dismissing the alert.
         *
         * @var string
         */
        const AJAX_ACTION = 'bootstrap_basic_dismiss_modern_bootstrap_alert';

        /**
         * Transient name indicating that the alert was dismissed.
         *
         * @var string
         */
        const DISMISSED_TRANSIENT_NAME = 'bootstrap_basic_modern_alert_dismissed';

        /**
         * HTML element ID for the admin notice container.
         *
         * @var string
         */
        const NOTICE_ID = 'bootstrap-basic-modern-bootstrap-alert';

        /**
         * Registered script handle for the alert dismiss handler.
         *
         * @var string
         */
        const SCRIPT_HANDLE = 'bootstrap-basic-modern-bootstrap-alert';


        /**
         * Handle AJAX request to dismiss the alert for at least one year.
         *
         * @return void
         */
        public function ajaxDismissAlert()
        {
            check_ajax_referer(self::AJAX_ACTION, 'nonce');

            if (!current_user_can('switch_themes')) {
                wp_send_json_error(
                    [
                        'message' => __('You do not have permission to perform this action.', 'bootstrap-basic'),
                    ],
                    403
                );
            }

            $dismissDuration = defined('YEAR_IN_SECONDS') ? YEAR_IN_SECONDS : 31536000;
            set_transient(self::DISMISSED_TRANSIENT_NAME, 1, $dismissDuration);
            wp_send_json_success();
        }// ajaxDismissAlert


        /**
         * Display the modern Bootstrap 3 alert on `/wp-admin/themes.php` if needed.
         *
         * Runs at the latest priority on `admin_notices` so plugins and child themes
         * loaded before or after this theme have already hooked into `bootstrap_basic_use_modern_bootstrap`.
         *
         * @return void
         */
        public function displayAlert()
        {
            if (!function_exists('get_current_screen')) {
                return;
            }

            $screen = get_current_screen();
            if (!is_object($screen) || 'themes' !== $screen->id) {
                return;
            }

            if (!current_user_can('switch_themes')) {
                return;
            }

            if ($this->isDismissed()) {
                return;
            }

            /**
             * Use modern Bootstrap or not.
             *
             * @see `bootstrapBasicEnqueueScripts()` function for more details.
             */
            $useModernBootstrap = apply_filters('bootstrap_basic_use_modern_bootstrap', false);
            if (true === $useModernBootstrap) {
                return;
            }

            if (!wp_script_is(self::SCRIPT_HANDLE, 'registered')) {
                $this->registerAssets('themes.php');
            }

            wp_localize_script(
                self::SCRIPT_HANDLE,
                'bootstrapBasicModernBootstrapAlert',
                [
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'action' => self::AJAX_ACTION,
                    'nonce' => wp_create_nonce(self::AJAX_ACTION),
                    'noticeId' => self::NOTICE_ID,
                ]
            );
            wp_enqueue_script(self::SCRIPT_HANDLE);
            ?>
            <div id="<?php echo esc_attr(self::NOTICE_ID); ?>" class="notice notice-warning is-dismissible">
                <p>
                    <?php
                    printf(
                        /* translators: %1$s: Theme name, %2$s: Open link to modern Bootstrap 3, %3$s: Close link, %4$s: Filter hook name, %5$s: Boolean true value. */
                        esc_html__('%1$s is currently using legacy Bootstrap 3. It is recommended to use %2$smodern Bootstrap 3%3$s instead to fix security issues. To enable it, add a filter for %4$s and return %5$s.', 'bootstrap-basic'),
                        '<strong>' . esc_html__('Bootstrap Basic', 'bootstrap-basic') . '</strong>',
                        '<a href="https://github.com/Rundiz/bootstrap3" target="_blank" rel="noopener noreferrer">',
                        '</a>',
                        '<code>bootstrap_basic_use_modern_bootstrap</code>',
                        '<code>true</code>'
                    );
                    ?>
                </p>
            </div>
            <?php
        }// displayAlert


        /**
         * Check whether the alert is currently dismissed for this site.
         *
         * @return bool True if dismissed, false otherwise.
         */
        private function isDismissed()
        {
            return false !== get_transient(self::DISMISSED_TRANSIENT_NAME);
        }// isDismissed


        /**
         * Register admin script on the Appearance > Themes page.
         *
         * @param string $hookSuffix The current admin page hook suffix.
         * @return void
         */
        public function registerAssets($hookSuffix)
        {
            if ('themes.php' !== $hookSuffix) {
                return;
            }

            $theme = wp_get_theme();
            $themeVersion = $theme->get('Version');
            unset($theme);

            wp_register_script(
                self::SCRIPT_HANDLE,
                get_template_directory_uri() . '/assets/js/Admin/Appearance/Theme/modern-bootstrap-alert.js',
                [],
                $themeVersion,
                true
            );
        }// registerAssets


        /**
         * Register WordPress admin hooks.
         *
         * @return void
         */
        public function registerHooks()
        {
            if (!is_admin()) {
                return;
            }

            add_action('admin_enqueue_scripts', [$this, 'registerAssets']);
            add_action('admin_notices', [$this, 'displayAlert'], PHP_INT_MAX);
            add_action('wp_ajax_' . self::AJAX_ACTION, [$this, 'ajaxDismissAlert']);
        }// registerHooks


    }// ModernBootstrapAlert
}

<?php
/**
 * Auto register widgets.
 * 
 * @package bootstrap-basic
 * @since 1.2.0
 * @since 1.3.10 Added namespace, moved from **widgets** to **Widgets** (first capital W) folder.
 * @license http://opensource.org/licenses/MIT MIT
 */


namespace BootstrapBasic\Widgets;


if (!class_exists('\\BootstrapBasic\\Widgets\\BootstrapBasicAutoRegisterWidgets', false)) {
    /**
     * Auto register widgets class.
     */
    class BootstrapBasicAutoRegisterWidgets
    {


        /**
         * Register all widgets that come with this theme.
         */
        public function registerAll()
        {
            $widgets_folder = __DIR__;
            $DirectoryIterator = new \DirectoryIterator($widgets_folder);

            foreach ($DirectoryIterator as $fileinfo) {
                if (!$fileinfo->isDot() && $fileinfo->isFile() && strtolower($fileinfo->getExtension()) === 'php') {
                    $file_name_only = $fileinfo->getBasename('.php');
                    $namespace = __NAMESPACE__;
                    $class_name = $namespace . (!empty($namespace) ? '\\' : '') . $file_name_only;

                    if (__CLASS__ !== $class_name && class_exists($class_name)) {
                        add_action('widgets_init', function () use ($class_name) {
                            return register_widget($class_name);
                        });
                    }

                    unset($class_name, $file_name_only, $namespace);
                }
            }// endforeach;
            unset($DirectoryIterator, $fileinfo, $widgets_folder);
        }// registerAll


    }// BootstrapBasicAutoRegisterWidgets
}

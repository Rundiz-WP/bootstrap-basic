<?php
/**
 * Deprecated shim for `BootstrapBasicMyWalkerNavMenu`.
 *
 * Kept for backward compatibility with child themes that directly require this file.
 * Use `\BootstrapBasic\Libraries\BootstrapBasicMyWalkerNavMenu` instead.
 *
 * @package bootstrap-basic
 * @deprecated 1.3.10 Use `\BootstrapBasic\Libraries\BootstrapBasicMyWalkerNavMenu` instead.
 */


if (function_exists('_deprecated_file')) {
    _deprecated_file(
        'inc/BootstrapBasicMyWalkerNavMenu.php',
        '1.3.10',
        'inc/Libraries/BootstrapBasicMyWalkerNavMenu.php'
    );
}

if (!class_exists('BootstrapBasicMyWalkerNavMenu', false)) {
    if (!class_exists('\\BootstrapBasic\\Libraries\\BootstrapBasicMyWalkerNavMenu', false)) {
        require_once get_template_directory() . '/inc/Libraries/BootstrapBasicMyWalkerNavMenu.php';
    }

    if (class_exists('\\BootstrapBasic\\Libraries\\BootstrapBasicMyWalkerNavMenu', false)) {
        class_alias('\\BootstrapBasic\\Libraries\\BootstrapBasicMyWalkerNavMenu', 'BootstrapBasicMyWalkerNavMenu');
    }
}

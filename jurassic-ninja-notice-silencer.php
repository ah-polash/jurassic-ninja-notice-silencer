<?php
/**
 * Plugin Name: Jurassic Ninja Notice Silencer
 * Description: Disables the Jurassic Ninja Companion admin notice when active.
 * Version:     1.0.0
 * Author:      bPlugins
 * Author URI:  https://bplugins.com
 * Text Domain: companion-notice-silencer
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 */


if ( !defined( 'ABSPATH' ) ) { exit; }

add_action( 'plugins_loaded', function() {
    if ( function_exists( 'companion_admin_notices' ) ) {
        remove_action( 'admin_notices', 'companion_admin_notices' );
    }
}, 20 );

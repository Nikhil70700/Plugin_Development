<?php
// Prevent direct access
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    // Redirect to your plugin directory (optional, but not usually needed in uninstall)
    // header("Location: /plugin-development"); // optional
    die( "You are not allowed to access this file directly." );
}

// Optional: Clean up plugin options, custom tables, etc. here
// Example:
delete_option( 'your_plugin_option_name' );

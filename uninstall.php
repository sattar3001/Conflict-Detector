<?php
// If uninstall not called from WordPress, exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up plugin-specific options (if any saved in the future)
// Example: delete_option('pcd_settings');

// Currently no persistent options stored, so nothing to delete.
// Left in place for future compatibility.

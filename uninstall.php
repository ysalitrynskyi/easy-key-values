<?php
/**
 * Uninstall cleanup for Easy Key-Values.
 *
 * Runs only when the plugin is deleted through the WordPress admin.
 * Removes the stored option and the custom capability added on activation.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('ekvalues_options');
delete_transient('ekvalues_icon_b64_1.1.0');

$ekvalues_admin_role = get_role('administrator');
if ($ekvalues_admin_role instanceof WP_Role && $ekvalues_admin_role->has_cap('easy_key_values')) {
    $ekvalues_admin_role->remove_cap('easy_key_values');
}

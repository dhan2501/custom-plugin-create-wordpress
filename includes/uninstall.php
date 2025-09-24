<?php
function cis_uninstall_hook() {
global $wpdb;
$table = $wpdb->prefix . 'cis_entries';
$wpdb->query("DROP TABLE IF EXISTS $table");
delete_option('cis_settings');
}
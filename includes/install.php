<?php
class CIS_Install {
public static function activate() {
global $wpdb;
$table = $wpdb->prefix . 'cis_entries';
$charset_collate = $wpdb->get_charset_collate();
$sql = "CREATE TABLE $table (
id mediumint(9) NOT NULL AUTO_INCREMENT,
input_value text NOT NULL,
created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
PRIMARY KEY (id)
) $charset_collate;";
require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
dbDelta($sql);
}


public static function deactivate() {
// Nothing yet, but could be used for cleanup.
}
}
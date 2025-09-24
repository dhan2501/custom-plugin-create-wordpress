<?php
class CIS {
private static $instance = null;


public static function get_instance() {
if (self::$instance === null) {
self::$instance = new self();
}
return self::$instance;
}


public function __construct() {
add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
add_action('admin_menu', array($this, 'admin_menu'));
}


public function enqueue_assets() {
wp_enqueue_style('cis-style', CIS_PLUGIN_URL . 'assets/style.css', array(), CIS_VERSION);
wp_enqueue_script('cis-script', CIS_PLUGIN_URL . 'assets/script.js', array('jquery'), CIS_VERSION, true);
wp_localize_script('cis-script', 'cis_ajax', array(
'ajax_url' => admin_url('admin-ajax.php'),
'nonce' => wp_create_nonce('cis_nonce')
));
}


public function render_shortcode($atts) {
ob_start(); ?>
<form id="cis-form">
<input type="text" name="cis_input" placeholder="Enter something..." required>
<button type="submit">Submit</button>
</form>
<div id="cis-response"></div>
<?php
return ob_get_clean();
}


public function admin_menu() {
add_menu_page(
__('Custom Input Entries', 'cis'),
__('Custom Input', 'cis'),
'manage_options',
'cis-entries',
array($this, 'render_admin_page'),
'dashicons-feedback'
);
}


public function render_admin_page() {
global $wpdb;
$table = $wpdb->prefix . 'cis_entries';
$results = $wpdb->get_results("SELECT * FROM $table ORDER BY created_at DESC");
echo '<div class="wrap"><h1>Custom Input Entries</h1><table class="widefat"><thead><tr><th>ID</th><th>Input</th><th>Date</th></tr></thead><tbody>';
if ($results) {
foreach ($results as $row) {
echo '<tr><td>' . esc_html($row->id) . '</td><td>' . esc_html($row->input_value) . '</td><td>' . esc_html($row->created_at) . '</td></tr>';
}
} else {
echo '<tr><td colspan="3">No entries found.</td></tr>';
}
echo '</tbody></table></div>';
}
}
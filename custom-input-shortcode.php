<?php
/**
* Plugin Name: Custom Input Shortcode
* Plugin URI: https://example.com/plugins/custom-input-shortcode
* Description: A professional WordPress plugin that provides a reusable input field via shortcode [custom_input_field]. Includes install/uninstall, assets, AJAX handler, admin list, and best-practice structure for future development.
* Version: 1.0.0
* Author: Your Name
* Author URI: https://example.com
* Text Domain: cis
* Domain Path: /languages
*/


defined('ABSPATH') || exit;


if (!defined('CIS_PLUGIN_FILE')) {
define('CIS_PLUGIN_FILE', __FILE__);
}
if (!defined('CIS_PLUGIN_DIR')) {
define('CIS_PLUGIN_DIR', plugin_dir_path(__FILE__));
}
if (!defined('CIS_PLUGIN_URL')) {
define('CIS_PLUGIN_URL', plugin_dir_url(__FILE__));
}
if (!defined('CIS_VERSION')) {
define('CIS_VERSION', '1.0.0');
}


// Autoload or manual includes
require_once CIS_PLUGIN_DIR . 'includes/install.php';
require_once CIS_PLUGIN_DIR . 'includes/uninstall.php';
require_once CIS_PLUGIN_DIR . 'includes/class-cis.php';
require_once CIS_PLUGIN_DIR . 'includes/ajax-handler.php';


register_activation_hook(__FILE__, array('CIS_Install', 'activate'));
register_deactivation_hook(__FILE__, array('CIS_Install', 'deactivate'));
register_uninstall_hook(__FILE__, 'cis_uninstall_hook');


// Initialize plugin
add_action('plugins_loaded', array('CIS', 'get_instance'));


// Load textdomain
function cis_load_textdomain() {
load_plugin_textdomain('cis', false, dirname(plugin_basename(__FILE__)) . '/languages/');
}
add_action('init', 'cis_load_textdomain');


// Shortcode convenience
function cis_shortcode_handler($atts = array()) {
return CIS::get_instance()->render_shortcode($atts);
}
add_shortcode('custom_input_field', 'cis_shortcode_handler');


/* === End of main plugin file === */
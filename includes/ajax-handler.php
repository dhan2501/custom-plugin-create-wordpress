<?php
add_action('wp_ajax_cis_submit', 'cis_handle_ajax');
add_action('wp_ajax_nopriv_cis_submit', 'cis_handle_ajax');


function cis_handle_ajax() {
check_ajax_referer('cis_nonce', 'nonce');


if (!isset($_POST['cis_input']) || empty($_POST['cis_input'])) {
wp_send_json_error(array('message' => 'Input cannot be empty'));
}


global $wpdb;
$table = $wpdb->prefix . 'cis_entries';
$input = sanitize_text_field($_POST['cis_input']);
$wpdb->insert($table, array('input_value' => $input));


wp_send_json_success(array('message' => 'Saved successfully!'));
}
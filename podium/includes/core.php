<?php

if ( ! defined('ABSPATH') ) {
    exit;
}

// Keep only the on/off switch and the Podium script tag with the attributes the widget uses
function podium_sanitize_settings($input)
{
  $input = is_array($input) ? $input : array();

  $allowed_script = array(
    'script' => array(
      'src' => true,
      'id' => true,
      'defer' => true,
      'async' => true,
      'data-api-token' => true,
      'data-organization-api-token' => true,
    ),
  );

  return array(
    'podium_enabled' => ( isset($input['podium_enabled']) && $input['podium_enabled'] === 'on' ) ? 'on' : 'off',
    'podium_widget_code' => isset($input['podium_widget_code']) ? wp_kses($input['podium_widget_code'], $allowed_script) : '',
  );
}

// Register settings
function podium_register_settings()
{
  register_setting(
    'podium_settings_group',
    'podium_settings',
    array('sanitize_callback' => 'podium_sanitize_settings')
  );
}
add_action( 'admin_init', 'podium_register_settings' );

// Delete options on uninstall
function podium_uninstall()
{
  delete_option( 'podium_settings' );
}
register_uninstall_hook( __FILE__, 'podium_uninstall' );


?>

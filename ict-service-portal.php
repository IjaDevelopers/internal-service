<?php
/**
 * Plugin Name: ICT Service Portal
 * Description: Complete ICT request system with departments, positions, user approval, and admin panel.
 * Version:     1.0.0
 * Author:      Siinqee Lease
 * Text Domain: ict-portal
 */

if (!defined('ABSPATH')) exit;

define('ICT_PORTAL_VERSION', '1.0.0');
define('ICT_PORTAL_PATH', plugin_dir_path(__FILE__));
define('ICT_PORTAL_URL', plugin_dir_url(__FILE__));

require_once ICT_PORTAL_PATH . 'includes/class-helpers.php';
require_once ICT_PORTAL_PATH . 'includes/class-activator.php';
require_once ICT_PORTAL_PATH . 'includes/class-api.php';
require_once ICT_PORTAL_PATH . 'includes/class-shortcode.php';

register_activation_hook(__FILE__, ['ICT_Portal_Activator', 'activate']);

add_action('plugins_loaded', function() {
    ICT_Portal_API::init();
    ICT_Portal_Shortcode::init();
});
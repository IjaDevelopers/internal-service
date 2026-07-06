<?php
if (!defined('ABSPATH')) exit;

class ICT_Portal_Shortcode {
    public static function init() {
        add_shortcode('ict_portal', [__CLASS__, 'render']);
    }

    public static function render($atts) {
        ob_start();
        include ICT_PORTAL_PATH . 'assets/frontend-template.php';
        return ob_get_clean();
    }
}
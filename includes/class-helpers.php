<?php
if (!defined('ABSPATH')) exit;

class ICT_Portal_Helpers {
    public static function start_session() {
        if (!session_id()) session_start();
    }

    public static function get_current_user() {
        self::start_session();
        if (!isset($_SESSION['ict_user_id'])) return null;
        global $wpdb;
        $table = $wpdb->prefix . 'ict_users';
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $_SESSION['ict_user_id']));
    }

    public static function check_logged_in() {
        self::start_session();
        return isset($_SESSION['ict_user_id']);
    }

    public static function is_admin() {
        if (!self::check_logged_in()) return false;
        $user = self::get_current_user();
        return $user && $user->role === 'admin';
    }

    public static function get_user_by_login($login) {
        global $wpdb;
        $table = $wpdb->prefix . 'ict_users';
        $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE user_id = %s", $login));
        if (!$user) $user = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE username = %s", $login));
        return $user;
    }

    public static function get_user_by_id($id) {
        global $wpdb;
        $table = $wpdb->prefix . 'ict_users';
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));
    }
}
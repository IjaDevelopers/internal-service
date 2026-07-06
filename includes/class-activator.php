<?php
if (!defined('ABSPATH')) exit;

class ICT_Portal_Activator {
    public static function activate() {
        self::create_tables();
        self::create_default_admin();
        self::create_default_department();
    }

    private static function create_tables() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();

        $table_users = $wpdb->prefix . 'ict_users';
        $sql_users = "CREATE TABLE IF NOT EXISTS $table_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id VARCHAR(50) NOT NULL UNIQUE,
            username VARCHAR(60) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            role ENUM('admin','department_head','user') DEFAULT 'user',
            department_id INT NULL,
            position_id INT NULL,
            status ENUM('pending','approved') DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";

        $table_departments = $wpdb->prefix . 'ict_departments';
        $sql_departments = "CREATE TABLE IF NOT EXISTS $table_departments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE,
            head_user_id INT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) $charset;";

        $table_positions = $wpdb->prefix . 'ict_job_positions';
        $sql_positions = "CREATE TABLE IF NOT EXISTS $table_positions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(100) NOT NULL,
            department_id INT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (department_id) REFERENCES $table_departments(id) ON DELETE CASCADE
        ) $charset;";

        $table_requests = $wpdb->prefix . 'ict_requests';
        $sql_requests = "CREATE TABLE IF NOT EXISTS $table_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            requester_id INT NOT NULL,
            assigned_to_id INT NULL,
            assigned_department VARCHAR(100) NULL,
            service_type VARCHAR(100) NOT NULL,
            department VARCHAR(100) NOT NULL,
            purpose TEXT NOT NULL,
            priority ENUM('Low','Medium','High','Critical') DEFAULT 'Medium',
            status ENUM('Pending','In Progress','Resolved','Closed') DEFAULT 'Pending',
            is_worked BOOLEAN DEFAULT 0,
            feedback TEXT NULL,
            date DATE NOT NULL,
            time TIME NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            resolved_by_requester BOOLEAN DEFAULT 0,
            FOREIGN KEY (requester_id) REFERENCES $table_users(id) ON DELETE CASCADE,
            FOREIGN KEY (assigned_to_id) REFERENCES $table_users(id) ON DELETE SET NULL
        ) $charset;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql_users);
        dbDelta($sql_departments);
        dbDelta($sql_positions);
        dbDelta($sql_requests);
    }

    private static function create_default_admin() {
        global $wpdb;
        $table = $wpdb->prefix . 'ict_users';
        $admin_id = 'dejene-001';
        $admin_user = 'dejene';
        $admin_pass = 'admin321!';
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE user_id = %s OR username = %s", $admin_id, $admin_user));
        if (!$exists) {
            $wpdb->insert($table, [
                'user_id'       => $admin_id,
                'username'      => $admin_user,
                'password_hash' => password_hash($admin_pass, PASSWORD_DEFAULT),
                'full_name'     => 'Dejene Db',
                'email'         => 'dejenedb@gmail.com',
                'role'          => 'admin',
                'status'        => 'approved'
            ]);
        } else {
            // Ensure admin role and update password hash to current default
            $wpdb->update($table, [
                'role'          => 'admin',
                'status'        => 'approved',
                'password_hash' => password_hash($admin_pass, PASSWORD_DEFAULT)
            ], ['user_id' => $admin_id]);
        }
    }

    private static function create_default_department() {
        global $wpdb;
        $table = $wpdb->prefix . 'ict_departments';
        if (!$wpdb->get_var("SELECT COUNT(*) FROM $table")) {
            $wpdb->insert($table, ['name' => 'ICT']);
        }
    }
}
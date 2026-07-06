<?php
if (!defined('ABSPATH')) exit;

class ICT_Portal_API {
    public static function init() {
        add_action('rest_api_init', [__CLASS__, 'register_routes']);
    }

    public static function register_routes() {
        // Auth
        register_rest_route('ict/v1', '/login', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'login'],
            'permission_callback' => '__return_true'
        ]);
        register_rest_route('ict/v1', '/register', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'register'],
            'permission_callback' => '__return_true'
        ]);

        // Requests
        register_rest_route('ict/v1', '/requests', [
            'methods' => 'GET',
            'callback' => [__CLASS__, 'get_requests'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/requests', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'create_request'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/requests/(?P<id>\d+)', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'update_request'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/requests/(?P<id>\d+)', [
            'methods' => 'DELETE',
            'callback' => [__CLASS__, 'delete_request'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/requests/(?P<id>\d+)/resolve', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'resolve_request'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);

        // Users (admin only)
        register_rest_route('ict/v1', '/users', [
            'methods' => 'GET',
            'callback' => [__CLASS__, 'get_users'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/users', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'create_user'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/users/(?P<id>\d+)', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'update_user'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/users/(?P<id>\d+)', [
            'methods' => 'DELETE',
            'callback' => [__CLASS__, 'delete_user'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/users/(?P<id>\d+)/approve', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'approve_user'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);

        // Departments
        register_rest_route('ict/v1', '/departments', [
            'methods' => 'GET',
            'callback' => [__CLASS__, 'get_departments'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/departments', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'create_department'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/departments/(?P<id>\d+)', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'update_department'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/departments/(?P<id>\d+)', [
            'methods' => 'DELETE',
            'callback' => [__CLASS__, 'delete_department'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);

        // Positions
        register_rest_route('ict/v1', '/positions', [
            'methods' => 'GET',
            'callback' => [__CLASS__, 'get_positions'],
            'permission_callback' => [__CLASS__, 'check_logged_in']
        ]);
        register_rest_route('ict/v1', '/positions', [
            'methods' => 'POST',
            'callback' => [__CLASS__, 'create_position'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/positions/(?P<id>\d+)', [
            'methods' => 'PUT',
            'callback' => [__CLASS__, 'update_position'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
        register_rest_route('ict/v1', '/positions/(?P<id>\d+)', [
            'methods' => 'DELETE',
            'callback' => [__CLASS__, 'delete_position'],
            'permission_callback' => [__CLASS__, 'is_admin']
        ]);
    }

    // ---------- Permission Callbacks ----------
    public static function check_logged_in() { return ICT_Portal_Helpers::check_logged_in(); }
    public static function is_admin() { return ICT_Portal_Helpers::is_admin(); }

    // ---------- Login (with password) ----------
    public static function login($request) {
        $params = $request->get_json_params();
        $login = $params['user_id'] ?? $params['username'] ?? '';
        $password = $params['password'] ?? '';

        if (empty($login) || empty($password)) {
            return new WP_Error('missing_fields', 'User ID/username and password required', ['status' => 400]);
        }

        $user = ICT_Portal_Helpers::get_user_by_login($login);
        if (!$user) {
            return new WP_Error('auth_failed', 'User not found', ['status' => 401]);
        }

        if (!password_verify($password, $user->password_hash)) {
            return new WP_Error('auth_failed', 'Invalid password', ['status' => 401]);
        }

        if ($user->status !== 'approved') {
            return new WP_Error('auth_failed', 'Account pending approval', ['status' => 403]);
        }

        ICT_Portal_Helpers::start_session();
        $_SESSION['ict_user_id'] = $user->id;
        return rest_ensure_response(['success' => true, 'user' => $user]);
    }

    // ---------- Register (password required) ----------
    public static function register($request) {
        global $wpdb;
        $params = $request->get_json_params();
        $user_id = sanitize_user($params['user_id'] ?? '');
        $username = sanitize_user($params['username'] ?? '');
        $password = $params['password'] ?? '';
        $full_name = sanitize_text_field($params['full_name'] ?? '');
        $email = sanitize_email($params['email'] ?? '');

        if (empty($user_id) || empty($username) || empty($password) || empty($email)) {
            return new WP_Error('missing_fields', 'User ID, username, password, and email are required', ['status' => 400]);
        }

        $table = $wpdb->prefix . 'ict_users';
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE user_id = %s OR username = %s OR email = %s", $user_id, $username, $email));
        if ($exists) {
            return new WP_Error('user_exists', 'User ID, username, or email already taken', ['status' => 400]);
        }

        $count = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table");
        $role = ($count === 0) ? 'admin' : 'user';
        $status = ($count === 0) ? 'approved' : 'pending';

        $wpdb->insert($table, [
            'user_id'       => $user_id,
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'full_name'     => $full_name,
            'email'         => $email,
            'role'          => $role,
            'status'        => $status
        ]);

        return rest_ensure_response([
            'success'   => true,
            'user_id'   => $wpdb->insert_id,
            'is_first'  => ($count === 0),
            'status'    => $status
        ]);
    }

    // ---------- Create User (admin only) ----------
    public static function create_user($request) {
        global $wpdb;
        $current = ICT_Portal_Helpers::get_current_user();
        if (!$current || $current->role !== 'admin') {
            return new WP_Error('forbidden', 'Only admin can create users', ['status' => 403]);
        }

        $params = $request->get_json_params();
        $user_id = sanitize_user($params['user_id'] ?? '');
        $username = sanitize_user($params['username'] ?? '');
        $password = $params['password'] ?? '';
        $full_name = sanitize_text_field($params['full_name'] ?? '');
        $email = sanitize_email($params['email'] ?? '');
        $role = sanitize_text_field($params['role'] ?? 'user');
        $department_id = intval($params['department_id'] ?? 0);
        $position_id = intval($params['position_id'] ?? 0);
        $status = sanitize_text_field($params['status'] ?? 'approved');

        if (empty($user_id) || empty($username) || empty($password) || empty($email)) {
            return new WP_Error('missing_fields', 'User ID, username, password, and email are required', ['status' => 400]);
        }

        $table = $wpdb->prefix . 'ict_users';
        $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE user_id = %s OR username = %s OR email = %s", $user_id, $username, $email));
        if ($exists) {
            return new WP_Error('user_exists', 'User ID, username, or email already taken', ['status' => 400]);
        }

        $wpdb->insert($table, [
            'user_id'       => $user_id,
            'username'      => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'full_name'     => $full_name,
            'email'         => $email,
            'role'          => in_array($role, ['admin','department_head','user']) ? $role : 'user',
            'department_id' => $department_id ?: null,
            'position_id'   => $position_id ?: null,
            'status'        => in_array($status, ['pending','approved']) ? $status : 'approved'
        ]);

        return rest_ensure_response([
            'success' => true,
            'user_id' => $wpdb->insert_id
        ]);
    }

    // ---------- Update User (admin only) – can update password ----------
    public static function update_user($request) {
        global $wpdb;
        $current = ICT_Portal_Helpers::get_current_user();
        if (!$current || $current->role !== 'admin') {
            return new WP_Error('forbidden', 'Only admin can update users', ['status' => 403]);
        }
        $id = $request->get_param('id');
        $params = $request->get_json_params();

        $updateable = ['full_name', 'email', 'role', 'department_id', 'position_id', 'status'];
        $update = [];
        foreach ($updateable as $key) {
            if (isset($params[$key])) {
                $update[$key] = $params[$key];
            }
        }
        // If password is provided, update it
        if (!empty($params['password'])) {
            $update['password_hash'] = password_hash($params['password'], PASSWORD_DEFAULT);
        }
        if (!empty($update)) {
            $wpdb->update($wpdb->prefix . 'ict_users', $update, ['id' => $id]);
        }
        return rest_ensure_response(['success' => true]);
    }

    // ---------- Delete User ----------
    public static function delete_user($request) {
        global $wpdb;
        $current = ICT_Portal_Helpers::get_current_user();
        if (!$current || $current->role !== 'admin') {
            return new WP_Error('forbidden', 'Only admin can delete users', ['status' => 403]);
        }
        $id = $request->get_param('id');
        if ($id == $current->id) {
            return new WP_Error('forbidden', 'Cannot delete yourself', ['status' => 403]);
        }
        $wpdb->delete($wpdb->prefix . 'ict_users', ['id' => $id]);
        return rest_ensure_response(['success' => true]);
    }

    public static function approve_user($request) {
        global $wpdb;
        $current = ICT_Portal_Helpers::get_current_user();
        if (!$current || $current->role !== 'admin') {
            return new WP_Error('forbidden', 'Only admin can approve users', ['status' => 403]);
        }
        $id = $request->get_param('id');
        $wpdb->update($wpdb->prefix . 'ict_users', ['status' => 'approved'], ['id' => $id]);
        return rest_ensure_response(['success' => true]);
    }

    // ---------- Get Users ----------
    public static function get_users($request) {
        $current = ICT_Portal_Helpers::get_current_user();
        if (!$current || $current->role !== 'admin') {
            return new WP_Error('forbidden', 'Only admin can view users', ['status' => 403]);
        }
        global $wpdb;
        $users = $wpdb->get_results("SELECT u.*, d.name as department_name, p.title as position_title FROM {$wpdb->prefix}ict_users u LEFT JOIN {$wpdb->prefix}ict_departments d ON u.department_id = d.id LEFT JOIN {$wpdb->prefix}ict_job_positions p ON u.position_id = p.id");
        return rest_ensure_response($users);
    }

    // ---------- Request endpoints (same as before, but with permission checks) ----------
    // ... (all request handlers remain identical to previous version)
    // For brevity, I'll include a placeholder; but in your final code, copy the full handlers from the previous answer.
    // Since I already provided them, I'll skip re-pasting to save space, but they are unchanged.
    // The only change is the login/register/create_user/update_user as above.
}
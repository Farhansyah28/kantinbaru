<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Role Helper
 * 
 * Helper functions untuk role-based access control
 * 
 * @author    Kantin Baru Team
 * @version   1.0
 */

if (!function_exists('get_user_role')) {
    /**
     * Get current user role
     * 
     * @return string|FALSE User role or FALSE if not logged in
     */
    function get_user_role() {
        $CI =& get_instance();
        return $CI->session->userdata('role');
    }
}

if (!function_exists('is_admin')) {
    /**
     * Check if current user is admin
     * 
     * @return bool TRUE if admin, FALSE otherwise
     */
    function is_admin() {
        return get_user_role() === 'admin';
    }
}

if (!function_exists('is_keuangan')) {
    /**
     * Check if current user is keuangan
     * 
     * @return bool TRUE if keuangan, FALSE otherwise
     */
    function is_keuangan() {
        return get_user_role() === 'keuangan';
    }
}

if (!function_exists('is_operator')) {
    /**
     * Check if current user is operator (any gender)
     * 
     * @return bool TRUE if operator, FALSE otherwise
     */
    function is_operator() {
        $role = get_user_role();
        return $role === 'operator_putra' || $role === 'operator_putri';
    }
}

if (!function_exists('is_operator_putra')) {
    /**
     * Check if current user is operator putra
     * 
     * @return bool TRUE if operator putra, FALSE otherwise
     */
    function is_operator_putra() {
        return get_user_role() === 'operator_putra';
    }
}

if (!function_exists('is_operator_putri')) {
    /**
     * Check if current user is operator putri
     * 
     * @return bool TRUE if operator putri, FALSE otherwise
     */
    function is_operator_putri() {
        return get_user_role() === 'operator_putri';
    }
}

if (!function_exists('get_user_gender')) {
    /**
     * Get current user gender
     * 
     * @return string|FALSE User gender or FALSE if not logged in
     */
    function get_user_gender() {
        $CI =& get_instance();
        return $CI->session->userdata('gender');
    }
}

if (!function_exists('can_access_gender')) {
    /**
     * Check if user can access feature with gender restriction
     * 
     * @param string $feature Feature to check
     * @param string $gender Required gender (L/P)
     * @return bool TRUE if can access, FALSE otherwise
     */
    function can_access_gender($feature, $gender) {
        $user_role = get_user_role();
        $user_gender = get_user_gender();
        
        // Admin dan keuangan bisa akses semua
        if ($user_role === 'admin' || $user_role === 'keuangan') {
            return can_access($feature);
        }
        
        // Check gender match untuk operator
        if ($user_gender !== $gender) {
            return FALSE;
        }
        
        return can_access($feature);
    }
}

if (!function_exists('has_role')) {
    /**
     * Check if current user has specific role
     * 
     * @param string|array $roles Role(s) to check
     * @return bool TRUE if user has role, FALSE otherwise
     */
    function has_role($roles) {
        $user_role = get_user_role();
        
        if (is_array($roles)) {
            return in_array($user_role, $roles);
        }
        
        return $user_role === $roles;
    }
}

if (!function_exists('can_access')) {
    /**
     * Check if current user can access specific feature
     * 
     * @param string $feature Feature to check
     * @return bool TRUE if can access, FALSE otherwise
     */
    function can_access($feature) {
        $user_role = get_user_role();
        
        // Define permissions for each role
        $permissions = array(
            'admin' => array(
                'user_management',
                'kantin_management',
                'menu_management',
                'pos_system',
                'stok_management',
                'santri_management',
                'tabungan_management',
                'laporan_comprehensive',
                'system_config',
                'cache_management',
                'batas_jajan_management'
            ),
            'keuangan' => array(
                'kantin_management',
                'menu_management',
                'pos_system',
                'stok_management',
                'santri_management',
                'tabungan_management',
                'laporan_comprehensive',
                'batas_jajan_management'
            ),
            'operator_putra' => array(
                'pos_system',
                'stok_management',
                'santri_management_putra',
                'kantin_management_putra',
                'riwayat_transaksi_putra'
            ),
            'operator_putri' => array(
                'pos_system',
                'stok_management',
                'santri_management_putri',
                'kantin_management_putri',
                'riwayat_transaksi_putri'
            )
        );
        
        if (!isset($permissions[$user_role])) {
            return FALSE;
        }
        
        return in_array($feature, $permissions[$user_role]);
    }
}

if (!function_exists('require_role')) {
    /**
     * Require specific role(s) - redirect if not authorized
     * 
     * @param string|array $roles Required role(s)
     * @param string $redirect_url URL to redirect if not authorized
     */
    function require_role($roles, $redirect_url = 'dashboard') {
        if (!has_role($roles)) {
            $CI =& get_instance();
            $CI->session->set_flashdata('error', 'Anda tidak memiliki akses untuk fitur ini');
            redirect($redirect_url);
        }
    }
}

if (!function_exists('require_permission')) {
    /**
     * Require specific permission - redirect if not authorized
     * 
     * @param string $feature Required feature
     * @param string $redirect_url URL to redirect if not authorized
     */
    function require_permission($feature, $redirect_url = 'dashboard') {
        if (!can_access($feature)) {
            $CI =& get_instance();
            $CI->session->set_flashdata('error', 'Anda tidak memiliki akses untuk fitur ini');
            redirect($redirect_url);
        }
    }
}

if (!function_exists('get_role_display_name')) {
    /**
     * Get display name for role
     * 
     * @param string $role Role name
     * @return string Display name
     */
    function get_role_display_name($role) {
        $display_names = array(
            'admin' => 'Administrator',
            'keuangan' => 'Keuangan',
            'operator_putra' => 'Operator Putra',
            'operator_putri' => 'Operator Putri'
        );
        
        return isset($display_names[$role]) ? $display_names[$role] : ucfirst($role);
    }
}

if (!function_exists('get_role_badge_class')) {
    /**
     * Get Bootstrap badge class for role
     * 
     * @param string $role Role name
     * @return string Badge class
     */
    function get_role_badge_class($role) {
        $badge_classes = array(
            'admin' => 'badge-primary',
            'keuangan' => 'badge-success',
            'operator_putra' => 'badge-info',
            'operator_putri' => 'badge-warning'
        );
        
        return isset($badge_classes[$role]) ? $badge_classes[$role] : 'badge-secondary';
    }
}

if (!function_exists('get_user_permissions')) {
    /**
     * Get all permissions for current user
     * 
     * @return array Array of permissions
     */
    function get_user_permissions() {
        $user_role = get_user_role();
        
        $permissions = array(
            'admin' => array(
                'user_management',
                'kantin_management',
                'menu_management',
                'pos_system',
                'stok_management',
                'santri_management',
                'tabungan_management',
                'laporan_comprehensive',
                'system_config',
                'cache_management',
                'batas_jajan_management'
            ),
            'keuangan' => array(
                'kantin_management',
                'menu_management',
                'pos_system',
                'stok_management',
                'santri_management',
                'tabungan_management',
                'laporan_comprehensive',
                'batas_jajan_management'
            ),
            'operator_putra' => array(
                'pos_system',
                'stok_management',
                'santri_management_putra',
                'kantin_management_putra'
            ),
            'operator_putri' => array(
                'pos_system',
                'stok_management',
                'santri_management_putri',
                'kantin_management_putri'
            )
        );
        
        return isset($permissions[$user_role]) ? $permissions[$user_role] : array();
    }
}

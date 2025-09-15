<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller untuk semua controller
 * Menangani authentication, model loading, dan helper functions
 */
class MY_Controller extends CI_Controller {
    
    protected $data = array();
    
    public function __construct() {
        parent::__construct();
        
        // Load common libraries dan helpers
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('error_handler');
        $this->load->helper('url');
        
        // Auto authentication check untuk semua controller
        // Kecuali Auth controller yang handle login
        if (get_class($this) !== 'Auth' && !$this->session->userdata('logged_in')) {
            // Check jika method ini dikecualikan dari authentication
            $excluded_methods = array(
                'get_transaksi_terbaru_ajax',
                'test_ajax'
            );
            
            $current_method = $this->router->method;
            if (!in_array($current_method, $excluded_methods)) {
                // Check jika request AJAX
                if ($this->input->is_ajax_request()) {
                    $this->output
                        ->set_status_header(401)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(array('error' => 'not_logged_in')));
                    exit;
                }
                // Check jika request JSON
                if ($this->input->get_request_header('Accept') === 'application/json') {
                    $this->output
                        ->set_status_header(401)
                        ->set_content_type('application/json')
                        ->set_output(json_encode(array('error' => 'not_logged_in')));
                    exit;
                }
                redirect('auth');
            }
        }
        
        // Set common data
        $this->data['page_title'] = 'Kantin Baru';
        $this->data['user'] = $this->session->userdata();
        $this->data['user_role'] = $this->session->userdata('role');
        $this->data['user_gender'] = $this->session->userdata('gender');
        $this->data['user_permissions'] = get_user_permissions();
    }
    
    /**
     * Load model dengan error handling
     */
    protected function load_model($model_name) {
        $this->load->model($model_name);
    }
    
    /**
     * Set flash message
     */
    protected function set_flash_message($result, $success_message = 'Berhasil', $error_message = 'Gagal') {
        if (is_array($result) && isset($result['success'])) {
            if ($result['success']) {
                $this->session->set_flashdata('success', $result['message'] ?: $success_message);
            } else {
                $this->session->set_flashdata('error', $result['message'] ?: $error_message);
            }
        } else {
            // Backward compatibility
            $this->session->set_flashdata('success', $success_message);
        }
    }
    
    /**
     * Get flash message
     */
    protected function get_flash_message($type) {
        return $this->session->flashdata($type);
    }
    
    /**
     * Set page title
     */
    protected function set_page_title($title) {
        $this->data['page_title'] = $title;
    }
    
    /**
     * Load admin template dengan data
     */
    protected function load_admin_template($view, $data = array()) {
        $this->data = array_merge($this->data, $data);
        $this->load->view('templates/admin_template', $this->data);
    }
    
    /**
     * Handle database error
     */
    protected function handle_database_error($error, $context = '') {
        $result = $this->error_handler->handle_database_error($error, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle validation error
     */
    protected function handle_validation_error($errors, $context = '') {
        $result = $this->error_handler->handle_validation_error($errors, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle upload error
     */
    protected function handle_upload_error($error, $context = '') {
        $result = $this->error_handler->handle_upload_error($error, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle file error
     */
    protected function handle_file_error($error, $context = '') {
        $result = $this->error_handler->handle_file_error($error, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle permission error
     */
    protected function handle_permission_error($context = '') {
        $result = $this->error_handler->handle_permission_error($context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle not found error
     */
    protected function handle_not_found_error($item = 'Data', $context = '') {
        $result = $this->error_handler->handle_not_found_error($item, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle general error
     */
    protected function handle_general_error($message, $error_code = 'GENERAL_ERROR', $context = '') {
        $result = $this->error_handler->handle_general_error($message, $error_code, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Handle success response
     */
    protected function handle_success($message = 'Berhasil', $data = array(), $context = '') {
        $result = $this->error_handler->handle_success($message, $data, $context);
        $this->set_flash_message($result);
        return $result;
    }
    
    /**
     * Success response untuk AJAX
     */
    protected function success_response($message = 'Berhasil', $data = array()) {
        $response = array(
            'success' => true,
            'message' => $message,
            'data' => $data
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    
    /**
     * Error response untuk AJAX
     */
    protected function error_response($message = 'Terjadi kesalahan', $data = array()) {
        $response = array(
            'success' => false,
            'message' => $message,
            'data' => $data
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    
    /**
     * Check if user has specific role
     */
    protected function has_role($roles) {
        return has_role($roles);
    }
    
    /**
     * Check if user can access specific feature
     */
    protected function can_access($feature) {
        return can_access($feature);
    }
    
    /**
     * Require specific role - redirect if not authorized
     */
    protected function require_role($roles, $redirect_url = 'dashboard') {
        require_role($roles, $redirect_url);
    }
    
    /**
     * Require specific permission - redirect if not authorized
     */
    protected function require_permission($feature, $redirect_url = 'dashboard') {
        require_permission($feature, $redirect_url);
    }
    
    /**
     * Check if user is admin
     */
    protected function is_admin() {
        return is_admin();
    }
    
    /**
     * Check if user is keuangan
     */
    protected function is_keuangan() {
        return is_keuangan();
    }
    
    /**
     * Check if user is operator
     */
    protected function is_operator() {
        return is_operator();
    }
    
    /**
     * Check if user is operator putra
     */
    protected function is_operator_putra() {
        return is_operator_putra();
    }
    
    /**
     * Check if user is operator putri
     */
    protected function is_operator_putri() {
        return is_operator_putri();
    }
    
    /**
     * Get user gender
     */
    protected function get_user_gender() {
        return get_user_gender();
    }
    
    /**
     * Check if user can access feature with gender restriction
     */
    protected function can_access_gender($feature, $gender) {
        return can_access_gender($feature, $gender);
    }
    
    /**
     * Get gender filter for database queries
     * Returns gender filter based on user role
     */
    protected function get_gender_filter() {
        $user_role = $this->data['user_role'];
        $user_gender = $this->data['user_gender'];
        
        // Admin dan keuangan bisa akses semua
        if ($user_role === 'admin' || $user_role === 'keuangan') {
            return null; // No filter
        }
        
        // Operator hanya bisa akses sesuai gender
        if ($user_role === 'operator_putra' || $user_role === 'operator_putri') {
            return $user_gender;
        }
        
        return null;
    }
    
    /**
     * Get kantin filter for database queries
     * Returns kantin ID filter based on user role and gender
     */
    protected function get_kantin_filter() {
        $user_role = $this->data['user_role'];
        $user_gender = $this->data['user_gender'];
        
        // Admin dan keuangan bisa akses semua
        if ($user_role === 'admin' || $user_role === 'keuangan') {
            return null; // No filter
        }
        
        // Operator hanya bisa akses kantin sesuai gender
        if ($user_role === 'operator_putra') {
            return 5; // Kantin Putra ID
        }
        
        if ($user_role === 'operator_putri') {
            return 6; // Kantin Putri ID
        }
        
        return null;
    }
}

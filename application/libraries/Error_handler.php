<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Error Handler Library
 * Menangani error handling secara konsisten di seluruh aplikasi
 */
class Error_handler {
    
    private $CI;
    
    public function __construct() {
        $this->CI =& get_instance();
    }
    
    /**
     * Handle database error
     */
    public function handle_database_error($error, $context = '') {
        $error_message = 'Database Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . $error);
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => 'Terjadi kesalahan database. Silakan coba lagi.',
            'error_code' => 'DB_ERROR',
            'context' => $context
        );
    }
    
    /**
     * Handle validation error
     */
    public function handle_validation_error($errors, $context = '') {
        $error_message = 'Validation Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . json_encode($errors));
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => 'Data tidak valid. Silakan periksa kembali.',
            'error_code' => 'VALIDATION_ERROR',
            'errors' => $errors,
            'context' => $context
        );
    }
    
    /**
     * Handle upload error
     */
    public function handle_upload_error($error, $context = '') {
        $error_message = 'Upload Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . $error);
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => 'Upload gagal: ' . $error,
            'error_code' => 'UPLOAD_ERROR',
            'context' => $context
        );
    }
    
    /**
     * Handle file operation error
     */
    public function handle_file_error($error, $context = '') {
        $error_message = 'File Operation Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . $error);
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => 'Operasi file gagal: ' . $error,
            'error_code' => 'FILE_ERROR',
            'context' => $context
        );
    }
    
    /**
     * Handle permission error
     */
    public function handle_permission_error($context = '') {
        $error_message = 'Permission Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': Access denied');
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => 'Anda tidak memiliki izin untuk melakukan operasi ini.',
            'error_code' => 'PERMISSION_ERROR',
            'context' => $context
        );
    }
    
    /**
     * Handle not found error
     */
    public function handle_not_found_error($item = 'Data', $context = '') {
        $error_message = 'Not Found Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . $item . ' not found');
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => $item . ' tidak ditemukan.',
            'error_code' => 'NOT_FOUND',
            'context' => $context
        );
    }
    
    /**
     * Handle general error
     */
    public function handle_general_error($message, $error_code = 'GENERAL_ERROR', $context = '') {
        $error_message = 'General Error';
        if ($context) {
            $error_message .= ' in ' . $context;
        }
        
        // Log error
        log_message('error', $error_message . ': ' . $message);
        
        // Return standardized response
        return array(
            'success' => false,
            'message' => $message,
            'error_code' => $error_code,
            'context' => $context
        );
    }
    
    /**
     * Handle success response
     */
    public function handle_success($message = 'Berhasil', $data = array(), $context = '') {
        return array(
            'success' => true,
            'message' => $message,
            'data' => $data,
            'context' => $context
        );
    }
    
    /**
     * Set flash message based on error type
     */
    public function set_flash_message($result, $success_message = 'Berhasil', $error_message = 'Gagal') {
        if ($result['success']) {
            $this->CI->session->set_flashdata('success', $result['message'] ?: $success_message);
        } else {
            $this->CI->session->set_flashdata('error', $result['message'] ?: $error_message);
        }
    }
    
    /**
     * Send JSON response
     */
    public function send_json_response($result, $status_code = 200) {
        $this->CI->output
            ->set_status_header($status_code)
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }
    
    /**
     * Log error with context
     */
    public function log_error($message, $context = '', $level = 'error') {
        $log_message = $message;
        if ($context) {
            $log_message = '[' . $context . '] ' . $message;
        }
        
        log_message($level, $log_message);
    }
    
    /**
     * Validate required fields
     */
    public function validate_required_fields($data, $required_fields, $context = '') {
        $errors = array();
        
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $errors[$field] = 'Field ' . $field . ' is required';
            }
        }
        
        if (!empty($errors)) {
            return $this->handle_validation_error($errors, $context);
        }
        
        return $this->handle_success('Validation passed', array(), $context);
    }
    
    /**
     * Sanitize input data
     */
    public function sanitize_input($data) {
        if (is_array($data)) {
            return array_map(array($this, 'sanitize_input'), $data);
        }
        
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}


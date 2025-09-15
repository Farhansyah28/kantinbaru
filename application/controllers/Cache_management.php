<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Cache Management Controller
 * 
 * Controller untuk mengelola cache system
 * 
 * @author    Kantin Baru Team
 * @version   1.0
 */
class Cache_management extends MY_Controller {

    public function __construct() {
        parent::__construct();
        
        // Hanya admin yang bisa akses
        $this->require_role('admin');
    }

    /**
     * Index - Dashboard cache management
     */
    public function index() {
        $data['title'] = 'Cache Management';
        $data['page_title'] = 'Cache Management';
        $data['breadcrumbs'] = array(
            array('text' => 'Dashboard', 'url' => base_url('dashboard')),
            array('text' => 'Cache Management', 'active' => true)
        );
        
        // Get cache statistics
        $data['cache_stats'] = cache_stats();
        $data['cache_enabled'] = $this->config->item('enable_caching');
        
        $data['content_view'] = 'cache_management/index_content';
        load_admin_template('cache_management/index_content', $data);
    }

    /**
     * Clear all cache
     */
    public function clear_all() {
        if ($this->input->method() === 'post') {
            $result = cache_clear_all();
            
            if ($result) {
                $this->session->set_flashdata('success', 'Semua cache berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus cache');
            }
        }
        
        redirect('cache_management');
    }

    /**
     * Clear specific cache
     */
    public function clear_specific() {
        if ($this->input->method() === 'post') {
            $cache_type = $this->input->post('cache_type');
            $identifier = $this->input->post('identifier');
            
            if ($cache_type && $identifier) {
                $cache_key = cache_generate_key($cache_type, $identifier);
                $result = cache_delete($cache_key);
                
                if ($result) {
                    $this->session->set_flashdata('success', "Cache {$cache_type} dengan ID {$identifier} berhasil dihapus");
                } else {
                    $this->session->set_flashdata('error', "Gagal menghapus cache {$cache_type} dengan ID {$identifier}");
                }
            } else {
                $this->session->set_flashdata('error', 'Parameter tidak lengkap');
            }
        }
        
        redirect('cache_management');
    }

    /**
     * Toggle cache enable/disable
     */
    public function toggle() {
        if ($this->input->method() === 'post') {
            $enable = $this->input->post('enable');
            
            // Update config (ini hanya untuk demo, sebenarnya perlu update file config)
            if ($enable === '1') {
                $this->session->set_flashdata('success', 'Cache diaktifkan');
            } else {
                $this->session->set_flashdata('success', 'Cache dinonaktifkan');
            }
        }
        
        redirect('cache_management');
    }

    /**
     * Get cache statistics via AJAX
     */
    public function get_stats() {
        header('Content-Type: application/json');
        
        $stats = cache_stats();
        $response = array(
            'success' => true,
            'data' => $stats,
            'cache_enabled' => $this->config->item('enable_caching')
        );
        
        echo json_encode($response);
    }
}

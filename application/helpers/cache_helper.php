<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Cache Helper
 * 
 * Helper functions untuk caching mechanism
 * 
 * @author    Kantin Baru Team
 * @version   1.0
 */

if (!function_exists('cache_get')) {
    /**
     * Get data from cache
     * 
     * @param string $key Cache key
     * @return mixed|FALSE Cache data or FALSE if not found
     */
    function cache_get($key) {
        $CI =& get_instance();
        
        // Check if caching is enabled
        if (!$CI->config->item('enable_caching')) {
            return FALSE;
        }
        
        // Check if cache driver is loaded
        if (!isset($CI->cache) || !is_object($CI->cache)) {
            log_message('error', 'Cache driver not loaded for key: ' . $key);
            return FALSE;
        }
        
        try {
            $result = $CI->cache->get($key);
            
            // Debug logging
            if ($CI->config->item('cache_debug')) {
                log_message('debug', "Cache GET: {$key} = " . ($result ? 'HIT' : 'MISS'));
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Cache GET Error: ' . $e->getMessage());
            return FALSE;
        }
    }
}

if (!function_exists('cache_set')) {
    /**
     * Set data to cache
     * 
     * @param string $key Cache key
     * @param mixed $data Data to cache
     * @param int $expires Cache expiration in seconds (default: 300)
     * @return bool Success status
     */
    function cache_set($key, $data, $expires = NULL) {
        $CI =& get_instance();
        
        // Check if caching is enabled
        if (!$CI->config->item('enable_caching')) {
            return FALSE;
        }
        
        // Check if cache driver is loaded
        if (!isset($CI->cache) || !is_object($CI->cache)) {
            log_message('error', 'Cache driver not loaded for key: ' . $key);
            return FALSE;
        }
        
        // Use default expiration if not specified
        if ($expires === NULL) {
            $expires = $CI->config->item('cache_default_expires');
        }
        
        try {
            $result = $CI->cache->save($key, $data, $expires);
            
            // Debug logging
            if ($CI->config->item('cache_debug')) {
                log_message('debug', "Cache SET: {$key} (expires: {$expires}s) = " . ($result ? 'SUCCESS' : 'FAILED'));
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Cache SET Error: ' . $e->getMessage());
            return FALSE;
        }
    }
}

if (!function_exists('cache_delete')) {
    /**
     * Delete data from cache
     * 
     * @param string $key Cache key
     * @return bool Success status
     */
    function cache_delete($key) {
        $CI =& get_instance();
        
        // Check if caching is enabled
        if (!$CI->config->item('enable_caching')) {
            return FALSE;
        }
        
        // Check if cache driver is loaded
        if (!isset($CI->cache) || !is_object($CI->cache)) {
            log_message('error', 'Cache driver not loaded for key: ' . $key);
            return FALSE;
        }
        
        try {
            $result = $CI->cache->delete($key);
            
            // Debug logging
            if ($CI->config->item('cache_debug')) {
                log_message('debug', "Cache DELETE: {$key} = " . ($result ? 'SUCCESS' : 'FAILED'));
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Cache DELETE Error: ' . $e->getMessage());
            return FALSE;
        }
    }
}

if (!function_exists('cache_clear_all')) {
    /**
     * Clear all cache
     * 
     * @return bool Success status
     */
    function cache_clear_all() {
        $CI =& get_instance();
        
        try {
            $result = $CI->cache->clean();
            
            // Debug logging
            if ($CI->config->item('cache_debug')) {
                log_message('debug', "Cache CLEAR ALL = " . ($result ? 'SUCCESS' : 'FAILED'));
            }
            
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Cache CLEAR ALL Error: ' . $e->getMessage());
            return FALSE;
        }
    }
}

if (!function_exists('cache_stats')) {
    /**
     * Get cache statistics
     * 
     * @return array|FALSE Cache statistics or FALSE on error
     */
    function cache_stats() {
        $CI =& get_instance();
        
        try {
            return $CI->cache->cache_info();
        } catch (Exception $e) {
            log_message('error', 'Cache STATS Error: ' . $e->getMessage());
            return FALSE;
        }
    }
}

if (!function_exists('cache_generate_key')) {
    /**
     * Generate cache key with prefix
     * 
     * @param string $prefix Key prefix
     * @param mixed $identifier Unique identifier
     * @return string Generated cache key
     */
    function cache_generate_key($prefix, $identifier) {
        return $prefix . '_' . md5(serialize($identifier));
    }
}

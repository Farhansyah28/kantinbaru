<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('load_admin_template')) {
    function load_admin_template($content_view, $data = array()) {
        $CI =& get_instance();

        // Set default data
        $data['content_view'] = $content_view;

        // Load the template
        $CI->load->view('templates/admin_template', $data);
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($angka, $prefix = 'Rp ') {
        return $prefix . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('rupiah_input_script')) {
    function rupiah_input_script() {
        return "
<script>
function formatRupiahInput(input) {
    // Hapus semua karakter selain angka
    let value = input.value.replace(/[^0-9]/g, '');
    
    // Format sebagai Rupiah
    if (value) {
        value = parseInt(value).toLocaleString('id-ID');
    }
    
    // Set nilai input
    input.value = value;
    
    // Simpan nilai asli (angka saja) di attribute data
    input.setAttribute('data-value', input.value.replace(/[^0-9]/g, ''));
}

function initRupiahInputs() {
    // Cari semua input dengan class rupiah-input
    const rupiahInputs = document.querySelectorAll('.rupiah-input');
    
    rupiahInputs.forEach(function(input) {
        // Format saat halaman load
        if (input.value) {
            formatRupiahInput(input);
        }
        
        // Format saat user mengetik
        input.addEventListener('input', function() {
            formatRupiahInput(this);
        });
        
        // Format saat focus keluar
        input.addEventListener('blur', function() {
            formatRupiahInput(this);
        });
    });
}

// Jalankan saat DOM ready
document.addEventListener('DOMContentLoaded', initRupiahInputs);

// Untuk form yang dimuat secara dinamis (jika ada)
function refreshRupiahInputs() {
    initRupiahInputs();
}
</script>
        ";
    }
}

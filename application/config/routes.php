<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Tabungan CRUD Routes
$route['tabungan/create'] = 'tabungan_crud/create';
$route['tabungan/edit/(:num)'] = 'tabungan_crud/edit/$1';
$route['tabungan/delete/(:num)'] = 'tabungan_crud/delete/$1';
$route['tabungan/view/(:num)'] = 'tabungan_crud/view/$1';

// Tabungan Transaction Routes
$route['tabungan/setoran'] = 'tabungan_transaction/setoran';
$route['tabungan/penarikan'] = 'tabungan_transaction/penarikan';
$route['tabungan/penarikan_massal'] = 'tabungan/penarikan_massal';

// Tabungan AJAX Routes
$route['tabungan/riwayat_ajax'] = 'tabungan/riwayat_ajax';
$route['tabungan/delete_transaksi'] = 'tabungan/delete_transaksi_tabungan';

// Santri Routes
$route['santri/view/(:num)'] = 'santri/view/$1';

// Kantin POS Routes
$route['kantin/pos'] = 'kantin_pos/pos';
$route['kantin/process_transaction'] = 'kantin_pos/process_transaction';
$route['kantin/get_all_santri'] = 'kantin_pos/get_all_santri';
$route['kantin/get_santri_info'] = 'kantin_pos/get_santri_info';
$route['kantin/get_pembeli_by_kantin'] = 'kantin_pos/get_pembeli_by_kantin';
$route['kantin/get_riwayat_pembelian'] = 'kantin_pos/get_riwayat_pembelian';
$route['kantin/get_riwayat_pembelian_hari_ini'] = 'kantin_pos/get_riwayat_pembelian_hari_ini';

// Kantin Menu Routes
$route['kantin/menu'] = 'kantin_menu/menu';
$route['kantin/create_menu'] = 'kantin_menu/create_menu';
$route['kantin/store_menu'] = 'kantin_menu/store_menu';
$route['kantin/edit_menu/(:num)'] = 'kantin_menu/edit_menu/$1';
$route['kantin/update_menu'] = 'kantin_menu/update_menu';
$route['kantin/delete_menu/(:num)'] = 'kantin_menu/delete_menu/$1';
$route['kantin/get_menu_by_kantin'] = 'kantin_menu/get_menu_by_kantin';
$route['kantin/update_harga_jual_batch'] = 'kantin_menu/update_harga_jual_batch';
$route['kantin/update_harga_batch'] = 'kantin_menu/update_harga_batch';
$route['kantin/search_pemilik'] = 'kantin/search_pemilik';

// Kantin Stok Routes
$route['kantin/stok'] = 'kantin_stok/stok';
$route['kantin/update_stok'] = 'kantin_stok/update_stok';

// Kantin Riwayat Stok Routes
$route['kantin/riwayat_stok'] = 'kantin_riwayat_stok/riwayat_stok';
$route['kantin/filter_riwayat'] = 'kantin_riwayat_stok/filter_riwayat';

// Kantin Batas Jajan Routes
$route['kantin/batas_jajan'] = 'kantin_batas_jajan/batas_jajan';
$route['kantin/update_batas_jajan'] = 'kantin_batas_jajan/update_batas_jajan';

// Kantin Riwayat Transaksi Routes
$route['kantin/riwayat_transaksi'] = 'kantin/riwayat_transaksi';
$route['kantin/riwayat_transaksi_ajax'] = 'kantin/riwayat_transaksi_ajax';
$route['kantin/delete_transaksi'] = 'kantin/delete_transaksi';
$route['kantin/test_ajax'] = 'kantin/test_ajax';

// Laporan Export PDF Routes
$route['laporan/export_pdf_mingguan'] = 'laporan/export_pdf_mingguan';
$route['laporan/export_pdf_bulanan'] = 'laporan/export_pdf_bulanan';

// Dashboard AJAX Routes
$route['dashboard/get_transaksi_terbaru_ajax'] = 'dashboard/get_transaksi_terbaru_ajax';

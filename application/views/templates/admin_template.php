<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($title) ? $title : 'Dashboard'; ?> - Kantin Baru</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏦</text></svg>">

  <!-- Google Font: Source Sans Pro (CDN) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:ital,wght@0,200;0,300;0,400;0,600;0,700;0,900;1,200;1,300;1,400;1,600;1,700;1,900&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css'); ?>">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/select2/css/select2.min.css'); ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css'); ?>">
  <!-- DataTables Buttons -->
  <link rel="stylesheet" href="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css'); ?>">
  <!-- Chart.js - Only load when needed -->
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url('assets/adminlte/dist/css/adminlte.min.css'); ?>">

  <style>
    body {
      overflow-x: hidden;
    }
    .wrapper {
      min-height: 100vh;
    }
    .content-wrapper {
      overflow-x: hidden;
    }
    
    /* Custom font size untuk angka/rupiah di dashboard */
    .small-box .inner h3 {
      font-size: 1.8rem !important;
      font-weight: 600;
    }
    
    /* Font size untuk angka di tabel */
    .table td {
      font-size: 0.9rem;
    }
    
    /* Font size untuk angka rupiah di statistik */
    .text-success, .text-info {
      font-size: 1rem !important;
    }
    
    /* Font size untuk angka di top menu */
    .text-success.font-weight-bold {
      font-size: 0.9rem !important;
    }
    
    /* Font size untuk angka di tabel stok rendah */
    .table-sm td {
      font-size: 0.85rem;
    }
    
    /* Responsive font size untuk mobile */
    @media (max-width: 768px) {
      .small-box .inner h3 {
        font-size: 1.5rem !important;
      }
      .text-success, .text-info {
        font-size: 0.9rem !important;
      }
    }
  </style>

  <?php if(isset($styles)): ?>
    <?php foreach($styles as $style): ?>
      <link rel="stylesheet" href="<?php echo $style; ?>">
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed <?php echo $this->session->userdata('sidebar_collapsed') ? 'sidebar-collapse' : ''; ?>">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?php echo base_url('dashboard'); ?>" class="nav-link">Home</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="fas fa-user"></i> <?php echo $this->session->userdata('username'); ?>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <a href="<?php echo base_url('auth/logout'); ?>" class="dropdown-item">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo base_url('dashboard'); ?>" class="brand-link">
      <img src="<?php echo base_url('assets/adminlte/dist/img/AdminLTELogo.png'); ?>" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8; width: 25px; height: 25px;">
      <span class="brand-text font-weight-light" style="font-size: 0.9rem;">Kantin Baru</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-2 pb-2 mb-2 d-flex">
        <div class="image">
          <img src="<?php echo base_url('assets/images/profilefoto.jpg'); ?>" class="img-circle elevation-2" alt="User Image" style="width: 30px; height: 30px;">
        </div>
        <div class="info">
          <a href="#" class="d-block" style="font-size: 0.85rem;"><?php echo $this->session->userdata('username'); ?></a>
          <span class="badge <?php echo get_role_badge_class($this->session->userdata('role')); ?> badge-sm" style="font-size: 0.7rem;">
            <?php echo get_role_display_name($this->session->userdata('role')); ?>
          </span>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-1">
        <ul class="nav nav-pills nav-sidebar flex-column nav-compact" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <?php if (!is_operator()): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('dashboard'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-tachometer-alt text-sm"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (can_access('user_management')): ?>
          <li class="nav-header text-sm">MASTER DATA</li>
          <li class="nav-item">
            <a href="<?php echo base_url('user_management'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'user_management' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users text-sm"></i>
              <p>Daftar User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('user_management/create'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'create') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-plus text-sm"></i>
              <p>Tambah User</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if ((can_access('santri_management') || can_access('santri_management_putra') || can_access('santri_management_putri')) && !is_operator()): ?>
          <li class="nav-header text-sm">DATA SANTRI</li>
          <li class="nav-item">
            <a href="<?php echo base_url('santri'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'santri' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-graduate text-sm"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Daftar Santri Putra
                <?php elseif (is_operator_putri()): ?>
                  Daftar Santri Putri
                <?php else: ?>
                  Daftar Santri
                <?php endif; ?>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('santri/create'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'create') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-plus text-sm"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Tambah Santri Putra
                <?php elseif (is_operator_putri()): ?>
                  Tambah Santri Putri
                <?php else: ?>
                  Tambah Santri
                <?php endif; ?>
              </p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (can_access('santri_management')): ?>
          <li class="nav-header text-sm">DATA USTADZ</li>
          <li class="nav-item">
            <a href="<?php echo base_url('ustadz'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'ustadz' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-chalkboard-teacher text-sm"></i>
              <p>Daftar Ustadz/Ustadzah</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('ustadz/create'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'create') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-user-plus text-sm"></i>
              <p>Tambah Ustadz/Ustadzah</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (can_access('tabungan_management')): ?>
          <li class="nav-header text-sm">TABUNGAN</li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'tabungan' && $this->uri->segment(2) == '') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-piggy-bank text-sm"></i>
              <p>Daftar Tabungan</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/setoran'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'setoran') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-plus-circle text-sm"></i>
              <p>Setoran</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/penarikan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'penarikan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-minus-circle text-sm"></i>
              <p>Penarikan</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/penarikan_massal_v2'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'penarikan_massal_v2') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-users text-sm"></i>
              <p>Penarikan Massal</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/transfer_santri'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'transfer_santri') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-exchange-alt text-sm"></i>
              <p>Transfer Antar Santri</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/transfer'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'transfer') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-arrows-alt-h text-sm"></i>
              <p>Transfer Kategori</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('tabungan/riwayat'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(2) == 'riwayat') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-history text-sm"></i>
              <p>Riwayat Tabungan</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (can_access('kantin_management') || can_access('kantin_management_putra') || can_access('kantin_management_putri') || can_access('pos_system') || can_access('stok_management')): ?>
          <li class="nav-header text-sm">
            <?php if (is_operator_putra()): ?>
              KANTIN PUTRA
            <?php elseif (is_operator_putri()): ?>
              KANTIN PUTRI
            <?php else: ?>
              KANTIN
            <?php endif; ?>
          </li>
          <?php if (can_access('pos_system')): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/pos'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'pos') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-cash-register text-sm"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  POS Kantin Putra
                <?php elseif (is_operator_putri()): ?>
                  POS Kantin Putri
                <?php else: ?>
                  POS (Point of Sales)
                <?php endif; ?>
              </p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (can_access('kantin_management') || can_access('kantin_management_putra') || can_access('kantin_management_putri')): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/menu'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'menu') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-utensils text-sm"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Menu Kantin Putra
                <?php elseif (is_operator_putri()): ?>
                  Menu Kantin Putri
                <?php else: ?>
                  Menu Kantin
                <?php endif; ?>
              </p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (can_access('stok_management')): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/stok'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'stok') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-boxes"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Management Stok Putra
                <?php elseif (is_operator_putri()): ?>
                  Management Stok Putri
                <?php else: ?>
                  Management Stok
                <?php endif; ?>
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/riwayat_stok'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'riwayat_stok') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-history text-sm"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Riwayat Stok Putra
                <?php elseif (is_operator_putri()): ?>
                  Riwayat Stok Putri
                <?php else: ?>
                  Riwayat Stok
                <?php endif; ?>
              </p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (in_array($this->session->userdata('role'), ['admin', 'keuangan', 'operator_putra', 'operator_putri'])): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/riwayat_transaksi'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'riwayat_transaksi') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-receipt"></i>
              <p>
                <?php if (is_operator_putra()): ?>
                  Riwayat Transaksi Kantin Putra
                <?php elseif (is_operator_putri()): ?>
                  Riwayat Transaksi Kantin Putri
                <?php else: ?>
                  Riwayat Transaksi Kantin
                <?php endif; ?>
              </p>
            </a>
          </li>
          <?php endif; ?>
          <?php if (can_access('batas_jajan_management')): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('kantin/batas_jajan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'kantin' && $this->uri->segment(2) == 'batas_jajan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-stopwatch"></i>
              <p>Batas Jajan Harian</p>
            </a>
          </li>
          <?php endif; ?>
          <?php endif; ?>
          
          <?php if (can_access('laporan_comprehensive')): ?>
          <li class="nav-header text-sm">PEMBUKUAN</li>
          <li class="nav-item">
            <a href="<?php echo base_url('pembukuan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'pembukuan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-book"></i>
              <p>Pembukuan</p>
            </a>
          </li>
          <li class="nav-header text-sm">LAPORAN</li>
          <li class="nav-item">
            <a href="<?php echo base_url('laporan/harian'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'laporan' && $this->uri->segment(2) == 'harian') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-calendar-day"></i>
              <p>Laporan Harian</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('laporan/mingguan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'laporan' && $this->uri->segment(2) == 'mingguan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-calendar-week"></i>
              <p>Laporan Mingguan</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?php echo base_url('laporan/bulanan'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'laporan' && $this->uri->segment(2) == 'bulanan') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Laporan Bulanan</p>
            </a>
          </li>
          <?php endif; ?>
          
          <?php if (can_access('system_config') || can_access('cache_management')): ?>
          <li class="nav-header text-sm">SISTEM</li>
          <?php if (can_access('cache_management')): ?>
          <li class="nav-item">
            <a href="<?php echo base_url('cache_management'); ?>" class="nav-link text-sm <?php echo ($this->uri->segment(1) == 'cache_management') ? 'active' : ''; ?>">
              <i class="nav-icon fas fa-database"></i>
              <p>Cache Management</p>
            </a>
          </li>
          <?php endif; ?>
          <?php endif; ?>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>">Home</a></li>
              <?php if(isset($breadcrumbs)): ?>
                <?php foreach($breadcrumbs as $breadcrumb): ?>
                  <li class="breadcrumb-item <?php echo isset($breadcrumb['active']) && $breadcrumb['active'] ? 'active' : ''; ?>">
                    <?php if(isset($breadcrumb['url'])): ?>
                      <a href="<?php echo $breadcrumb['url']; ?>"><?php echo $breadcrumb['text']; ?></a>
                    <?php else: ?>
                      <?php echo $breadcrumb['text']; ?>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li class="breadcrumb-item active"><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></li>
              <?php endif; ?>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <?php if($this->session->flashdata('success')): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
          </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('warning')): ?>
          <div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-exclamation-triangle"></i> <?php echo $this->session->flashdata('warning'); ?>
          </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('info')): ?>
          <div class="alert alert-info alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-info"></i> <?php echo $this->session->flashdata('info'); ?>
          </div>
        <?php endif; ?>

        <?php $this->load->view($content_view); ?>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2025 <a href="#">Kantin Baru</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0.0
    </div>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="<?php echo base_url('assets/adminlte/plugins/jquery/jquery.min.js'); ?>"></script>

<!-- Initialize POS if function exists -->
<script>
  if (typeof window.jQueryPosReady === 'function') {
    window.jQueryPosReady();
  }
</script>

<!-- Auto-focus dan sidebar state untuk operator -->
<script>
$(document).ready(function() {
    // Auto-collapse sidebar untuk operator
    var isOperator = <?php echo (is_operator_putra() || is_operator_putri()) ? 'true' : 'false'; ?>;
    var sidebarCollapsed = <?php echo $this->session->userdata('sidebar_collapsed') ? 'true' : 'false'; ?>;
    
    if (isOperator && sidebarCollapsed) {
        // Sidebar sudah collapsed dari session
        $('body').addClass('sidebar-collapse');
        
        // Auto-focus ke POS card jika di halaman POS
        if (window.location.href.includes('kantin/pos')) {
            setTimeout(function() {
                // Focus ke card POS utama
                var posCard = $('.card:contains("POS")').first();
                if (posCard.length > 0) {
                    posCard[0].scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                    
                    // Highlight card untuk menarik perhatian
                    posCard.addClass('border-primary');
                    setTimeout(function() {
                        posCard.removeClass('border-primary');
                    }, 2000);
                }
                
                // Focus ke input pertama di POS
                var firstInput = $('input[type="text"], input[type="number"], select').first();
                if (firstInput.length > 0) {
                    firstInput.focus();
                }
            }, 1000);
        }
    }
    
    // Toggle sidebar state saat diklik
    $('[data-widget="pushmenu"]').on('click', function() {
        setTimeout(function() {
            var isCollapsed = $('body').hasClass('sidebar-collapse');
            // Update session state via AJAX
            $.post('<?php echo base_url("auth/toggle_sidebar"); ?>', {
                collapsed: isCollapsed
            });
        }, 100);
    });
});
</script>

<!-- jQuery Validation -->
<script src="<?php echo base_url('assets/adminlte/plugins/jquery-validation/jquery.validate.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/jquery-validation/additional-methods.min.js'); ?>"></script>
<!-- Bootstrap -->
<script src="<?php echo base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- Select2 -->
<script src="<?php echo base_url('assets/adminlte/plugins/select2/js/select2.full.min.js'); ?>"></script>
<!-- DataTables -->
<script src="<?php echo base_url('assets/adminlte/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<!-- DataTables Buttons -->
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/datatables-buttons/js/buttons.colVis.min.js'); ?>"></script>
<!-- JSZip for Excel export -->
<script src="<?php echo base_url('assets/adminlte/plugins/jszip/jszip.min.js'); ?>"></script>
<!-- PDFMake for PDF export -->
<script src="<?php echo base_url('assets/adminlte/plugins/pdfmake/pdfmake.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/adminlte/plugins/pdfmake/vfs_fonts.js'); ?>"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url('assets/adminlte/dist/js/adminlte.js'); ?>"></script>

<?php if(isset($scripts)): ?>
  <?php foreach($scripts as $script): ?>
    <script src="<?php echo $script; ?>"></script>
  <?php endforeach; ?>
<?php endif; ?>

<?php if(isset($inline_scripts)): ?>
  <script>
    <?php echo $inline_scripts; ?>
  </script>
<?php endif; ?>

<!-- Back to Top Button -->
<button id="backToTop" class="back-to-top" title="Kembali ke Atas">
  <i class="fas fa-chevron-up"></i>
</button>

<style>
/* Back to Top Button Styles */
.back-to-top {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 50px;
  height: 50px;
  background: linear-gradient(135deg, #007bff, #0056b3);
  color: white;
  border: none;
  border-radius: 50%;
  cursor: pointer;
  font-size: 18px;
  box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
  transition: all 0.2s ease;
  z-index: 1000;
  opacity: 0;
  visibility: hidden;
  transform: translateY(20px);
}

.back-to-top:hover {
  background: linear-gradient(135deg, #0056b3, #004085);
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0, 123, 255, 0.4);
}

.back-to-top:active {
  transform: translateY(0);
}

.back-to-top.show {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

/* Mobile responsive */
@media (max-width: 768px) {
  .back-to-top {
    width: 45px;
    height: 45px;
    bottom: 15px;
    right: 15px;
    font-size: 16px;
  }
}

/* Animation for smooth scroll */
html {
  scroll-behavior: smooth;
}
</style>

<script>
$(document).ready(function() {
  // Back to top button functionality
  var backToTopButton = $('#backToTop');
  
  // Show/hide button based on scroll position
  $(window).scroll(function() {
    if ($(this).scrollTop() > 300) {
      backToTopButton.addClass('show');
    } else {
      backToTopButton.removeClass('show');
    }
  });
  
  // Instant scroll to top when clicked
  backToTopButton.off('click').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    
    // Instant scroll to top
    $('html, body').scrollTop(0);
    
    return false;
  });
  
  // Add hover effect
  backToTopButton.hover(
    function() {
      $(this).css('transform', 'translateY(-2px)');
    },
    function() {
      $(this).css('transform', 'translateY(0)');
    }
  );
});
</script>

</body>
</html>

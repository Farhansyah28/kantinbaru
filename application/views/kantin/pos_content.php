<!-- POS Kantin Content -->
<div class="row">
  <div class="col-12">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-check"></i> <?php echo $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <i class="icon fas fa-ban"></i> <?php echo $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <?php if (is_operator_putra()): ?>
            <i class="fas fa-store text-primary"></i> POS Kantin Putra
          <?php elseif (is_operator_putri()): ?>
            <i class="fas fa-store text-warning"></i> POS Kantin Putri
          <?php else: ?>
            <i class="fas fa-store"></i> Point of Sales Kantin
          <?php endif; ?>
        </h3>
      </div>
      <div class="card-body">
        <style>
          .menu-card.available:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.2s ease;
          }
          .menu-card.available:active {
            transform: translateY(0);
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
          }
          .menu-card.clicked {
            animation: clickFeedback 0.15s ease;
          }
          @keyframes clickFeedback {
            0% { transform: scale(1); }
            50% { transform: scale(0.95); }
            100% { transform: scale(1); }
          }
          .menu-card.unavailable {
            background-color: #f8f9fa !important;
          }
          .menu-card .card-body {
            transition: all 0.2s ease;
            min-height: 100px;
            padding: 0.5rem !important;
          }
          .menu-card .card {
            margin-bottom: 0.25rem;
          }
          .card-body {
            padding: 0.75rem;
          }
          .form-control-sm {
            font-size: 0.875rem;
          }
          .table-sm th, .table-sm td {
            padding: 0.25rem;
            font-size: 0.875rem;
          }
          
          /* Styling untuk tabel riwayat */
          #riwayatTable th {
            background-color: #f8f9fa;
            font-weight: bold;
          }
          
          #riwayatTable td {
            vertical-align: middle;
          }
          
          .detail-menu {
            max-width: 300px;
            word-wrap: break-word;
          }
          
          .detail-menu div {
            border-bottom: 1px solid #f0f0f0;
            padding: 3px 0;
          }
          
          .detail-menu div:last-child {
            border-bottom: none;
          }
          
          .total-amount {
            font-size: 16px;
            font-weight: bold;
          }
        </style>
        <form id="posForm">
          <!-- Compact Form Controls -->
          <div class="row mb-3">
            <div class="col-lg-3 col-md-6">
              <div class="form-group mb-2">
                <?php if (is_operator_putra() || is_operator_putri()): ?>
                  <!-- Untuk Operator: Tampilkan kantin yang sudah ditentukan -->
                  <label class="small">Kantin</label>
                  <div class="form-control form-control-sm bg-light d-flex align-items-center">
                    <i class="fas fa-store text-primary mr-2"></i>
                    <span class="font-weight-bold">
                      <?php if (is_operator_putra()): ?>
                        Kantin Putra
                      <?php elseif (is_operator_putri()): ?>
                        Kantin Putri
                      <?php endif; ?>
                    </span>
                  </div>
                  <input type="hidden" id="kantin_id" name="kantin_id" value="<?php echo is_operator_putra() ? 5 : 6; ?>">
                <?php else: ?>
                  <!-- Untuk Admin/Keuangan: Tampilkan dropdown -->
                  <label for="kantin_id" class="small">Kantin</label>
                  <select class="form-control form-control-sm" id="kantin_id" name="kantin_id" required>
                    <option value="">Pilih Kantin</option>
                    <?php foreach ($kantins as $kantin): ?>
                      <option value="<?php echo $kantin->id; ?>"><?php echo $kantin->nama; ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="form-group mb-2">
                <label for="tipe_pembeli" class="small">
                  <?php if (is_operator_putra()): ?>
                    Tipe Pembeli (Putra)
                  <?php elseif (is_operator_putri()): ?>
                    Tipe Pembeli (Putri)
                  <?php else: ?>
                    Tipe Pembeli
                  <?php endif; ?>
                </label>
                <select class="form-control form-control-sm" id="tipe_pembeli" name="tipe_pembeli" required>
                  <option value="Santri" selected>
                    <?php if (is_operator_putra()): ?>
                      Santri Putra
                    <?php elseif (is_operator_putri()): ?>
                      Santri Putri
                    <?php else: ?>
                      Santri
                    <?php endif; ?>
                  </option>
                  <option value="Ustadz">Ustadz/Ustadzah</option>
                </select>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="form-group mb-2">
                <label for="pembeli_id" class="small">
                  <?php if (is_operator_putra()): ?>
                    Santri Putra
                  <?php elseif (is_operator_putri()): ?>
                    Santri Putri
                  <?php else: ?>
                    Pembeli
                  <?php endif; ?>
                </label>
                <select class="form-control form-control-sm" id="pembeli_id" name="pembeli_id" required disabled>
                  <option value="">Pilih Pembeli</option>
                </select>
                <div id="saldoDisplay" class="mt-1"></div>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="form-group mb-2">
                <label for="metode_pembayaran" class="small">Pembayaran</label>
                <select class="form-control form-control-sm" id="metode_pembayaran" name="metode_pembayaran" required disabled>
                  <option value="">Pilih Metode</option>
                  <option value="saldo_jajan">Saldo Jajan</option>
                  <option value="tunai">Tunai</option>
                </select>
                <div id="batasDisplay" class="mt-1"></div>
              </div>
            </div>
          </div>

          <!-- Main Content Area -->
          <div class="row">
            <!-- Menu Section -->
            <div class="col-lg-8">
              <div class="card h-100">
                <div class="card-header py-2">
                  <div class="d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">Daftar Menu</h6>
                    <div class="input-group input-group-sm" style="width: 200px;">
                      <input type="text" class="form-control" id="menuSearch" placeholder="Cari menu..." disabled>
                      <div class="input-group-append">
                        <button class="btn btn-secondary btn-sm" type="button" id="clearSearch">
                          <i class="fas fa-times"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-body p-2" style="max-height: 400px; overflow-y: auto;">
                  <div id="menuContainer" class="row">
                    <div class="col-12">
                      <p class="text-muted small">Pilih kantin terlebih dahulu untuk melihat menu</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Cart Section -->
            <div class="col-lg-4">
              <div class="card h-100">
                <div class="card-header py-2">
                  <h6 class="mb-0">Keranjang Belanja</h6>
                </div>
                <div class="card-body p-2" style="max-height: 400px; overflow-y: auto;">
                  <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-2" id="cartTable">
                      <thead class="thead-light">
                        <tr>
                          <th class="small">Menu</th>
                          <th class="small">Qty</th>
                          <th class="small">Hapus</th>
                        </tr>
                      </thead>
                      <tbody id="cartBody">
                        <tr>
                          <td colspan="3" class="text-center small">Keranjang kosong</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="border-top pt-2">
                    <div class="d-flex justify-content-between mb-2">
                      <strong class="small">Total:</strong>
                      <strong id="totalAmount" class="text-primary">Rp 0</strong>
                    </div>
                    <div class="d-grid gap-2">
                      <button type="button" class="btn btn-success btn-sm" id="processBtn" disabled>
                        <i class="fas fa-cash-register"></i> Proses
                      </button>
                      <button type="button" class="btn btn-secondary btn-sm" id="clearBtn">
                        <i class="fas fa-trash"></i> Clear
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Tabel Riwayat Pembelian/POS -->
<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Riwayat Pembelian Hari Ini <small class="text-muted">(10 transaksi terbaru)</small></h3>
        <div class="card-tools">
          <button type="button" class="btn btn-tool" data-card-widget="refresh" onclick="loadRiwayatPembelian()">
            <i class="fas fa-sync-alt"></i>
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped" id="riwayatTable">
            <thead>
              <tr>
                <th>No</th>
                <th>Waktu</th>
                <th>Pembeli</th>
                <th>Kantin</th>
                <th>Detail Menu</th>
                <th>Total</th>
                <th>Metode</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="riwayatBody">
              <tr>
                <td colspan="8" class="text-center">Memuat data...</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>


<!-- Modal untuk konfirmasi -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Transaksi</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin memproses transaksi ini?</p>
        <div id="transactionSummary"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="confirmProcess">Ya, Proses</button>
      </div>
    </div>
  </div>
</div>

<script>
// Wait for jQuery to be available
(function() {
  function initPOS() {
    if (typeof jQuery === 'undefined') {
      setTimeout(initPOS, 100);
      return;
    }

    $(document).ready(function() {
      let cart = [];
      let selectedMenu = [];
      let currentMenuData = []; // Store current menu data for search
      let currentPage = 1;
      const itemsPerPage = 8;

      // Event listener untuk kantin
      $('#kantin_id').change(function() {
    const kantinId = $(this).val();
    if (kantinId) {
      loadMenu(kantinId);
    } else {
      $('#menuContainer').html('<div class="col-12"><p class="text-muted">Pilih kantin terlebih dahulu untuk melihat menu</p></div>');
      currentMenuData = [];
      $('#menuSearch').val('').prop('disabled', true);
    }
  });

      // Auto-load menu untuk operator (kantin sudah ditentukan)
      <?php if (is_operator_putra() || is_operator_putri()): ?>
      $(document).ready(function() {
        const kantinId = $('#kantin_id').val();
        if (kantinId) {
          loadMenu(kantinId);
          // Auto-load pembeli dengan tipe Santri (default)
          loadPembeli('Santri');
          // Set metode pembayaran otomatis
          $('#metode_pembayaran').val('saldo_jajan');
        }
      });
      <?php endif; ?>

  // Event listener untuk tipe pembeli
  $('#tipe_pembeli').change(function() {
        const tipe = $(this).val();
        const pembeliSelect = $('#pembeli_id');

        // Reset semua field terkait
        pembeliSelect.prop('disabled', true).html('<option value="">Memuat...</option>');
        $('#saldoDisplay').html('<small class="text-muted">Saldo Jajan: Tidak tersedia</small>');
        $('#batasDisplay').html('<small class="text-muted">Batas Harian: Rp 0</small>');

        // Tipe pembeli selalu ada (tidak ada opsi kosong)
        loadPembeli(tipe);
        // Set metode pembayaran otomatis
        if (tipe === 'Santri') {
          $('#metode_pembayaran').val('saldo_jajan');
        } else if (tipe === 'Ustadz') {
          $('#metode_pembayaran').val('tunai');
        }
  });

  // Event listener untuk search menu
  $('#menuSearch').on('input', function() {
    const searchTerm = $(this).val().toLowerCase().trim();
    filterMenu(searchTerm);
  });

  // Clear search button
  $('#clearSearch').click(function() {
    $('#menuSearch').val('');
    filterMenu('');
  });

  function loadMenu(kantinId) {
    // Load menu directly from PHP data (no AJAX needed)
    const allMenu = <?php echo json_encode($menu_kantin ?: []); ?>;
    currentMenuData = allMenu.filter(menu => menu.kantin_id == kantinId || !menu.kantin_id);

    currentPage = 1; // Reset to first page
    displayMenu(currentMenuData, true);
    $('#menuSearch').prop('disabled', false);
  }

  function filterMenu(searchTerm) {
    if (!currentMenuData.length) return;

    let filteredMenu;
    if (searchTerm === '') {
      filteredMenu = currentMenuData;
    } else {
      filteredMenu = currentMenuData.filter(menu =>
        menu.nama_menu.toLowerCase().includes(searchTerm)
      );
    }

    currentPage = 1; // Reset to first page when searching
    displayMenu(filteredMenu, true);
  }

  function displayMenu(menu, resetPagination = true) {
    if (resetPagination) {
      currentPage = 1;
    }

    if (menu.length === 0) {
      const searchTerm = $('#menuSearch').val().trim();
      const message = searchTerm ?
        `Tidak ada menu yang cocok dengan "<strong>${searchTerm}</strong>"` :
        'Tidak ada menu tersedia';
      $('#menuContainer').html(`<div class="col-12"><p class="text-muted">${message}</p></div>`);
      return;
    }

    // Show all items (no load-more)
    const itemsToShow = menu;

    let html = '';
    itemsToShow.forEach(function(item) {
      const stock = parseInt(item.stok) || 0;
      const isStatusAvailable = item.status === 'tersedia';
      const isStockAvailable = stock > 0;
      const isAvailable = isStatusAvailable && isStockAvailable;

      const statusClass = isAvailable ? 'success' : 'secondary';
      const statusText = isAvailable ? 'Tersedia' : (stock === 0 ? 'Stok Habis' : 'Tidak Tersedia');
      const cardClass = isAvailable ? 'menu-card available' : 'menu-card unavailable';

      html += `
        <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2">
          <div class="card h-100 ${cardClass}" ${isAvailable ? `data-menu='${JSON.stringify(item)}'` : ''} style="${isAvailable ? 'cursor: pointer;' : 'cursor: not-allowed; opacity: 0.6;'}">
            <div class="card-body p-1">
              <h6 class="card-title mb-1 text-truncate" style="font-size: 0.8rem; line-height: 1.2;">${item.nama_menu}</h6>
              <p class="card-text mb-1 text-truncate" style="font-size: 0.75rem; font-weight: bold;">Rp ${parseInt(item.harga_jual || item.harga).toLocaleString()}</p>
              <p class="card-text mb-1 text-truncate"><small class="text-muted" style="font-size: 0.7rem;">Stok: ${item.stok}</small></p>
              <span class="badge badge-${statusClass} text-truncate" style="font-size: 0.65rem;">${statusText}</span>
              ${isAvailable ? '' : ''}
            </div>
          </div>
        </div>
      `;
    });

    // No load-more button; all items rendered
    $('#menuContainer').html(html);
  }

  function loadPembeli(tipe) {
    const kantinId = $('#kantin_id').val();
    const pembeliSelect = $('#pembeli_id');

    // Reset dropdown dan clear saldo display
    pembeliSelect.prop('disabled', true).html('<option value="">Memuat...</option>');
    $('#saldoDisplay').html('<small class="text-muted">Saldo Jajan: Tidak tersedia</small>');
    $('#batasDisplay').html('<small class="text-muted">Batas Harian: Rp 0</small>');

    if (kantinId && tipe) {
      $.ajax({
        url: '<?php echo base_url("kantin/get_pembeli_by_kantin"); ?>',
        type: 'GET',
        data: { kantin_id: kantinId, tipe_pembeli: tipe },
        dataType: 'json',
        success: function(resp) {
          if (resp && resp.status === 'success') {
            let options = '<option value="">Pilih Pembeli</option>';
            resp.data.forEach(function(pembeli) {
              // Untuk santri, tambahkan data saldo jika ada
              if (tipe === 'Santri' && pembeli.saldo_jajan !== undefined) {
                options += `<option value="${pembeli.id}" data-saldo="${pembeli.saldo_jajan}">${pembeli.nama}</option>`;
              } else {
                options += `<option value="${pembeli.id}">${pembeli.nama}</option>`;
              }
            });
            pembeliSelect.html(options).prop('disabled', false);
          } else {
            pembeliSelect.html('<option value="">Tidak ada pembeli tersedia</option>').prop('disabled', true);
          }
        },
        error: function() {
          pembeliSelect.html('<option value="">Gagal memuat pembeli</option>').prop('disabled', true);
        }
      });
    } else {
      pembeliSelect.html('<option value="">Pilih Pembeli</option>').prop('disabled', true);
    }
  }

  function updateSaldoDisplay() {
    const pembeliId = $('#pembeli_id').val();
    const tipePembeli = $('#tipe_pembeli').val();
    const selectedOption = $('#pembeli_id option:selected');
    const saldo = selectedOption.data('saldo') || 0;

    if (pembeliId) {
      if (tipePembeli === 'Santri') {
        // Untuk santri, tampilkan saldo jajan
        $('#saldoDisplay').html(`<small class="text-muted">Saldo Jajan: Rp ${Number(saldo).toLocaleString()}</small>`);
      } else if (tipePembeli === 'Ustadz') {
        // Untuk ustadz, tidak perlu menampilkan saldo (bayar tunai)
        $('#saldoDisplay').html('<small class="text-muted">Pembayaran: Tunai</small>');
      } else {
        // Default fallback
        $('#saldoDisplay').html('<small class="text-muted">Saldo Jajan: Tidak tersedia</small>');
      }
    } else {
      $('#saldoDisplay').html('<small class="text-muted">Saldo Jajan: Tidak tersedia</small>');
    }
  }

  // Update saldo display saat pembeli berubah
  $(document).on('change', '#pembeli_id', function() {
    updateSaldoDisplay();
    // If tipe is Santri, fetch detailed santri info
    const tipePembeli = $('#tipe_pembeli').val();
    const pembeliId = $(this).val();
    if (tipePembeli === 'Santri' && pembeliId) {
      fetchSantriInfo(pembeliId);
    } else {
      // Tetap tampilkan saldo jika pembeli dipilih
      if (!pembeliId) {
        $('#batasDisplay').html('<small class="text-muted">Batas Harian: Rp 0</small>');
        $('#saldoDisplay').html('<small class="text-muted">Saldo Jajan: Tidak tersedia</small>');
      }
    }
    // Load riwayat pembelian saat pembeli dipilih
    loadRiwayatPembelian();
  });

  function fetchSantriInfo(santriId) {
    $('#saldoDisplay').html('<small class="text-muted">Memuat...</small>');

    $.ajax({
      url: '<?php echo base_url("kantin/get_santri_info"); ?>',
      type: 'GET',
      data: { santri_id: santriId },
      dataType: 'json',
      success: function(resp) {
        if (resp && resp.status === 'success' && resp.data) {
          const data = resp.data;
          const batas = data.batas_jajan_harian || 0;
          const sisa = (typeof data.sisa_batas !== 'undefined') ? data.sisa_batas : ((data.batas_jajan_harian || 0) - (data.sudah_digunakan || 0));
          const saldoJajan = data.saldo_jajan || 0;
          $('#batasDisplay').html(`<small class="text-muted">Batas Harian: Rp ${Number(batas).toLocaleString()}</small>`);
          $('#saldoDisplay').html(`<small class="text-muted">Sisa Batas: <span style="color: red;">Rp ${Number(sisa).toLocaleString()}</span> | Saldo Jajan: <span style="color: green;">Rp ${Number(saldoJajan).toLocaleString()}</span></small>`);
        } else {
          console.log('Respons tidak valid:', resp);
          $('#batasDisplay').html('<small class="text-muted">Info batas tidak tersedia</small>');
          $('#saldoDisplay').html('<small class="text-muted">Sisa Batas: <span style="color: red;">tidak tersedia</span> | Saldo Jajan: <span style="color: green;">tidak tersedia</span></small>');
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', status, error);
        $('#batasDisplay').html('<small class="text-muted">Gagal mengambil info batas</small>');
        $('#saldoDisplay').html('<small class="text-muted">Sisa Batas: <span style="color: red;">gagal</span> | Saldo Jajan: <span style="color: green;">gagal</span></small>');
      }
    });
  }

    // Add to cart - Click on menu card
    $(document).on('click', '.menu-card.available', function() {
      const menuData = $(this).data('menu');

      // Add visual feedback
      const card = $(this);
      card.addClass('clicked');
      setTimeout(function() {
        card.removeClass('clicked');
      }, 200);

      addToCart(menuData);
    });

  // Prevent click on unavailable items
  $(document).on('click', '.menu-card.unavailable', function(e) {
    e.preventDefault();
    return false;
  });

  function addToCart(menu) {
    const existingItem = cart.find(item => item.id === menu.id);

    if (existingItem) {
      existingItem.jumlah += 1;
    } else {
      cart.push({
        id: menu.id,
        menu_id: menu.id,
        nama_menu: menu.nama_menu,
        harga: parseInt(menu.harga_jual || menu.harga),
        jumlah: 1
      });
    }

    updateCartDisplay();
  }

  function calculateTotal() {
    let total = 0;
    cart.forEach(function(item) {
      total += (item.harga || item.harga_satuan) * item.jumlah;
    });
    return total;
  }

  function updateCartDisplay() {
    if (cart.length === 0) {
      $('#cartBody').html('<tr><td colspan="3" class="text-center small">Keranjang kosong</td></tr>');
      $('#totalAmount').text('Rp 0');
      $('#processBtn').prop('disabled', true);
      return;
    }

    let html = '';
    let total = calculateTotal();

    cart.forEach(function(item, index) {
      const subtotal = (item.harga || item.harga_satuan) * item.jumlah;

      html += `
        <tr>
          <td class="small">
            <div>${item.nama_menu}</div>
            <small class="text-muted">Rp ${(item.harga || item.harga_satuan).toLocaleString()}</small>
          </td>
          <td>
            <div class="d-flex align-items-center">
              <button type="button" class="btn btn-secondary btn-sm qty-btn" data-index="${index}" data-action="decrease">-</button>
              <span class="mx-2">${item.jumlah}</span>
              <button type="button" class="btn btn-secondary btn-sm qty-btn" data-index="${index}" data-action="increase">+</button>
            </div>
          </td>
          <td>
            <button type="button" class="btn btn-danger btn-sm remove-item" data-index="${index}">
              <i class="fas fa-times"></i>
            </button>
          </td>
        </tr>
      `;
    });

    $('#cartBody').html(html);
    $('#totalAmount').text('Rp ' + total.toLocaleString());
    $('#processBtn').prop('disabled', false);
  }

  // Update quantity with +/- buttons
  $(document).on('click', '.qty-btn', function() {
    const index = $(this).data('index');
    const action = $(this).data('action');

    if (action === 'increase') {
      cart[index].jumlah += 1;
    } else if (action === 'decrease' && cart[index].jumlah > 1) {
      cart[index].jumlah -= 1;
    }

    updateCartDisplay();
  });

  // Remove item
  $(document).on('click', '.remove-item', function() {
    const index = $(this).data('index');
    cart.splice(index, 1);
    updateCartDisplay();
  });

  // Clear cart
  $('#clearBtn').click(function() {
    cart = [];
    updateCartDisplay();
  });

  // Process transaction
  $('#processBtn').click(function() {
    if (!$('#posForm')[0].checkValidity()) {
      $('#posForm')[0].reportValidity();
      return;
    }

    const tipePembeli = $('#tipe_pembeli').val();
    const pembeliId = $('#pembeli_id').val();
    const kantinId = $('#kantin_id').val();
    const metodePembayaran = $('#metode_pembayaran').val();

    if (cart.length === 0) {
      alert('Keranjang masih kosong!');
      return;
    }

    // Hitung total transaksi
    let total = 0;
    cart.forEach(function(item) {
      const subtotal = item.harga * item.jumlah;
      total += subtotal;
    });

    // Validasi batas harian untuk santri sudah dilakukan di server-side saat checkout
    // Tidak perlu validasi AJAX lagi karena data sudah dihitung server-side

    // Show confirmation modal
    let summary = '<h6>Ringkasan Transaksi:</h6><ul>';
    cart.forEach(function(item) {
      const subtotal = item.harga * item.jumlah;
      summary += `<li>${item.nama_menu} x ${item.jumlah} = Rp ${subtotal.toLocaleString()}</li>`;
    });
    summary += `</ul><strong>Total: Rp ${total.toLocaleString()}</strong>`;

    $('#transactionSummary').html(summary);
    $('#confirmModal').modal('show');
  });

  // Confirm process
  $('#confirmProcess').click(function() {
    // Prepare items with consistent field names
    const items = cart.map(item => ({
      menu_id: item.id,
      nama_menu: item.nama_menu,
      harga_satuan: item.harga || item.harga_satuan,
      jumlah: item.jumlah
    }));

    const formData = {
      tipe_pembeli: $('#tipe_pembeli').val(),
      pembeli_id: $('#pembeli_id').val(),
      kantin_id: $('#kantin_id').val(),
      metode_pembayaran: $('#metode_pembayaran').val(),
      items: items,
      total: calculateTotal()
    };

    console.log('Form Data:', formData); // Debug log

    $.ajax({
      url: '<?php echo base_url("kantin/process_transaction"); ?>',
      type: 'POST',
      contentType: 'application/json',
      data: JSON.stringify(formData),
      dataType: 'json',
      success: function(response) {
        console.log('Response:', response); // Debug log
        try {
          if (response.status === 'success') {
            alert('Transaksi berhasil diproses!');
            $('#confirmModal').modal('hide');
            // Tampilkan loading indicator untuk UX yang lebih baik
            $('body').append('<div id="loadingOverlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;"><div style="background:white;padding:20px;border-radius:5px;text-align:center;"><i class="fas fa-spinner fa-spin"></i><br>Memperbarui data...</div></div>');
            
            // Full refresh untuk memastikan data selalu fresh dan akurat
            // Ini memastikan: saldo santri, stok menu, riwayat pembelian semua ter-update
            setTimeout(function() {
              location.reload();
            }, 1000); // Delay 1 detik untuk memberikan feedback ke user
          } else {
            alert('Error: ' + (response.message || 'Unknown error'));
          }
        } catch (e) {
          console.error('JSON parse error:', e);
          alert('Error parsing response: ' + e.message);
        }
      },
      error: function(xhr, status, error) {
        console.error('AJAX Error:', xhr.responseText, status, error);
        alert('Terjadi kesalahan saat memproses transaksi: ' + error);
      }
    });
  });

  // Inisialisasi Select2 untuk dropdown pembeli
  $('#pembeli_id').select2({
    placeholder: 'Pilih Pembeli',
    allowClear: true,
    width: '100%',
    dropdownAutoWidth: true
  });

  // Autofocus pada dropdown pembeli saat dropdown tipe pembeli berubah
  $('#tipe_pembeli').change(function() {
    const tipe = $(this).val();
    if (tipe) {
      $('#pembeli_id').select2('open');
    }
  });

  // Fokuskan kursor ke kotak pencarian saat dropdown pembeli dibuka
  $('#pembeli_id').on('select2:open', function() {
    setTimeout(function() {
      const searchBox = document.querySelector('.select2-search__field');
      if (searchBox) {
        searchBox.focus();
      }
    }, 100);
  });

  // Filter pembeli berdasarkan kantin
  $('#kantin_id').change(function() {
    const kantinId = $(this).val();
    const pembeliSelect = $('#pembeli_id');

    pembeliSelect.prop('disabled', true).html('<option value="">Memuat...</option>');

    if (kantinId) {
      // Ambil data pembeli berdasarkan kantin
      $.ajax({
        url: '<?php echo base_url("kantin/get_pembeli_by_kantin"); ?>',
        type: 'GET',
        data: { kantin_id: kantinId },
        dataType: 'json',
        success: function(response) {
          if (response && response.status === 'success') {
            let options = '<option value="">Pilih Pembeli</option>';
            response.data.forEach(function(pembeli) {
              options += `<option value="${pembeli.id}">${pembeli.nama}</option>`;
            });
            pembeliSelect.html(options).prop('disabled', false);
          } else {
            pembeliSelect.html('<option value="">Tidak ada pembeli</option>').prop('disabled', true);
          }
        },
        error: function() {
          pembeliSelect.html('<option value="">Gagal memuat pembeli</option>').prop('disabled', true);
        }
      });
    } else {
      pembeliSelect.html('<option value="">Pilih Pembeli</option>').prop('disabled', true);
    }
  });

  // Auto-load pembeli untuk operator (kantin sudah ditentukan)
  <?php if (is_operator_putra() || is_operator_putri()): ?>
  $(document).ready(function() {
    const kantinId = $('#kantin_id').val();
    if (kantinId) {
      // Load pembeli berdasarkan kantin yang sudah ditentukan
      const pembeliSelect = $('#pembeli_id');
      pembeliSelect.prop('disabled', true).html('<option value="">Memuat...</option>');
      
      $.ajax({
        url: '<?php echo base_url("kantin/get_pembeli_by_kantin"); ?>',
        type: 'GET',
        data: { kantin_id: kantinId },
        dataType: 'json',
        success: function(response) {
          if (response && response.status === 'success') {
            let options = '<option value="">Pilih Pembeli</option>';
            response.data.forEach(function(pembeli) {
              options += `<option value="${pembeli.id}">${pembeli.nama}</option>`;
            });
            pembeliSelect.html(options).prop('disabled', false);
          } else {
            pembeliSelect.html('<option value="">Tidak ada data</option>').prop('disabled', true);
          }
        },
        error: function() {
          pembeliSelect.html('<option value="">Error loading data</option>').prop('disabled', true);
        }
      });
    }
  });
  <?php endif; ?>

    // Load riwayat pembelian saat halaman dimuat
    loadRiwayatPembelian();

    }); // End of $(document).ready
  } // End of initPOS function

  initPOS();
})();

// Global functions untuk tombol refresh
function loadRiwayatPembelian() {
  // Load semua riwayat pembelian hari ini tanpa filter
  $.ajax({
    url: '<?php echo base_url("kantin/get_riwayat_pembelian_hari_ini"); ?>',
    type: 'GET',
    dataType: 'json',
        success: function(response) {
          if (response && response.status === 'success') {
            let html = '';
            if (response.data.length === 0) {
              html = '<tr><td colspan="8" class="text-center">Tidak ada transaksi hari ini</td></tr>';
            } else {
              response.data.forEach(function(transaksi, index) {
                // Format tanggal dari created_at
                const tanggal = new Date(transaksi.tanggal).toLocaleString('id-ID', {
                  year: 'numeric',
                  month: '2-digit',
                  day: '2-digit',
                  hour: '2-digit',
                  minute: '2-digit'
                });
                
                // Tentukan nama pembeli berdasarkan tipe
                const namaPembeli = transaksi.santri_id ? `Santri: ${transaksi.nama_pembeli}` : `Ustadz: ${transaksi.nama_pembeli}`;
                
                // Format detail menu dengan styling yang lebih baik
                let detailMenu = '<div class="detail-menu">';
                transaksi.items.forEach(function(item, i) {
                  detailMenu += `<div>
                    <strong>${item.nama_menu}</strong> 
                    <span class="text-muted">(${item.jumlah}x @Rp ${parseInt(item.harga_satuan).toLocaleString()})</span>
                  </div>`;
                });
                detailMenu += '</div>';
                
                html += `
                  <tr>
                    <td>${index + 1}</td>
                    <td>${tanggal}</td>
                    <td>${namaPembeli}</td>
                    <td>${transaksi.nama_kantin}</td>
                    <td>${detailMenu}</td>
                    <td><span class="total-amount text-success">Rp ${parseInt(transaksi.total_transaksi).toLocaleString()}</span></td>
                    <td><span class="badge badge-${transaksi.metode_pembayaran === 'saldo_jajan' ? 'success' : 'info'}">${transaksi.metode_pembayaran === 'saldo_jajan' ? 'Saldo Jajan' : 'Tunai'}</span></td>
                    <td><span class="badge badge-success">${transaksi.status}</span></td>
                  </tr>
                `;
              });
            }
            $('#riwayatBody').html(html);
          } else {
            $('#riwayatBody').html('<tr><td colspan="8" class="text-center text-danger">Gagal memuat data</td></tr>');
          }
        },
    error: function() {
      $('#riwayatBody').html('<tr><td colspan="8" class="text-center text-danger">Error memuat data</td></tr>');
    }
  });
}

</script>
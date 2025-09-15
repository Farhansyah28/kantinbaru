// Define base_url if not already defined
if (typeof base_url === 'undefined') {
  base_url = window.location.origin + '/kantinbaru/';
}

$(document).ready(function() {
  console.log('POS script loaded successfully');
  let cart = [];
  let selectedMenu = [];

  // Event listener untuk kantin
  $('#kantin_id').change(function() {
    const kantinId = $(this).val();
    if (kantinId) {
      loadMenu(kantinId);
    } else {
      $('#menuContainer').html('<div class="col-12"><p class="text-muted">Pilih kantin terlebih dahulu untuk melihat menu</p></div>');
    }
  });

  // Event listener untuk tipe pembeli
  $('#tipe_pembeli').change(function() {
    const tipe = $(this).val();
    const pembeliSelect = $('#pembeli_id');

    pembeliSelect.prop('disabled', true).html('<option value="">Memuat...</option>');

    if (tipe) {
      loadPembeli(tipe);
    } else {
      pembeliSelect.html('<option value="">Pilih Pembeli</option>');
    }
  });

  function loadMenu(kantinId) {
    $.ajax({
      url: base_url + 'kantin/get_menu_by_kantin',
      type: 'POST',
      data: { kantin_id: kantinId },
      dataType: 'json',
      success: function(response) {
        displayMenu(response);
      },
      error: function() {
        $('#menuContainer').html('<div class="col-12"><p class="text-danger">Gagal memuat menu</p></div>');
      }
    });
  }

  function loadPembeli(tipe) {
    let url = '';
    if (tipe === 'Santri') {
      url = base_url + 'santri/get_santri_api';
    } else if (tipe === 'Ustadz') {
      url = base_url + 'ustadz/get_ustadz_api';
    }

    if (url) {
      $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          displayPembeli(response, tipe);
        },
        error: function() {
          $('#pembeli_id').html('<option value="">Gagal memuat data</option>');
        }
      });
    }
  }

  function displayPembeli(data, tipe) {
    const pembeliSelect = $('#pembeli_id');
    let options = '<option value="">Pilih ' + tipe + '</option>';

    if (data && data.length > 0) {
      data.forEach(function(item) {
        options += '<option value="' + item.id + '">' + item.nama + '</option>';
      });
    }

    pembeliSelect.html(options).prop('disabled', false);
  }

  function displayMenu(menuItems) {
    let html = '';

    if (menuItems && menuItems.length > 0) {
      html = '<div class="list-group" id="menuList">';
      menuItems.forEach(function(menu) {
        const menuItem = `
          <div class="list-group-item menu-item" data-menu-id="${menu.id}" data-nama="${menu.nama_menu}" data-harga="${menu.harga}" data-stok="${menu.stok}">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">${menu.nama_menu}</h6>
                <small class="text-muted">Rp ${parseInt(menu.harga).toLocaleString()}</small>
              </div>
              <div class="d-flex align-items-center">
                <small class="text-muted mr-3">Stok: ${menu.stok}</small>
                <button class="btn btn-primary btn-sm add-to-cart" ${menu.stok <= 0 ? 'disabled' : ''}>
                  ${menu.stok <= 0 ? 'Habis' : 'Tambah'}
                </button>
              </div>
            </div>
          </div>
        `;
        html += menuItem;
      });
      html += '</div>';
    } else {
      html = '<div class="col-12"><p class="text-muted">Tidak ada menu tersedia</p></div>';
    }

    $('#menuContainer').html(html);
  }

  // Search functionality
  $('#menuSearch').on('input', function() {
    const searchTerm = $(this).val().toLowerCase();
    const menuItems = $('#menuList .menu-item');

    menuItems.each(function() {
      const menuName = $(this).data('nama').toLowerCase();
      if (menuName.includes(searchTerm)) {
        $(this).show();
      } else {
        $(this).hide();
      }
    });
  });

  // Event delegation untuk tombol add to cart
  $(document).on('click', '.add-to-cart', function() {
    const item = $(this).closest('.menu-item');
    const menuId = item.data('menu-id');
    const namaMenu = item.data('nama');
    const harga = parseInt(item.data('harga'));
    const stok = parseInt(item.data('stok'));

    // Cek apakah menu sudah ada di cart
    const existingItem = cart.find(item => item.id === menuId);

    if (existingItem) {
      if (existingItem.jumlah >= stok) {
        alert('Stok tidak mencukupi!');
        return;
      }
      existingItem.jumlah += 1;
    } else {
      cart.push({
        id: menuId,
        nama_menu: namaMenu,
        harga: harga,
        jumlah: 1,
        stok: stok
      });
    }

    updateCartDisplay();
  });

  // Update cart display
  function updateCartDisplay() {
    const cartBody = $('#cartBody');
    const totalAmount = $('#totalAmount');
    let html = '';
    let total = 0;

    if (cart.length === 0) {
      html = '<tr><td colspan="5" class="text-center">Keranjang kosong</td></tr>';
    } else {
      cart.forEach(function(item, index) {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;

        html += `
          <tr>
            <td>${item.nama_menu}</td>
            <td>Rp ${item.harga.toLocaleString()}</td>
            <td>
              <div class="d-flex align-items-center">
                <button class="btn btn-sm btn-outline-secondary decrease-qty" data-index="${index}">-</button>
                <span class="mx-2">${item.jumlah}</span>
                <button class="btn btn-sm btn-outline-secondary increase-qty" data-index="${index}">+</button>
              </div>
            </td>
            <td>Rp ${subtotal.toLocaleString()}</td>
            <td>
              <button class="btn btn-sm btn-outline-danger remove-item" data-index="${index}">Hapus</button>
            </td>
          </tr>
        `;
      });
    }

    cartBody.html(html);
    totalAmount.text('Rp ' + total.toLocaleString());

    // Enable/disable process button
    $('#processBtn').prop('disabled', cart.length === 0);
  }

  // Event listeners untuk cart
  $(document).on('click', '.increase-qty', function() {
    const index = $(this).data('index');
    if (cart[index].jumlah >= cart[index].stok) {
      alert('Stok tidak mencukupi!');
      return;
    }
    cart[index].jumlah += 1;
    updateCartDisplay();
  });

  $(document).on('click', '.decrease-qty', function() {
    const index = $(this).data('index');
    if (cart[index].jumlah > 1) {
      cart[index].jumlah -= 1;
      updateCartDisplay();
    }
  });

  $(document).on('click', '.remove-item', function() {
    const index = $(this).data('index');
    cart.splice(index, 1);
    updateCartDisplay();
  });

  // Process transaction
  $('#processBtn').click(function() {
    const tipePembeli = $('#tipe_pembeli').val();
    const pembeliId = $('#pembeli_id').val();
    const kantinId = $('#kantin_id').val();
    const metodePembayaran = $('#metode_pembayaran').val();

    if (cart.length === 0) {
      alert('Keranjang masih kosong!');
      return;
    }

    // Show confirmation modal
    let summary = '<h6>Ringkasan Transaksi:</h6><ul>';
    let total = 0;
    cart.forEach(function(item) {
      const subtotal = item.harga * item.jumlah;
      total += subtotal;
      summary += `<li>${item.nama_menu} x ${item.jumlah} = Rp ${subtotal.toLocaleString()}</li>`;
    });
    summary += `</ul><strong>Total: Rp ${total.toLocaleString()}</strong>`;

    $('#transactionSummary').html(summary);
    $('#confirmModal').modal('show');
  });

  // Clear cart
  $('#clearBtn').click(function() {
    if (cart.length > 0 && confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
      cart = [];
      updateCartDisplay();
    }
  });

  // Confirm process
  $('#confirmProcess').click(function() {
    const formData = {
      tipe_pembeli: $('#tipe_pembeli').val(),
      pembeli_id: $('#pembeli_id').val(),
      kantin_id: $('#kantin_id').val(),
      metode_pembayaran: $('#metode_pembayaran').val(),
      items: cart
    };

    $.ajax({
      url: base_url + 'kantin/process_transaction',
      type: 'POST',
      data: JSON.stringify(formData),
      contentType: 'application/json',
      success: function(response) {
        if (response.status === 'success') {
          alert('Transaksi berhasil diproses!');
          $('#confirmModal').modal('hide');
          // Reset form
          $('#posForm')[0].reset();
          cart = [];
          updateCartDisplay();
          $('#pembeli_id').prop('disabled', true);
        } else {
          alert('Error: ' + response.message);
        }
      },
      error: function() {
        alert('Terjadi kesalahan saat memproses transaksi');
      }
    });
  });
});

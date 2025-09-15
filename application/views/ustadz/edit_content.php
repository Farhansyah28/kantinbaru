<!-- Edit Ustadz Content -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Edit Ustadz/Ustadzah</h3>
      </div>
      <div class="card-body">
        <?php echo form_open('ustadz/edit/' . $ustadz->id, ['id' => 'ustadzForm']); ?>
          <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo set_value('nama', $ustadz->nama); ?>" placeholder="Masukkan nama lengkap">
            <?php echo form_error('nama', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" value="<?php echo set_value('nomor_telepon', $ustadz->nomor_telepon); ?>" placeholder="Masukkan nomor telepon">
            <?php echo form_error('nomor_telepon', '<small class="text-danger">', '</small>'); ?>
          </div>
          <div class="form-group">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?php echo base_url('ustadz'); ?>" class="btn btn-secondary">Batal</a>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#ustadzForm').validate({
    rules: {
      nama: {
        required: true,
        minlength: 2
      },
      nomor_telepon: {
        required: true,
        digits: true,
        minlength: 10,
        maxlength: 15
      }
    },
    messages: {
      nama: {
        required: "Nama wajib diisi",
        minlength: "Nama minimal 2 karakter"
      },
      nomor_telepon: {
        required: "Nomor telepon wajib diisi",
        digits: "Nomor telepon hanya boleh angka",
        minlength: "Nomor telepon minimal 10 digit",
        maxlength: "Nomor telepon maksimal 15 digit"
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
});
</script>

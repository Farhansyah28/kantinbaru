<!-- Edit Santri Content -->
<div class="row">
  <div class="col-md-8">
    <div class="card card-warning">
      <div class="card-header">
        <h3 class="card-title">Form Edit Santri</h3>
      </div>
      <?php echo form_open_multipart('santri/edit/' . $santri->id); ?>
        <div class="card-body">
          <div class="form-group">
            <label for="nama">Nama Lengkap *</label>
            <input type="text" class="form-control <?php echo form_error('nama') ? 'is-invalid' : ''; ?>" id="nama" name="nama" value="<?php echo set_value('nama', $santri->nama); ?>" placeholder="Masukkan nama lengkap">
            <?php echo form_error('nama', '<div class="text-danger">', '</div>'); ?>
          </div>

          <div class="form-group">
            <label for="nomor_induk">Nomor Induk *</label>
            <input type="text" class="form-control <?php echo form_error('nomor_induk') ? 'is-invalid' : ''; ?>" id="nomor_induk" name="nomor_induk" value="<?php echo set_value('nomor_induk', $santri->nomor_induk); ?>" placeholder="Masukkan nomor induk">
            <?php echo form_error('nomor_induk', '<div class="text-danger">', '</div>'); ?>
          </div>

          <div class="form-group">
            <label for="angkatan">Angkatan *</label>
            <select class="form-control <?php echo form_error('angkatan') ? 'is-invalid' : ''; ?>" id="angkatan" name="angkatan">
              <option value="">Pilih Angkatan</option>
              <?php foreach($angkatan_options as $angkatan): ?>
                <option value="<?php echo $angkatan; ?>" <?php echo set_select('angkatan', $angkatan, ($santri->angkatan == $angkatan)); ?>>
                  Angkatan <?php echo $angkatan; ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php echo form_error('angkatan', '<div class="text-danger">', '</div>'); ?>
          </div>

          <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin *</label>
            <select class="form-control <?php echo form_error('jenis_kelamin') ? 'is-invalid' : ''; ?>" id="jenis_kelamin" name="jenis_kelamin">
              <option value="">Pilih Jenis Kelamin</option>
              <option value="L" <?php echo set_select('jenis_kelamin', 'L', ($santri->jenis_kelamin == 'L')); ?>>Laki-laki</option>
              <option value="P" <?php echo set_select('jenis_kelamin', 'P', ($santri->jenis_kelamin == 'P')); ?>>Perempuan</option>
            </select>
            <?php echo form_error('jenis_kelamin', '<div class="text-danger">', '</div>'); ?>
          </div>

          <div class="form-group">
            <label for="nama_wali">Nama Wali</label>
            <input type="text" class="form-control" id="nama_wali" name="nama_wali" value="<?php echo set_value('nama_wali', $santri->nama_wali); ?>" placeholder="Masukkan nama wali">
          </div>

          <div class="form-group">
            <label for="kontak_wali">Kontak Wali</label>
            <input type="text" class="form-control" id="kontak_wali" name="kontak_wali" value="<?php echo set_value('kontak_wali', $santri->kontak); ?>" placeholder="Masukkan nomor kontak wali">
          </div>

          <div class="form-group">
            <label for="hubungan_wali">Hubungan dengan Wali</label>
            <select class="form-control" id="hubungan_wali" name="hubungan_wali">
              <option value="">Pilih Hubungan</option>
              <option value="Ayah" <?php echo set_select('hubungan_wali', 'Ayah', ($santri->hubungan == 'Ayah')); ?>>Ayah</option>
              <option value="Ibu" <?php echo set_select('hubungan_wali', 'Ibu', ($santri->hubungan == 'Ibu')); ?>>Ibu</option>
              <option value="Kakek" <?php echo set_select('hubungan_wali', 'Kakek', ($santri->hubungan == 'Kakek')); ?>>Kakek</option>
              <option value="Nenek" <?php echo set_select('hubungan_wali', 'Nenek', ($santri->hubungan == 'Nenek')); ?>>Nenek</option>
              <option value="Paman" <?php echo set_select('hubungan_wali', 'Paman', ($santri->hubungan == 'Paman')); ?>>Paman</option>
              <option value="Bibi" <?php echo set_select('hubungan_wali', 'Bibi', ($santri->hubungan == 'Bibi')); ?>>Bibi</option>
              <option value="Saudara" <?php echo set_select('hubungan_wali', 'Saudara', ($santri->hubungan == 'Saudara')); ?>>Saudara</option>
              <option value="Lainnya" <?php echo set_select('hubungan_wali', 'Lainnya', ($santri->hubungan == 'Lainnya')); ?>>Lainnya</option>
            </select>
          </div>

          <div class="form-group">
            <label for="foto">Foto Santri</label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
                <label class="custom-file-label" for="foto">Pilih file</label>
              </div>
            </div>
            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
            <div class="mt-2">
              <img src="<?php echo base_url('assets/images/profilefoto.jpg'); ?>" alt="Foto Santri" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
              <p class="text-muted">Foto Santri</p>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-warning">
            <i class="fas fa-save"></i> Update
          </button>
          <a href="<?php echo base_url('santri'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
    // Custom file input label
    $('.custom-file-input').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
});
</script>

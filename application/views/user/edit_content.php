<!-- Edit User Content -->
<div class="row">
  <div class="col-md-8">
    <div class="card card-warning">
      <div class="card-header">
        <h3 class="card-title">Form Edit User</h3>
      </div>
      <?php echo form_open('user_management/edit/' . $user->id); ?>
        <div class="card-body">
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo set_value('username', $user->username); ?>" required>
            <?php echo form_error('username', '<div class="text-danger">', '</div>'); ?>
          </div>
          <div class="form-group">
            <label for="password">Password Baru (kosongkan jika tidak ingin mengubah)</label>
            <input type="password" class="form-control" id="password" name="password">
            <?php echo form_error('password', '<div class="text-danger">', '</div>'); ?>
            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
          </div>
          <div class="form-group">
            <label for="role">Role</label>
            <select class="form-control" id="role" name="role" required>
              <option value="">Pilih Role</option>
              <option value="admin" <?php echo set_select('role', 'admin', ($user->role == 'admin')); ?>>Admin</option>
              <option value="operator" <?php echo set_select('role', 'operator', ($user->role == 'operator')); ?>>Operator</option>
              <option value="keuangan" <?php echo set_select('role', 'keuangan', ($user->role == 'keuangan')); ?>>Keuangan</option>
              <option value="santri" <?php echo set_select('role', 'santri', ($user->role == 'santri')); ?>>Santri</option>
            </select>
            <?php echo form_error('role', '<div class="text-danger">', '</div>'); ?>
          </div>
          <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender">
              <option value="">Pilih Gender</option>
              <option value="L" <?php echo set_select('gender', 'L', ($user->gender == 'L')); ?>>Laki-laki</option>
              <option value="P" <?php echo set_select('gender', 'P', ($user->gender == 'P')); ?>>Perempuan</option>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-warning">Update</button>
          <a href="<?php echo base_url('user_management'); ?>" class="btn btn-secondary">Batal</a>
        </div>
      <?php echo form_close(); ?>
    </div>
  </div>
</div>

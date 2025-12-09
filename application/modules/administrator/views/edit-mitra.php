<?php
$this->template->title->set('Edit Mitra');
$this->template->label->set('ADMIN');
$this->template->sublabel->set('Edit Data Mitra');

$mitra = $this->db->get_where('tb_mitra', [
    'mitra_code' => $this->input->get('code')
])->row();
?>

<div class="card">
    <div class="card-header">
        <div class="card-title font-weight-bold d-flex justify-content-between align-items-center">
            Edit Mitra
            <a href="<?= site_url('admin/mitra') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <?php echo form_open_multipart('', ['id' => 'edit-mitra', 'autocomplete' => 'off']); ?>
    <!-- gunakan mitra_code sebagai identitas -->
    <input type="hidden" name="mitra_code" value="<?= $mitra->mitra_code ?>">

    <div class="card-body">

        <!-- NAMA MITRA -->
        <div class="mb-3">
            <label class="form-label">Nama Mitra <span class="text-danger">*</span></label>
            <input type="text" name="mitra_nama" class="form-control" value="<?= $mitra->mitra_nama ?>" required>
        </div>

        <!-- KATEGORI MITRA -->
        <div class="mb-3">
            <label class="form-label">Kategori Mitra <span class="text-danger">*</span></label>
            <select name="kategori_mitra_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                $kategori = $this->db->get('tb_kategori_mitra')->result();
                foreach ($kategori as $row) {
                    $selected = ($row->kategori_mitra_id == $mitra->kategori_mitra_id) ? 'selected' : '';
                    echo '<option value="' . $row->kategori_mitra_id . '" ' . $selected . '>'
                        . $row->kategori_mitra_nama . '</option>';
                }
                ?>
            </select>
        </div>

        <!-- LOGO MITRA -->
        <div class="mb-3">
            <label class="form-label">Logo Mitra</label><br>

            <?php if (!empty($mitra->mitra_logo)): ?>
                <img src="<?= base_url('assets/mitra/' . $mitra->mitra_logo) ?>" alt="Logo" class="img-thumbnail mb-2"
                    style="width: 120px; height: 120px; object-fit:contain;">
                <br>
            <?php endif; ?>

            <input type="file" name="mitra_logo" class="form-control" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti logo</small>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label class="form-label">Deskripsi Mitra</label>
            <textarea name="mitra_deskripsi" class="form-control" rows="4"><?= $mitra->mitra_deskripsi ?></textarea>
        </div>

        <!-- STATUS -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="mitra_status" class="form-control">
                <option value="active" <?= ($mitra->mitra_status == 'active') ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($mitra->mitra_status == 'inactive') ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

    </div>

    <div class="card-footer text-right">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Data
        </button>
    </div>

    <?php echo form_close(); ?>
</div>


<script>
    $("#edit-mitra").on("submit", function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: "<?= site_url('postdata/admin_post/Mitra/update_mitra') ?>", // arahkan ke update
            type: "POST",
            data: formData,
            dataType: "json",
            contentType: false,
            processData: false,
            beforeSend: function() {
                Swal.fire({
                    title: "Memproses...",
                    text: "Harap tunggu sebentar",
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(data) {
                Swal.fire(data.heading, data.message, data.type).then(function() {
                    if (data.status) {
                        window.location.href = "<?= site_url('admin/data-mitra') ?>";
                    }
                });
            },
            error: function() {
                Swal.fire("Error", "Terjadi kesalahan pada server.", "error");
            }
        });
    });
</script>
<?php
$this->template->title->set('Galeri Baru');
$this->template->label->set('ADMIN');
$this->template->sublabel->set('Tambah Galeri Baru');
?>

<div class="card shadow-sm border-primary mb-4">
    <div class="card-header bg-primary text-white d-flex align-items-center fw-bold fs-5">
        <i class="fas fa-camera-retro me-2"></i> Tambah Galeri Baru
    </div>
    <div class="card-body">
        <?php echo form_open_multipart('', 'id="newGallery"'); ?>

        <div class="mb-3">
            <label for="galeri_title" class="form-label fw-semibold">Judul Galeri <span
                    class="text-danger">*</span></label>
            <input type="text" name="galeri_title" id="galeri_title" class="form-control"
                placeholder="Contoh: Kegiatan Sosialisasi Warga" autocomplete="off" required
                aria-describedby="titleHelp">
            <div id="titleHelp" class="form-text">Berikan judul yang ringkas dan jelas untuk galeri ini.</div>
        </div>

        <div class="mb-3">
            <label for="galeri_description" class="form-label fw-semibold">Deskripsi Galeri <span
                    class="text-danger">*</span></label>
            <textarea name="galeri_description" id="galeri_description" class="form-control" rows="4"
                placeholder="Tuliskan deskripsi singkat tentang galeri ini, maks. 300 karakter." maxlength="300"
                autocomplete="off" required style="resize:vertical;"></textarea>
        </div>

        <hr>

        <div class="mb-3">
            <label for="imgGallery" class="form-label fw-semibold">Upload Gambar Galeri <span
                    class="text-danger">*</span></label>
            <div class="input-group">
                <input name="galeri_images[]" type="file" multiple class="form-control" id="imgGallery"
                    onchange="previewGallery(this)" accept="image/jpeg, image/png" required aria-describedby="fileHelp">
                <label class="input-group-text" for="imgGallery"><i class="fas fa-upload me-1"></i> Pilih File</label>
            </div>
            <!-- <div id="fileHelp" class="form-text text-muted">
                <i class="fas fa-info-circle me-1"></i> 
            </div> -->

            <div class="mt-3">
                <p class="fw-semibold mb-2">Pratinjau Gambar:</p>
                <div id="previewContainer" class="d-flex flex-wrap gap-3 p-2 border rounded bg-light">
                    <span class="text-muted fst-italic">Belum ada gambar yang dipilih.</span>
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-end mt-4">
            <button type="button" onclick="history.back()" class="btn btn-secondary me-2 fw-bold">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="submit" id="btns1" class="btn btn-success fw-bold">
                <i class="fas fa-save"></i> SIMPAN GALERI
            </button>
            <button type="button" id="btns2" disabled class="btn btn-warning fw-bold text-dark" style="display:none;">
                <i class="fas fa-spinner fa-spin"></i> SEDANG MEMPROSES...
            </button>
        </div>

        <?php echo form_close(); ?>

    </div>
</div>

<!-- <script type="text/javascript">
    function previewGallery(input) {
        const previewContainer = document.getElementById('previewContainer');
        previewContainer.innerHTML = ''; // Hapus preview sebelumnya

        if (input.files.length > 0) {
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgWrapper = document.createElement('div');
                    imgWrapper.className = 'position-relative';
                    imgWrapper.style.width = '120px';
                    imgWrapper.style.height = '120px';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = file.name;
                    img.className = 'img-thumbnail';
                    img.style.objectFit = 'cover';
                    img.style.width = '100%';
                    img.style.height = '100%';

                    // Tambahkan overlay untuk nama file (opsional, bisa dihilangkan)
                    const fileNameOverlay = document.createElement('small');
                    fileNameOverlay.textContent = file.name;
                    fileNameOverlay.className = 'text-truncate d-block text-center mt-1';
                    fileNameOverlay.style.maxWidth = '120px';

                    imgWrapper.appendChild(img);
                    // imgWrapper.appendChild(fileNameOverlay); // Jika ingin menampilkan nama file di bawah gambar
                    previewContainer.appendChild(imgWrapper);
                }
                reader.readAsDataURL(file);
            });
        } else {
            previewContainer.innerHTML = '<span class="text-muted fst-italic">Belum ada gambar yang dipilih.</span>';
        }
    }
</script> -->


<script>
    let galleryFiles = []; // Simpan semua file yang dipilih

    function previewGallery(input) {
        const $previewContainer = $('#previewContainer');
        const files = Array.from(input.files);

        // Gabungkan file baru dengan yang lama, lalu hilangkan duplikat (berdasarkan nama + ukuran)
        files.forEach(file => {
            const exists = galleryFiles.some(f => f.name === file.name && f.size === file.size);
            if (!exists) galleryFiles.push(file);
        });

        $previewContainer.empty();

        if (galleryFiles.length > 0) {
            galleryFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const $wrapper = $('<div/>', {
                        class: 'position-relative d-inline-block',
                        css: {
                            width: '120px',
                            height: '120px'
                        }
                    });

                    const $img = $('<img/>', {
                        src: e.target.result,
                        alt: file.name,
                        class: 'img-thumbnail',
                        css: {
                            objectFit: 'cover',
                            width: '100%',
                            height: '100%'
                        }
                    });

                    // Tombol hapus
                    const $removeBtn = $('<button/>', {
                        type: 'button',
                        class: 'btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle',
                        html: '<i class="fas fa-times"></i>',
                        click: function() {
                            galleryFiles.splice(index, 1);
                            updateInputFiles(input);
                            previewGallery(input);
                        }
                    });

                    $wrapper.append($img).append($removeBtn);
                    $previewContainer.append($wrapper);
                };
                reader.readAsDataURL(file);
            });
        } else {
            $previewContainer.html('<span class="text-muted fst-italic">Belum ada gambar yang dipilih.</span>');
        }
    }

    // Update kembali daftar file ke input file (agar data tetap sinkron)
    function updateInputFiles(input) {
        const dataTransfer = new DataTransfer();
        galleryFiles.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
    }
</script>


<script>
    // Asumsi jQuery sudah dimuat
    jQuery(document).ready(function($) {
        // ... (Logika AJAX Submit tetap sama)
        $('#btns2').hide();

        $('#newGallery').submit(function(event) {
            event.preventDefault();
            $('#btns1').hide();
            $('#btns2').show();

            $.ajax({
                    url: '<?php echo site_url('postdata/admin_post/Gallery/addgalery') ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                })
                .done(function(data) {
                    if (typeof updateCSRF === 'function') {
                        updateCSRF(data.csrf_data);
                    }
                    Swal.fire(data.heading, data.message, data.type).then(function() {
                        if (data.status) {
                            location.href = "<?php echo site_url('admin/gallery') ?>";
                        }
                    });
                    $('#btns1').show();
                    $('#btns2').hide();
                })
                .fail(function() {
                    $('#btns1').show();
                    $('#btns2').hide();
                    Swal.fire('Error', 'Terjadi kesalahan saat mengirim data. Silakan coba lagi.', 'error');
                });
        });
    });
</script>
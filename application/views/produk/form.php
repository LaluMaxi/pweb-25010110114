<?php
// Nilai awal: kosong saat tambah, data lama saat ubah
$nilai = $produk ?: [
    'produk_kode'      => '',
    'produk_name'      => '',
    'kategori_id'      => '',
    'produk_harga'     => '',
    'produk_stok'      => 0,
    'produk_kondisi'   => 'baru',
    'produk_deskripsi' => '',
    'produk_gambar'    => NULL,
    'produk_status'    => 1,
];
?>
<div class="card">
    <?= form_open_multipart($action, ['id' => 'form-produk']) ?>
    <div class="card-body">
        <div class="row">

            <!-- Kolom kiri: gambar produk -->
            <div class="col-md-4 text-center mb-3">
                <img id="gambar-preview" src="<?= gambar_url($nilai['produk_gambar']) ?>"
                     class="gambar-besar mb-3" alt="Gambar produk">
                <div>
                    <label for="produk_gambar" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-image"></i> Pilih Gambar
                    </label>
                    <input type="file" id="produk_gambar" name="produk_gambar"
                           class="visually-hidden" accept="image/jpeg,image/png">
                </div>
                <small class="text-body-secondary">JPG atau PNG, maks 2 MB</small>
                <?php if ($error_gambar) : ?>
                    <div class="text-danger small mt-2"><?= html_escape($error_gambar) ?></div>
                <?php endif; ?>
            </div>

            <!-- Kolom kanan: data produk -->
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="produk_kode" class="form-label">Kode Produk</label>
                    <input type="text" id="produk_kode" name="produk_kode"
                           class="form-control <?= form_error('produk_kode') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_kode', $nilai['produk_kode']) ?>"
                           required maxlength="10" data-rule-alfanumerik="true">
                    <?= form_error('produk_kode', '<div class="invalid-feedback" id="produk_kode-error">', '</div>') ?>
                </div>

                <div class="mb-3">
                    <label for="produk_name" class="form-label">Nama Produk</label>
                    <input type="text" id="produk_name" name="produk_name"
                           class="form-control <?= form_error('produk_name') ? 'is-invalid' : '' ?>"
                           value="<?= set_value('produk_name', $nilai['produk_name']) ?>"
                           required minlength="3" maxlength="100">
                    <?= form_error('produk_name', '<div class="invalid-feedback" id="produk_name-error">', '</div>') ?>
                </div>

                <!-- Class pilih-cari diubah menjadi Select2 oleh app.js -->
                <div class="mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required
                            class="form-select pilih-cari <?= form_error('kategori_id') ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih kategori --</option>
                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= $k['kategori_id'] ?>"
                                <?= set_select('kategori_id', $k['kategori_id'], $k['kategori_id'] == $nilai['kategori_id']) ?>>
                                <?= html_escape($k['kategori_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?= form_error('kategori_id', '<div class="invalid-feedback" id="kategori_id-error">', '</div>') ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="produk_harga" class="form-label">Harga (Rp)</label>
                        <input type="number" id="produk_harga" name="produk_harga"
                               class="form-control <?= form_error('produk_harga') ? 'is-invalid' : '' ?>"
                               value="<?= set_value('produk_harga', $nilai['produk_harga']) ?>"
                               required min="1" step="1">
                        <?= form_error('produk_harga', '<div class="invalid-feedback" id="produk_harga-error">', '</div>') ?>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="produk_stok" class="form-label">Stok</label>
                        <input type="number" id="produk_stok" name="produk_stok"
                               class="form-control <?= form_error('produk_stok') ? 'is-invalid' : '' ?>"
                               value="<?= set_value('produk_stok', $nilai['produk_stok']) ?>"
                               required min="0" step="1">
                        <?= form_error('produk_stok', '<div class="invalid-feedback" id="produk_stok-error">', '</div>') ?>
                    </div>
                </div>

                <!-- Radio berbentuk tombol -->
                <div class="mb-3">
                    <span class="form-label d-block">Kondisi</span>
                    <?php $salah = form_error('produk_kondisi') ? 'is-invalid' : ''; ?>
                    <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                           id="kondisi_baru" value="baru" required
                           <?= set_radio('produk_kondisi', 'baru', $nilai['produk_kondisi'] === 'baru') ?>>
                    <label class="btn btn-outline-success" for="kondisi_baru">
                        <i class="bi bi-stars"></i> Baru
                    </label>
                    <input type="radio" class="btn-check <?= $salah ?>" name="produk_kondisi"
                           id="kondisi_bekas" value="bekas"
                           <?= set_radio('produk_kondisi', 'bekas', $nilai['produk_kondisi'] === 'bekas') ?>>
                    <label class="btn btn-outline-secondary" for="kondisi_bekas">
                        <i class="bi bi-recycle"></i> Bekas
                    </label>
                    <?= form_error('produk_kondisi', '<div class="invalid-feedback" id="produk_kondisi-error">', '</div>') ?>
                </div>

                <!-- Class editor diubah menjadi Summernote oleh app.js -->
                <div class="mb-3">
                    <label for="produk_deskripsi" class="form-label">Deskripsi
                        <small class="text-body-secondary">(boleh kosong)</small></label>
                    <textarea id="produk_deskripsi" name="produk_deskripsi" rows="5"
                              class="form-control editor <?= form_error('produk_deskripsi') ? 'is-invalid' : '' ?>"
                    ><?= set_value('produk_deskripsi', $nilai['produk_deskripsi']) ?></textarea>
                    <?= form_error('produk_deskripsi', '<div class="text-danger small">', '</div>') ?>
                </div>

                <!-- Switch. Input hidden mengirim 0 saat switch mati -->
                <div class="form-check form-switch">
                    <input type="hidden" name="produk_status" value="0">
                    <input type="checkbox" role="switch" class="form-check-input"
                           id="produk_status" name="produk_status" value="1"
                           <?= set_checkbox('produk_status', '1', $nilai['produk_status'] == 1) ?>>
                    <label class="form-check-label" for="produk_status">Dijual</label>
                </div>
            </div>

        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">Batal</a>
    </div>
    <?= form_close() ?>
</div>

<!-- Jendela potong gambar -->
<div class="modal fade" id="modal-crop" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Potong Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <div class="crop-area"><img id="crop-gambar" alt="Gambar yang dipotong"></div>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="mb-2">Hasil</p>
                        <div class="crop-preview mb-3"></div>
                        <div class="btn-group">
                            <button type="button" id="crop-putar" class="btn btn-outline-secondary" title="Putar">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                            <button type="button" id="crop-besar" class="btn btn-outline-secondary" title="Perbesar">
                                <i class="bi bi-zoom-in"></i>
                            </button>
                            <button type="button" id="crop-kecil" class="btn btn-outline-secondary" title="Perkecil">
                                <i class="bi bi-zoom-out"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="crop-pakai" class="btn btn-primary">
                    <i class="bi bi-crop"></i> Potong &amp; Pakai
                </button>
            </div>
        </div>
    </div>
</div>
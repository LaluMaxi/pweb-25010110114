<div class="card">
    <div class="card-header">
        <h3 class="card-title"><?= html_escape($produk['produk_name']) ?></h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center mb-3">
                <img src="<?= gambar_url($produk['produk_gambar']) ?>" class="gambar-besar mb-3" alt="Gambar produk">
                <div>
                    <?php if ($produk['produk_status']) : ?>
                        <span class="badge text-bg-success">Dijual</span>
                    <?php else : ?>
                        <span class="badge text-bg-secondary">Tidak dijual</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-8">
                <table class="table">
                    <tr>
                        <th>Kode</th>
                        <td><?= html_escape($produk['produk_kode']) ?></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td><?= html_escape($produk['produk_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td><?= html_escape($produk['kategori_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td><?= rupiah($produk['produk_harga']) ?></td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td><?= html_escape($produk['produk_stok']) ?></td>
                    </tr>
                    <tr>
                        <th>Kondisi</th>
                        <td><?= $produk['produk_kondisi'] === 'baru' ? 'Baru' : 'Bekas' ?></td>
                    </tr>
                    <tr>
                        <th>Ditambahkan</th>
                        <td><?= html_escape($produk['created_at']) ?></td>
                    </tr>
                </table>

                <h5>Deskripsi</h5>
                <!-- Tanpa html_escape karena isinya HTML, sudah dibersihkan saat disimpan -->
                <div><?= $produk['produk_deskripsi'] ?: '-' ?></div>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="<?= site_url('produk/edit/' . $produk['produk_id']) ?>" class="btn btn-warning">
            <i class="bi bi-pencil-square"></i> Ubah
        </a>
    </div>
</div>
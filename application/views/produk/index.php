<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Produk</h3>
        <div class="card-tools">
            <a href="<?= site_url('produk/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
        </div>
    </div>
    <div class="card-body">
        <table id="tabel-data" class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th class="tanpa-urut">Gambar</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th class="tanpa-urut">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produk as $key => $p) : ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td>
                            <img src="<?= gambar_url($p['produk_gambar']) ?>" class="gambar-kecil" alt="Gambar produk">
                        </td>
                        <td><?= html_escape($p['produk_kode']) ?></td>
                        <td><?= html_escape($p['produk_name']) ?></td>
                        <td><?= html_escape($p['kategori_name']) ?></td>
                        <td><?= rupiah($p['produk_harga']) ?></td>
                        <td><?= html_escape($p['produk_stok']) ?></td>
                        <td>
                            <?php if ($p['produk_status']) : ?>
                                <span class="badge text-bg-success">Dijual</span>
                            <?php else : ?>
                                <span class="badge text-bg-secondary">Tidak dijual</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('produk/detail/' . $p['produk_id']) ?>" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= site_url('produk/edit/' . $p['produk_id']) ?>" class="btn btn-sm btn-warning" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <?= form_open('produk/delete/' . $p['produk_id'], ['class' => 'd-inline form-hapus']) ?>
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
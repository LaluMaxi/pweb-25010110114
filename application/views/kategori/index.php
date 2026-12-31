<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Kategori</h3>
        <div class="card-tools">
            <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> Tambah Kategori
            </a>
        </div>
    </div>
    <div class="card-body">
        <table id="tabel-data" class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Jumlah Produk</th>
                    <th class="tanpa-urut">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kategori as $key => $k) : ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= html_escape($k['kategori_name']) ?></td>
                        <td><?= html_escape($k['kategori_keterangan'] ?: '-') ?></td>
                        <td><?= (int) $k['jumlah_produk'] ?></td>
                        <td>
                            <a href="<?= site_url('kategori/edit/' . $k['kategori_id']) ?>" class="btn btn-sm btn-warning" title="Ubah">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <?= form_open('kategori/delete/' . $k['kategori_id'], ['class' => 'd-inline form-hapus']) ?>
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
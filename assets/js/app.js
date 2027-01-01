var flash = document.getElementById('flash').dataset;

if (document.querySelector('#tabel-data')) {
    new DataTable('#tabel-data', {
        language: { url: flash.assets + 'js/dataTables.id.json' },
        columnDefs: [{ targets: 'tanpa-urut', orderable: false }]
    });
}

if (flash.success) {
    Swal.fire({ icon: 'success', title: 'Berhasil', text: flash.success, timer: 2000, showConfirmButton: false });
}

if (flash.error) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: flash.error });
}

document.addEventListener('submit', function (e) {
    var form = e.target.closest('.form-hapus');
    if (!form) return;

    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'Hapus data ini?',
        text: 'Data yang sudah dihapus tidak bisa dikembalikan.',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545'
    }).then(function (hasil) {
        if (hasil.isConfirmed) form.submit();
    });
});

$('#form-kategori').validate({
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) { el.closest('.mb-3').append(error); }
});

/* ===== Bagian produk ===== */

// Aturan buatan sendiri: hanya huruf dan angka (jQuery Validation tidak punya bawaannya)
$.validator.addMethod('alfanumerik', function (value, element) {
    return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
}, 'Hanya boleh berisi huruf dan angka.');

// Validasi di browser untuk form produk
$('#form-produk').validate({
    ignore: ':hidden, .note-editor *',
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) {
        // Pesan ditaruh di akhir kelompok, supaya pas untuk Select2 dan radio
        el.closest('.mb-3').append(error);
    }
});

// Gambar produk: pilih, potong 1:1, lalu tampilkan preview
var inputGambar = document.getElementById('produk_gambar');
if (inputGambar) {
    var modalCrop = new bootstrap.Modal('#modal-crop');
    var gambar = document.getElementById('crop-gambar');
    var gambarDipakai = new DataTransfer(); // hasil potong terakhir
    var cropper = null;

    var tolakGambar = function (pesan) {
        inputGambar.files = gambarDipakai.files;
        Swal.fire({ icon: 'error', title: 'Gambar ditolak', text: pesan });
    };

    // 1. File dipilih: periksa, lalu muat gambarnya
    inputGambar.addEventListener('change', function () {
        var file = inputGambar.files[0];
        if (!file) {
            inputGambar.files = gambarDipakai.files;
            return;
        }
        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            return tolakGambar('Gunakan file JPG atau PNG.');
        }
        if (file.size > 10 * 1024 * 1024) {
            return tolakGambar('Ukuran file maksimal 10 MB.');
        }

        gambar.onload = function () { modalCrop.show(); };
        gambar.onerror = function () { tolakGambar('File rusak atau bukan gambar.'); };
        gambar.src = URL.createObjectURL(file);
    });

    // 2. Jendela terbuka: pasang Cropper. Jendela tertutup: lepas lagi
    $('#modal-crop').on('shown.bs.modal', function () {
        cropper = new Cropper(gambar, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
            dragMode: 'move',
            preview: '.crop-preview'
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        inputGambar.files = gambarDipakai.files; // kalau batal, kembali ke pilihan sebelumnya
    });

    $('#crop-putar').on('click', function () { cropper.rotate(90); });
    $('#crop-besar').on('click', function () { cropper.zoom(0.1); });
    $('#crop-kecil').on('click', function () { cropper.zoom(-0.1); });

    // 3. Pakai hasil potong: jadikan file JPG 600 x 600, masukkan ke input file
    $('#crop-pakai').on('click', function () {
        var kanvas = cropper.getCroppedCanvas({ width: 600, height: 600, fillColor: '#fff' });

        kanvas.toBlob(function (blob) {
            gambarDipakai = new DataTransfer();
            gambarDipakai.items.add(new File([blob], 'produk.jpg', { type: 'image/jpeg' }));
            inputGambar.files = gambarDipakai.files;

            document.getElementById('gambar-preview').src = URL.createObjectURL(blob);
            modalCrop.hide();
        }, 'image/jpeg', 0.9);
    });
}

// Select2: dropdown dengan kotak pencarian
$('.pilih-cari').select2({
    theme: 'bootstrap-5',
    width: '100%',
    language: 'id'
}).on('change', function () {
    $(this).valid(); // hapus pesan merah begitu dipilih
});

// Summernote: editor teks untuk deskripsi produk
// $(function) = tunggu halaman siap, karena Summernote memakai tooltip Bootstrap
$(function () {
    $('.editor').summernote({
        lang: 'id-ID',
        height: 180,
        dialogsInBody: true,
        toolbar: [
            ['gaya', ['style']],
            ['huruf', ['bold', 'italic', 'underline', 'clear']],
            ['paragraf', ['ul', 'ol']],
            ['sisip', ['link']],
            ['lihat', ['codeview']]
        ],
        callbacks: {
            // Gambar yang di-drag ke editor ditolak, supaya tidak memenuhi database
            onImageUpload: function () {
                Swal.fire({ icon: 'info', title: 'Editor ini hanya untuk teks' });
            }
        }
    });
});
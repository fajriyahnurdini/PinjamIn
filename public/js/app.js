
document.addEventListener('DOMContentLoaded', function () {

    // =====================================
    // MODAL EDIT PENGGUNA
    // =====================================
    const modalEditUser = document.getElementById('modalEditUser');

    if (modalEditUser) {
        modalEditUser.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.dataset.id;
            const name = button.dataset.name;
            const email = button.dataset.email;
            const role = button.dataset.role;

            document.getElementById('formEditUser').action = '/user/' + id;
            document.getElementById('editName').value = name;
            document.getElementById('editEmail').value = email;
            document.getElementById('editRole').value = role;
        });
    }

    // =====================================
    // MODAL HAPUS PENGGUNA
    // =====================================
    const modalHapusUser = document.getElementById('modalHapusUser');

    if (modalHapusUser) {
        modalHapusUser.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.dataset.id;
            const name = button.dataset.name;

            document.getElementById('formHapusUser').action = '/user/' + id;
            document.getElementById('hapusNamaUser').textContent = name;
        });
    }

});


//greeting
document.addEventListener('DOMContentLoaded', function () {
    const greetingElement = document.getElementById('greeting-text');

    if (greetingElement) {
        const userName = greetingElement.textContent
            .replace(/^.*?,\s*/, '')
            .replace(/!$/, '');

        function updateGreeting() {
            const hour = Number(
                new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    hourCycle: 'h23'
                }).format(new Date())
            );

            let greeting;

            if (hour >= 5 && hour < 11) {
                greeting = 'Selamat pagi';
            } else if (hour >= 11 && hour < 15) {
                greeting = 'Selamat siang';
            } else if (hour >= 15 && hour < 18) {
                greeting = 'Selamat sore';
            } else {
                greeting = 'Selamat malam';
            }

            greetingElement.textContent = `${greeting}, ${userName}!`;
        }

        updateGreeting();
        setInterval(updateGreeting, 60000);
    }
});


/* ==========================================
   DATA ALAT - JAVASCRIPT
========================================== */

document.addEventListener('DOMContentLoaded', function () {

    // Preview foto tambah dan edit
    function previewImage(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);

        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files[0];

            if (!file) {
                preview.src = '';
                preview.classList.add('d-none');
                return;
            }

            if (!file.type.startsWith('image/')) {
                this.value = '';
                preview.src = '';
                preview.classList.add('d-none');
                alert('File harus berupa gambar.');
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
                preview.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });
    }

    previewImage('foto', 'previewFotoTambah');
    previewImage('edit_foto', 'previewFotoEditBaru');


    // Modal Detail Alat
    document.querySelectorAll('.btn-detail-alat').forEach(function (button) {
        button.addEventListener('click', function () {

            document.getElementById('detailNama').textContent =
                this.dataset.nama;

            document.getElementById('detailKode').textContent =
                this.dataset.kode;

            document.getElementById('detailKategori').textContent =
                this.dataset.kategori;

            document.getElementById('detailJumlah').textContent =
                this.dataset.jumlah + ' unit';

            document.getElementById('detailDeskripsi').textContent =
                this.dataset.deskripsi || 'Belum ada deskripsi.';

            const foto = document.getElementById('detailFoto');
            const fotoKosong = document.getElementById('detailFotoKosong');

            if (this.dataset.foto) {
                foto.src = this.dataset.foto;
                foto.classList.remove('d-none');
                fotoKosong.classList.add('d-none');
            } else {
                foto.src = '';
                foto.classList.add('d-none');
                fotoKosong.classList.remove('d-none');
            }

            const kondisi = document.getElementById('detailKondisi');
            kondisi.textContent = this.dataset.kondisi;
            kondisi.className = 'badge';

            if (this.dataset.kondisi === 'Baik') {
                kondisi.classList.add('bg-success-subtle', 'text-success');
            } else if (this.dataset.kondisi === 'Rusak Ringan') {
                kondisi.classList.add('bg-warning-subtle', 'text-warning');
            } else {
                kondisi.classList.add('bg-danger-subtle', 'text-danger');
            }
        });
    });


    // Modal Edit Alat
    document.querySelectorAll('.btn-edit-alat').forEach(function (button) {
        button.addEventListener('click', function () {

            const id = this.dataset.id;

            document.getElementById('formEditAlat').action =
                '/alat/' + id;

            document.getElementById('edit_alat_id').value = id;
            document.getElementById('edit_nama_alat').value = this.dataset.nama;
            document.getElementById('edit_kode_alat').value = this.dataset.kode;
            document.getElementById('edit_kategori_id').value = this.dataset.kategori;
            document.getElementById('edit_jumlah').value = this.dataset.jumlah;
            document.getElementById('edit_kondisi').value = this.dataset.kondisi;
            document.getElementById('edit_deskripsi').value = this.dataset.deskripsi || '';

            const fotoLama = document.getElementById('previewFotoEditLama');
            const fotoKosong = document.getElementById('fotoEditKosong');

            if (this.dataset.foto) {
                fotoLama.src = this.dataset.foto;
                fotoLama.classList.remove('d-none');
                fotoKosong.classList.add('d-none');
            } else {
                fotoLama.src = '';
                fotoLama.classList.add('d-none');
                fotoKosong.classList.remove('d-none');
            }

            document.getElementById('edit_foto').value = '';

            const previewBaru = document.getElementById('previewFotoEditBaru');
            previewBaru.src = '';
            previewBaru.classList.add('d-none');
        });
    });


    // Modal Hapus Alat
    document.querySelectorAll('.btn-hapus-alat').forEach(function (button) {
        button.addEventListener('click', function () {

            document.getElementById('formHapusAlat').action =
                this.dataset.action;

            document.getElementById('hapus_nama_alat').textContent =
                this.dataset.nama;
        });
    });


    // Ikon Feather
    if (window.feather) {
        feather.replace();
    }

});


//sidebar
const adminLayout = document.querySelector('.admin-layout');
const menuToggle = document.getElementById('menuToggle');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function bukaMenu() {
    adminLayout.classList.add('sidebar-open');
    menuToggle.setAttribute('aria-expanded', 'true');
}

function tutupMenu() {
    adminLayout.classList.remove('sidebar-open');
    menuToggle.setAttribute('aria-expanded', 'false');
}

menuToggle.addEventListener('click', function () {
    if (adminLayout.classList.contains('sidebar-open')) {
        tutupMenu();
    } else {
        bukaMenu();
    }
});

sidebarOverlay.addEventListener('click', tutupMenu);

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        tutupMenu();
    }
});


//tambah barang
function bukaModalTambah() {
    const modal = document.getElementById('modalTambah');

    if (modal) {
        modal.classList.add('is-open');
    }
}

function tutupModalTambah() {
    const modal = document.getElementById('modalTambah');

    if (modal) {
        modal.classList.remove('is-open');
    }
}


//edit barang
function tutupModalEdit() {
    const modal = document.getElementById('modalEdit');

    if (modal) {
        modal.classList.remove('is-open');
    }

    // Menghilangkan parameter edit_id dari alamat halaman
    const url = new URL(window.location.href);
    url.searchParams.delete('edit_id');
    window.history.replaceState({}, '', url);
}

//menutup modal jika area luar diklik
const modalTambah = document.getElementById('modalTambah');
const modalEdit = document.getElementById('modalEdit');

if (modalTambah) {
    modalTambah.addEventListener('click', function (e) {
        if (e.target === this) {
            tutupModalTambah();
        }
    });
}

if (modalEdit) {
    modalEdit.addEventListener('click', function (e) {
        if (e.target === this) {
            tutupModalEdit();
        }
    });
}

//modal konfirmasi hapus barang
const modalHapus = document.getElementById('modalHapus');
const tombolBatalHapus = document.getElementById('batalHapus');
const tombolKonfirmasiHapus = document.getElementById('konfirmasiHapus');

let formHapusAktif = null;

// Menangkap form hapus barang
document.querySelectorAll('form').forEach(function (form) {
    const inputAksi = form.querySelector('input[name="aksi"][value="hapus"]');

    if (inputAksi) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            formHapusAktif = form;
            modalHapus.classList.add('is-open');
        });
    }
});

// Menutup modal
function tutupModalHapus() {
    modalHapus.classList.remove('is-open');
    formHapusAktif = null;
}

// Tombol Batal
tombolBatalHapus.addEventListener('click', tutupModalHapus);

// Klik area luar modal
modalHapus.addEventListener('click', function (event) {
    if (event.target === modalHapus) {
        tutupModalHapus();
    }
});

// Tombol Ya, Hapus
tombolKonfirmasiHapus.addEventListener('click', function () {
    if (formHapusAktif) {
        formHapusAktif.submit();
    }
});

// Notifikasi berhasil dan gagal
const notifikasi = document.querySelectorAll(
    '.admin-main .container > .alert-ok, .admin-main .container > .alert-err'
);

if (notifikasi.length > 0) {

    // Menghapus parameter status dari URL
    const url = new URL(window.location.href);
    url.searchParams.delete('status');
    window.history.replaceState({}, '', url);

    // Menghilangkan notifikasi setelah 5 detik
    notifikasi.forEach(function (pesan) {
        setTimeout(function () {
            pesan.classList.add('is-hiding');

            setTimeout(function () {
                pesan.remove();
            }, 400);
        }, 5000);
    });
}
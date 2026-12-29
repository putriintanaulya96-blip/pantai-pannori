// Skrip aplikasi Pantai Pannori
(function () {
    // 1. Konfirmasi sebelum menghapus data
    document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-konfirmasi'))) {
                e.preventDefault();
            }
        });
    });

    // 2. Tombol menu pada layar sempit
    var tombolMenu = document.getElementById('menu-toggle');
    var sidebar = document.getElementById('sidebar');
    if (tombolMenu && sidebar) {
        tombolMenu.addEventListener('click', function () {
            var terbuka = sidebar.classList.toggle('open');
            tombolMenu.setAttribute('aria-expanded', terbuka ? 'true' : 'false');
        });
    }

    // 3. Pilihan periode laporan
    var periode = document.getElementById('periode');
    if (periode) {
        periode.addEventListener('change', function () {
            document.querySelectorAll('[data-periode]').forEach(function (kolom) {
                kolom.hidden = kolom.getAttribute('data-periode') !== periode.value;
            });
        });
    }

    // 4. Baris tiket dan total retribusi
    var baris = document.getElementById('tiket-rows');
    var template = document.getElementById('tiket-template');
    var total = document.getElementById('total-retribusi');
    if (!baris || !template || !total) { return; }

    function hitung() {
        var jumlah = 0;
        baris.querySelectorAll('.tiket-row').forEach(function (row) {
            var pilihan = row.querySelector('select');
            var opsi = pilihan.options[pilihan.selectedIndex];
            var tarif = Number(opsi.getAttribute('data-tarif')) || 0;
            var banyak = Number(row.querySelector('input').value) || 0;
            jumlah += tarif * Math.max(banyak, 0);
        });
        total.textContent = 'Rp ' + jumlah.toLocaleString('id-ID');
    }

    var berikutnya = Number(baris.getAttribute('data-next')) || 0;
    var tambah = document.getElementById('tambah-tiket');
    if (tambah) {
        tambah.addEventListener('click', function () {
            baris.insertAdjacentHTML('beforeend', template.innerHTML.replace(/__INDEX__/g, berikutnya++));
            hitung();
        });
    }

    baris.addEventListener('click', function (e) {
        var hapus = e.target.closest('.hapus-tiket');
        if (hapus && baris.querySelectorAll('.tiket-row').length > 1) {
            hapus.closest('.tiket-row').remove();
            hitung();
        }
    });
    baris.addEventListener('input', hitung);
    baris.addEventListener('change', hitung);
    hitung();
})();

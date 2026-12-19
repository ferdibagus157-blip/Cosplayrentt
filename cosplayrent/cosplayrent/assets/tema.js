// Tema gelap/terang: ingat pilihan di browser dan tampilkan tombol pengganti
(function () {
    var root = document.documentElement;
    var simpan = null;
    try { simpan = localStorage.getItem('tema'); } catch (e) {}
    var tema = simpan === 'dark' ? 'dark' : 'light';
    root.setAttribute('data-theme', tema);

    var css = document.createElement('link');
    css.rel = 'stylesheet';
    css.href = 'assets/css/tema.css';
    document.head.appendChild(css);

    // Ikon tab browser
    var ikon = document.createElement('link');
    ikon.rel = 'icon';
    ikon.type = 'image/png';
    ikon.href = 'assets/img/favicon.png';
    document.head.appendChild(ikon);

    document.addEventListener('DOMContentLoaded', function () {
        var tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'tombol-tema';
        tombol.setAttribute('aria-label', 'Ganti tema gelap atau terang');

        function tampil() {
            tombol.textContent = tema === 'dark' ? '☀️' : '🌙';
            tombol.title = tema === 'dark' ? 'Ganti ke tema terang' : 'Ganti ke tema gelap';
        }

        tombol.addEventListener('click', function () {
            tema = tema === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', tema);
            try { localStorage.setItem('tema', tema); } catch (e) {}
            tampil();
        });

        tampil();
        document.body.appendChild(tombol);

        // Menu samping bisa dibuka-tutup di layar kecil
        var samping = document.querySelector('.sidebar');
        if (samping) {
            var garis = document.createElement('button');
            garis.type = 'button';
            garis.className = 'tombol-menu';
            garis.textContent = '☰';
            garis.setAttribute('aria-label', 'Buka menu');
            var tirai = document.createElement('div');
            tirai.className = 'tirai-menu';

            function tutup() {
                samping.classList.remove('terbuka');
                tirai.classList.remove('terbuka');
            }
            garis.addEventListener('click', function () {
                samping.classList.toggle('terbuka');
                tirai.classList.toggle('terbuka');
            });
            tirai.addEventListener('click', tutup);
            samping.addEventListener('click', function (ev) {
                if (ev.target.closest('a')) { tutup(); }
            });
            document.body.appendChild(tirai);
            document.body.appendChild(garis);
        }
    });

    // Kotak konfirmasi sendiri (pengganti confirm bawaan browser).
    // Pakai di <form data-judul="..." data-konfirmasi="..." data-tombol="...">
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.hasAttribute || !form.hasAttribute('data-konfirmasi') || form.getAttribute('data-oke')) { return; }
        e.preventDefault();

        var tirai = document.createElement('div');
        tirai.className = 'kf-tirai';
        var kotak = document.createElement('div');
        kotak.className = 'kf-kotak';
        var judul = document.createElement('h3');
        judul.textContent = form.getAttribute('data-judul') || 'Yakin?';
        var teks = document.createElement('p');
        teks.textContent = form.getAttribute('data-konfirmasi');
        var baris = document.createElement('div');
        baris.className = 'kf-baris';
        var batal = document.createElement('button');
        batal.type = 'button';
        batal.className = 'kf-batal';
        batal.textContent = 'Kembali';
        var ya = document.createElement('button');
        ya.type = 'button';
        ya.className = 'kf-ya';
        ya.textContent = form.getAttribute('data-tombol') || 'Ya, lanjutkan';

        function tutup() {
            document.removeEventListener('keydown', tombolEsc);
            tirai.remove();
        }
        function tombolEsc(ev) { if (ev.key === 'Escape') { tutup(); } }

        batal.addEventListener('click', tutup);
        tirai.addEventListener('click', function (ev) { if (ev.target === tirai) { tutup(); } });
        ya.addEventListener('click', function () {
            form.setAttribute('data-oke', '1');
            tutup();
            form.submit();
        });
        document.addEventListener('keydown', tombolEsc);

        baris.appendChild(batal);
        baris.appendChild(ya);
        kotak.appendChild(judul);
        kotak.appendChild(teks);
        kotak.appendChild(baris);
        tirai.appendChild(kotak);
        document.body.appendChild(tirai);
        batal.focus();
    }, true);
})();

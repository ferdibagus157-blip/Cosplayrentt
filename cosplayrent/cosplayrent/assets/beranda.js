
(function () {
    // ===== Ubah data di sini =====
    var KONTAK = {
        wa: '6288227811181',                
        alamat: 'Purbalingga, Jawa Tengah',
        jam: 'Setiap hari, 06.00 - 00.00 WIB'
    };
    var TESTIMONI = [
        { nama: 'Kopral', teks: 'Kostumnya bersih dan lengkap, wig-nya rapi. Proses sewanya gampang.', anime: 'Demon Slayer' },
        { nama: 'Pierdi', teks: 'Admin ramah dan cepat konfirmasi. Pas buat foto di event kemarin.', anime: 'Jujutsu Kaisen' },
        { nama: 'Putri', teks: 'Harganya terjangkau dan ukurannya pas. Pasti sewa lagi!', anime: 'Naruto' }
    ];
    var FAQ = [
        ['Berapa lama masa sewa?', 'Harga yang tertera berlaku per 3 hari. Kalau lebih dari 3 hari, dihitung per paket 3 hari berikutnya.'],
        ['Bagaimana cara memesan?', 'Daftar akun, pilih kostum, isi formulir sewa, lalu lakukan pembayaran. Admin akan mengonfirmasi pesananmu.'],
        ['Apa saja metode pembayarannya?', 'Transfer bank, QRIS, atau tunai. Untuk transfer dan QRIS, unggah bukti pembayaran di halaman Pembayaran.'],
        ['Kalau stok habis bagaimana?', 'Kostum dengan stok habis tidak bisa dipesan. Stok kembali otomatis saat kostum dikembalikan.'],
        ['Bisa membatalkan pesanan?', 'Bisa, selama statusnya masih Menunggu. Buka Data Penyewaan lalu klik Batalkan.']
    ];

    function el(tag, kelas, isi) {
        var e = document.createElement(tag);
        if (kelas) e.className = kelas;
        if (isi !== undefined) e.textContent = isi;
        return e;
    }
    function rp(n) { return 'Rp' + Number(n).toLocaleString('id-ID'); }

    // ===== Gaya =====
    var gaya = el('style');
    gaya.textContent =
        '.bd-bagian{margin:24px;padding:48px 28px;border-radius:28px;background:#fff;text-align:center}' +
        '.bd-bagian h2{margin:6px 0 28px;font-size:32px;color:#2b2358}' +
        '.bd-kecil{font-size:12px;letter-spacing:.2em;color:#6c63d9;font-weight:700}' +
        '.bd-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;max-width:980px;margin:0 auto}' +
        '.bd-kartu{padding:24px 18px;border:1px solid #e8e5f5;border-radius:20px;background:#fbfaff;text-align:left}' +
        '.bd-kartu strong{display:block;font-size:30px;color:#4b41c4}' +
        '.bd-kartu h3{margin:0 0 6px;color:#2b2358}.bd-kartu p{margin:0;color:#6f6a8f;line-height:1.6}' +
        '.bd-bintang{color:#f0a91c;letter-spacing:2px;margin-bottom:8px}' +
        '.bd-nama{margin-top:12px;font-weight:700;color:#2b2358}.bd-sub{font-size:13px;color:#8a85ad}' +
        '.bd-faq{max-width:760px;margin:0 auto;text-align:left}' +
        '.bd-faq details{margin-bottom:10px;padding:14px 18px;border:1px solid #e8e5f5;border-radius:14px;background:#fbfaff}' +
        '.bd-faq summary{cursor:pointer;font-weight:700;color:#2b2358}' +
        '.bd-faq p{margin:10px 0 0;color:#6f6a8f;line-height:1.6}' +
        '.bd-kontak{background:linear-gradient(135deg,#1d1742,#3b2f85);color:#dedaf7}' +
        '.bd-kontak h2{color:#fff}.bd-kontak .bd-kecil{color:#c9c5ff}' +
        '.bd-kontak .bd-kartu{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.18)}' +
        '.bd-kontak .bd-kartu h3{color:#fff}.bd-kontak .bd-kartu p{color:#dedaf7}' +
        '.bd-tombol{display:inline-block;margin-top:22px;padding:13px 28px;border-radius:999px;background:#25d366;color:#fff;font-weight:700;text-decoration:none}' +
        '.bd-wa{position:fixed;right:20px;bottom:80px;z-index:100;display:flex;align-items:center;justify-content:center;width:48px;height:48px;border-radius:50%;background:#25d366;color:#fff;font-size:22px;text-decoration:none;box-shadow:0 8px 20px rgba(0,0,0,.3)}' +
        '.costume-card{cursor:pointer}' +
        '.bd-tirai{position:fixed;inset:0;z-index:300;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(10,8,30,.65)}' +
        '.bd-modal{position:relative;display:grid;grid-template-columns:1fr 1fr;gap:20px;width:100%;max-width:780px;max-height:90vh;overflow:auto;padding:24px;border-radius:24px;background:#fff;color:#2b2358}' +
        '.bd-modal img{width:100%;border-radius:16px;object-fit:cover;aspect-ratio:1/1;background:#ece9fb}' +
        '.bd-modal h3{margin:4px 0;font-size:24px;color:#2b2358}.bd-modal p{color:#6f6a8f;line-height:1.6}' +
        '.bd-x{position:absolute;top:10px;right:14px;border:0;background:none;font-size:26px;cursor:pointer;color:#6f6a8f}' +
        '.bd-sewa{display:inline-block;margin-top:10px;padding:12px 24px;border-radius:999px;background:#6c63d9;color:#fff;font-weight:700;text-decoration:none}' +
        '.bd-sewa.mati{background:#c9c5dd;pointer-events:none}' +
        '@media(max-width:700px){.bd-modal{grid-template-columns:1fr}.bd-bagian{margin:12px;padding:32px 16px}}' +
        'html[data-theme="dark"] .bd-bagian{background:#181432}' +
        'html[data-theme="dark"] .bd-bagian h2,html[data-theme="dark"] .bd-kartu h3,html[data-theme="dark"] .bd-nama,html[data-theme="dark"] .bd-faq summary{color:#f1efff}' +
        'html[data-theme="dark"] .bd-kartu,html[data-theme="dark"] .bd-faq details{background:#1c1838;border-color:#2e2a55}' +
        'html[data-theme="dark"] .bd-kartu p,html[data-theme="dark"] .bd-faq p,html[data-theme="dark"] .bd-sub{color:#b7b3dc}' +
        'html[data-theme="dark"] .bd-kartu strong{color:#a79fff}' +
        'html[data-theme="dark"] .bd-kontak{background:linear-gradient(135deg,#1d1742,#3b2f85)}' +
        'html[data-theme="dark"] .bd-modal{background:#1c1838;color:#f1efff}' +
        'html[data-theme="dark"] .bd-modal h3{color:#fff}html[data-theme="dark"] .bd-modal p{color:#b7b3dc}';

    function bagian(judul, kecil, isi, tambahan) {
        var s = el('section', 'bd-bagian ' + (tambahan || ''));
        s.appendChild(el('div', 'bd-kecil', kecil));
        s.appendChild(el('h2', '', judul));
        s.appendChild(isi);
        return s;
    }
    function kartu(judul, teks) {
        var k = el('div', 'bd-kartu');
        if (judul) k.appendChild(el('h3', '', judul));
        k.appendChild(el('p', '', teks));
        return k;
    }

    document.addEventListener('DOMContentLoaded', function () {
        var utama = document.querySelector('main');
        if (!utama) return;
        document.head.appendChild(gaya);

        var katalog = document.querySelector('#katalog');
        var cara = document.querySelector('.how-section');
        var terakhir = cara || katalog || utama.lastElementChild;

        // Data kostum (untuk statistik dan jendela detail)
        var data = { login: false, kostum: [] };
        fetch('kostum_json.php').then(function (r) { return r.json(); }).then(function (d) {
            data = d;
            var judul = {};
            d.kostum.forEach(function (k) { judul[k.anime] = 1; });
            var angka = statistik.querySelectorAll('strong');
            angka[0].textContent = d.kostum.length;
            angka[1].textContent = Object.keys(judul).length;
        }).catch(function () {});

        // 1. Statistik dan keunggulan
        var gridStat = el('div', 'bd-grid');
        [['0', 'Pilihan kostum', 'Dari berbagai anime populer.'],
         ['0', 'Judul anime', 'Terus bertambah setiap bulan.'],
         ['3 hari', 'Per paket sewa', 'Harga jelas, tanpa biaya tersembunyi.'],
         ['Lengkap', 'Wig & aksesoris', 'Siap pakai untuk event dan foto.']].forEach(function (a) {
            var k = el('div', 'bd-kartu');
            k.appendChild(el('strong', '', a[0]));
            k.appendChild(el('h3', '', a[1]));
            k.appendChild(el('p', '', a[2]));
            gridStat.appendChild(k);
        });
        var statistik = bagian('Kenapa sewa di Ferdi4nncos?', 'KEUNGGULAN KAMI', gridStat);
        terakhir.insertAdjacentElement('beforebegin', statistik);

        // 2. Testimoni
        var gridT = el('div', 'bd-grid');
        TESTIMONI.forEach(function (t) {
            var k = el('div', 'bd-kartu');
            k.appendChild(el('div', 'bd-bintang', '★★★★★'));
            k.appendChild(el('p', '', '"' + t.teks + '"'));
            k.appendChild(el('div', 'bd-nama', t.nama));
            k.appendChild(el('div', 'bd-sub', 'Menyewa kostum ' + t.anime));
            gridT.appendChild(k);
        });
        var blokT = bagian('Kata mereka', 'TESTIMONI', gridT);

        // 3. FAQ
        var faq = el('div', 'bd-faq');
        FAQ.forEach(function (f) {
            var d = el('details');
            d.appendChild(el('summary', '', f[0]));
            d.appendChild(el('p', '', f[1]));
            faq.appendChild(d);
        });
        var blokF = bagian('Pertanyaan yang sering diajukan', 'FAQ', faq);

        // 4. Kontak
        var gridK = el('div', 'bd-grid');
        gridK.appendChild(kartu('Lokasi', KONTAK.alamat));
        gridK.appendChild(kartu('Jam buka', KONTAK.jam));
        gridK.appendChild(kartu('WhatsApp', '+' + KONTAK.wa));
        var blokK = bagian('Hubungi kami', 'KONTAK', gridK, 'bd-kontak');
        var wa = el('a', 'bd-tombol', 'Chat via WhatsApp');
        wa.href = 'https://wa.me/' + KONTAK.wa;
        wa.target = '_blank';
        wa.rel = 'noopener';
        blokK.appendChild(wa);

        var sisip = cara || statistik;
        sisip.insertAdjacentElement('afterend', blokT);
        blokT.insertAdjacentElement('afterend', blokF);
        blokF.insertAdjacentElement('afterend', blokK);

        // Tombol WhatsApp melayang
        var wa2 = el('a', 'bd-wa', '💬');
        wa2.href = wa.href;
        wa2.target = '_blank';
        wa2.rel = 'noopener';
        wa2.title = 'Chat WhatsApp';
        document.body.appendChild(wa2);

        // Setelah pesanan terkirim: ajak pelanggan konfirmasi lewat WhatsApp
        if (location.search.indexOf('status=success') !== -1) {
            var pesan = 'Halo admin Ferdi4nncos, saya baru memesan kostum lewat website. Mohon dikonfirmasi ya.';
            var kotakWa = el('div');
            kotakWa.style.cssText = 'margin:16px 24px;padding:16px 20px;border-radius:16px;background:#e1f5ec;color:#1f7353;display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between';
            kotakWa.appendChild(el('span', '', 'Pesanan terkirim! Konfirmasi lebih cepat lewat WhatsApp.'));
            var tombolWa = el('a', 'bd-tombol', 'Konfirmasi via WhatsApp');
            tombolWa.style.margin = '0';
            tombolWa.href = 'https://wa.me/' + KONTAK.wa + '?text=' + encodeURIComponent(pesan);
            tombolWa.target = '_blank';
            tombolWa.rel = 'noopener';
            kotakWa.appendChild(tombolWa);
            utama.insertBefore(kotakWa, utama.firstChild);
        }

        // 5. Detail kostum (klik kartu)
        function tutup() {
            var t = document.querySelector('.bd-tirai');
            if (t) t.remove();
        }
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(); });

        document.querySelectorAll('.costume-card').forEach(function (kartuEl) {
            kartuEl.addEventListener('click', function (e) {
                if (e.target.closest('a, button')) return;
                var h3 = kartuEl.querySelector('h3');
                var nama = h3 ? h3.textContent.trim() : '';
                var k = data.kostum.filter(function (x) { return x.name === nama; })[0];
                if (!k) return;

                var tirai = el('div', 'bd-tirai');
                tirai.addEventListener('click', function (ev) { if (ev.target === tirai) tutup(); });
                var kotak = el('div', 'bd-modal');
                var x = el('button', 'bd-x', '×');
                x.type = 'button';
                x.addEventListener('click', tutup);
                var gambar = el('img');
                gambar.src = k.image;
                gambar.alt = k.name;
                var isi = el('div');
                isi.appendChild(el('div', 'bd-kecil', k.anime.toUpperCase()));
                isi.appendChild(el('h3', '', k.name));
                isi.appendChild(el('p', '', k.description || 'Kostum cosplay siap sewa.'));
                isi.appendChild(el('p', '', 'Ukuran: ' + k.size + ' · Stok: ' + k.stock));
                isi.appendChild(el('strong', '', rp(k.price) + ' / 3 hari'));
                isi.appendChild(el('br'));

                var sewa = el('a', 'bd-sewa');
                if (k.stock <= 0) {
                    sewa.textContent = 'Stok habis';
                    sewa.className += ' mati';
                } else if (!data.login) {
                    sewa.textContent = 'Daftar untuk sewa';
                    sewa.href = 'akun.php?aksi=daftar';
                } else {
                    sewa.textContent = 'Sewa sekarang';
                    sewa.href = 'booking.php?id=' + k.id;
                }
                isi.appendChild(sewa);
                kotak.appendChild(x);
                kotak.appendChild(gambar);
                kotak.appendChild(isi);
                tirai.appendChild(kotak);
                document.body.appendChild(tirai);
            });
        });
    });
})();

// Pencarian dan filter anime untuk katalog kostum
document.addEventListener('DOMContentLoaded', function () {
    var katalog = document.querySelector('.catalog');
    if (!katalog) return;

    var kartu = Array.prototype.slice.call(katalog.querySelectorAll('.costume-card'));
    if (kartu.length === 0) return;

    // Data tiap kartu
    var data = kartu.map(function (el) {
        var nama = el.querySelector('h3');
        var anime = el.querySelector('.anime-label');
        return {
            el: el,
            nama: nama ? nama.textContent.trim() : '',
            anime: anime ? anime.textContent.trim() : ''
        };
    });

    // Daftar anime unik
    var daftarAnime = [];
    data.forEach(function (d) {
        if (d.anime && daftarAnime.indexOf(d.anime) === -1) daftarAnime.push(d.anime);
    });

    // Gaya
    var gaya = document.createElement('style');
    gaya.textContent =
        '.cari-bar{display:flex;flex-direction:column;gap:14px;margin:0 0 24px}' +
        '.cari-input{width:100%;max-width:420px;box-sizing:border-box;padding:14px 20px;border:1px solid #d8d4ef;' +
        'border-radius:999px;font-size:15px;background:#fff;outline:none;color:#2b2358}' +
        '.cari-input:focus{border-color:#6c63d9;box-shadow:0 0 0 4px rgba(108,99,217,.15)}' +
        '.cari-chips{display:flex;flex-wrap:wrap;gap:8px}' +
        '.cari-chip{padding:8px 16px;border:1px solid #d8d4ef;border-radius:999px;background:#fff;color:#55506f;' +
        'font-size:13px;cursor:pointer}' +
        '.cari-chip:hover{border-color:#6c63d9;color:#4b41c4}' +
        '.cari-chip.aktif{background:#6c63d9;border-color:#6c63d9;color:#fff}' +
        '.cari-info{font-size:13px;color:#7a74a0}' +
        '.cari-kosong{display:none;padding:40px 16px;text-align:center;color:#7a74a0;background:#fff;' +
        'border:1px dashed #d8d4ef;border-radius:16px;margin-bottom:24px}';
    document.head.appendChild(gaya);

    // Bagian pencarian
    var bar = document.createElement('div');
    bar.className = 'cari-bar';

    var input = document.createElement('input');
    input.type = 'search';
    input.className = 'cari-input';
    input.placeholder = 'Cari kostum atau anime...';
    input.setAttribute('aria-label', 'Cari kostum');
    bar.appendChild(input);

    var chips = document.createElement('div');
    chips.className = 'cari-chips';
    bar.appendChild(chips);

    var info = document.createElement('div');
    info.className = 'cari-info';
    bar.appendChild(info);

    var kosong = document.createElement('div');
    kosong.className = 'cari-kosong';
    kosong.textContent = 'Kostum yang kamu cari belum ada. Coba kata kunci lain.';

    katalog.parentNode.insertBefore(bar, katalog);
    katalog.parentNode.insertBefore(kosong, katalog);

    var terpilih = 'Semua';

    function buatChip(label) {
        var tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.className = 'cari-chip';
        tombol.textContent = label;
        tombol.addEventListener('click', function () {
            terpilih = label;
            terapkan();
        });
        chips.appendChild(tombol);
        return tombol;
    }

    var tombolChip = [buatChip('Semua')].concat(daftarAnime.map(buatChip));

    function terapkan() {
        var kata = input.value.trim().toLowerCase();
        var tampil = 0;

        data.forEach(function (d) {
            var cocokKata = !kata || (d.nama + ' ' + d.anime).toLowerCase().indexOf(kata) !== -1;
            var cocokAnime = terpilih === 'Semua' || d.anime === terpilih;
            var tampilkan = cocokKata && cocokAnime;
            d.el.style.display = tampilkan ? '' : 'none';
            if (tampilkan) tampil++;
        });

        tombolChip.forEach(function (t) {
            t.classList.toggle('aktif', t.textContent === terpilih);
        });

        info.textContent = 'Menampilkan ' + tampil + ' dari ' + data.length + ' kostum';
        kosong.style.display = tampil === 0 ? 'block' : 'none';
    }

    input.addEventListener('input', terapkan);
    terapkan();
});

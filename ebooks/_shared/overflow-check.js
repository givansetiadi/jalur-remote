// Pemeriksa otomatis untuk ebook: tandai halaman yang isinya masuk ke area kaki halaman.
// Hasilnya ditulis ke <body data-overflow="..."> (dibaca saat build lewat --dump-dom).
(function () {
    function check() {
        var pages = document.querySelectorAll('.page');
        var bad = [];
        pages.forEach(function (p, i) {
            if (p.classList.contains('dark') || p.classList.contains('part')) return;
            var limit = p.getBoundingClientRect().bottom - 50; // ±13mm area kaki halaman
            Array.prototype.forEach.call(p.querySelectorAll(':scope > *:not(.foot):not(.run):not(.rail):not(.dots):not(.chap):not(.num)'), function (el) {
                var over = Math.round(el.getBoundingClientRect().bottom - limit);
                if (over > 1) bad.push((i + 1) + ':' + over + 'px');
            });
        });
        document.body.setAttribute('data-overflow', bad.join(',') || 'none');
        document.body.setAttribute('data-pages', pages.length);
    }
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(check); else window.addEventListener('load', check);
})();

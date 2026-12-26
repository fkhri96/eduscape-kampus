// Animasi gulir: elemen dengan data-muncul tampil sekali saat masuk layar.
// Tanpa JavaScript atau saat pengguna mematikan animasi, semua isi langsung terlihat.
(() => {
    const tanpaGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (tanpaGerak || !('IntersectionObserver' in window)) return;

    const pantau = new IntersectionObserver((daftar) => {
        daftar.forEach(({ target, isIntersecting }) => {
            if (!isIntersecting) return;
            target.classList.add('tampil');
            pantau.unobserve(target);
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -6% 0px' });

    document.documentElement.classList.add('gerak');
    document.querySelectorAll('[data-muncul]').forEach((elemen) => pantau.observe(elemen));
})();

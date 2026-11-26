document.addEventListener("DOMContentLoaded", function () {
    const sectionPesanan = document.getElementById("monitoring-pesanan");

    if (!sectionPesanan) return;

    const storageKey = "lokamarket_admin_statistik_scroll";

    if ("scrollRestoration" in history) {
        history.scrollRestoration = "manual";
    }

    const savedPosition = sessionStorage.getItem(storageKey);

    if (savedPosition !== null) {
        sessionStorage.removeItem(storageKey);

        const offset = Number(savedPosition);

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                const sectionTop =
                    sectionPesanan.getBoundingClientRect().top + window.scrollY;

                window.scrollTo({
                    top: Math.max(0, sectionTop + offset),
                    behavior: "instant",
                });
            });
        });
    }

    sectionPesanan.addEventListener("click", function (event) {
        const link = event.target.closest("a[href]");

        if (!link) return;

        if (
            link.target === "_blank" ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (
            url.origin !== window.location.origin ||
            url.pathname !== window.location.pathname
        ) {
            return;
        }

        const sectionTop =
            sectionPesanan.getBoundingClientRect().top + window.scrollY;

        const offset = window.scrollY - sectionTop;

        sessionStorage.setItem(storageKey, String(offset));
    });
});

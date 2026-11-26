document.addEventListener("DOMContentLoaded", function () {
    const withdrawButtons = document.querySelectorAll("[data-withdraw-open]");
    const withdrawModals = document.querySelectorAll("[data-withdraw-modal]");

    let activeWithdrawModal = null;
    let previousFocusedElement = null;
    let closeTimer = null;

    // =================================================
    // BUKA MODAL
    // =================================================

    function openWithdrawDetail(modal, button) {
        if (!modal) return;

        // Batalkan animasi penutupan sebelumnya
        if (closeTimer) {
            clearTimeout(closeTimer);
            closeTimer = null;
        }

        // Tutup modal sebelumnya tanpa mengembalikan fokus
        if (activeWithdrawModal && activeWithdrawModal !== modal) {
            const oldModal = activeWithdrawModal;
            const oldPanel = oldModal.querySelector("[data-withdraw-panel]");

            oldModal.classList.add("hidden");
            oldModal.classList.remove("flex", "opacity-0");

            oldModal.setAttribute("aria-hidden", "true");

            if (oldPanel) {
                oldPanel.classList.remove(
                    "translate-y-0",
                    "scale-100",
                    "opacity-100",
                );

                oldPanel.classList.add(
                    "translate-y-5",
                    "scale-95",
                    "opacity-0",
                );
            }
        }

        activeWithdrawModal = modal;
        previousFocusedElement = button;

        const panel = modal.querySelector("[data-withdraw-panel]");

        modal.classList.remove("hidden");
        modal.classList.add("flex");

        modal.setAttribute("aria-hidden", "false");

        document.body.classList.add("overflow-hidden");

        // Jalankan animasi setelah modal ditampilkan
        requestAnimationFrame(function () {
            modal.classList.remove("opacity-0");

            if (panel) {
                panel.classList.remove(
                    "translate-y-5",
                    "scale-95",
                    "opacity-0",
                );

                panel.classList.add(
                    "translate-y-0",
                    "scale-100",
                    "opacity-100",
                );
            }
        });

        // Fokus ke tombol tutup
        const closeButton = modal.querySelector("[data-withdraw-close]");

        if (closeButton) {
            closeButton.focus();
        }
    }

    // =================================================
    // TUTUP MODAL
    // =================================================

    function closeWithdrawDetail(modal, restoreFocus = true) {
        if (!modal || modal.classList.contains("hidden")) return;

        const panel = modal.querySelector("[data-withdraw-panel]");

        modal.classList.add("opacity-0");

        modal.setAttribute("aria-hidden", "true");

        if (panel) {
            panel.classList.remove("translate-y-0", "scale-100", "opacity-100");

            panel.classList.add("translate-y-5", "scale-95", "opacity-0");
        }

        if (closeTimer) {
            clearTimeout(closeTimer);
        }

        closeTimer = setTimeout(function () {
            modal.classList.add("hidden");
            modal.classList.remove("flex");

            if (activeWithdrawModal === modal) {
                activeWithdrawModal = null;
            }

            // Aktifkan kembali scroll halaman
            if (!activeWithdrawModal) {
                document.body.classList.remove("overflow-hidden");
            }

            // Kembalikan fokus ke tombol sebelumnya
            if (
                restoreFocus &&
                previousFocusedElement &&
                document.contains(previousFocusedElement)
            ) {
                previousFocusedElement.focus();
            }

            previousFocusedElement = null;
            closeTimer = null;
        }, 300);
    }

    // =================================================
    // EVENT TOMBOL BUKA
    // =================================================

    withdrawButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const withdrawId = button.dataset.withdrawOpen;

            const modal = document.getElementById(
                "withdrawModal-" + withdrawId,
            );

            if (!modal) return;

            openWithdrawDetail(modal, button);
        });
    });

    // =================================================
    // EVENT TOMBOL TUTUP
    // =================================================

    withdrawModals.forEach(function (modal) {
        const closeButtons = modal.querySelectorAll("[data-withdraw-close]");

        closeButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                closeWithdrawDetail(modal);
            });
        });

        // Klik backdrop untuk menutup
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeWithdrawDetail(modal);
            }
        });
    });

    // =================================================
    // TUTUP DENGAN ESCAPE
    // =================================================

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && activeWithdrawModal) {
            closeWithdrawDetail(activeWithdrawModal);
        }
    });

    // =================================================
    // PENCEGAHAN SCROLL BODY SAAT MODAL TERBUKA
    // =================================================

    withdrawModals.forEach(function (modal) {
        modal.addEventListener(
            "wheel",
            function (event) {
                const panel = modal.querySelector("[data-withdraw-panel]");

                if (!panel || !panel.contains(event.target)) {
                    event.preventDefault();
                }
            },
            { passive: false },
        );
    });
});

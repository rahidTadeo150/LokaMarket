document.addEventListener("DOMContentLoaded", function () {
    const rekeningModal = document.getElementById("rekeningModal");
    const withdrawModal = document.getElementById("withdrawModal");

    window.openModal = function (id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove("hidden");
        modal.classList.add("flex");

        document.body.classList.add("overflow-hidden");
    };

    window.closeModal = function (id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add("hidden");
        modal.classList.remove("flex");

        const rekeningOpen =
            rekeningModal && !rekeningModal.classList.contains("hidden");

        const withdrawOpen =
            withdrawModal && !withdrawModal.classList.contains("hidden");

        if (!rekeningOpen && !withdrawOpen) {
            document.body.classList.remove("overflow-hidden");
        }
    };

    window.openRekeningModal = function () {
        window.openModal("rekeningModal");
    };

    window.closeRekeningModal = function () {
        window.closeModal("rekeningModal");
    };

    window.openWithdrawModal = function () {
        window.openModal("withdrawModal");
    };

    window.closeWithdrawModal = function () {
        window.closeModal("withdrawModal");
    };

    [rekeningModal, withdrawModal].forEach(function (modal) {
        if (!modal) return;

        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                window.closeModal(modal.id);
            }
        });
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            window.closeRekeningModal();
            window.closeWithdrawModal();
        }
    });

    const rekeningForm = document.getElementById("rekeningForm");

    if (rekeningForm) {
        const metodeInputs = rekeningForm.querySelectorAll(
            'input[name="metode"]',
        );

        const bankFields = document.getElementById("bankFields");
        const ewalletFields = document.getElementById("ewalletFields");

        const bankProvider = document.getElementById("bankProvider");
        const ewalletProvider = document.getElementById("ewalletProvider");

        const ownerLabel = document.getElementById("ownerLabel");
        const numberLabel = document.getElementById("numberLabel");
        const numberHelp = document.getElementById("numberHelp");
        const numberIcon = document.getElementById("numberIcon");
        const numberInput = document.getElementById("nomor_rekening");

        function updateRekeningForm() {
            const selected = rekeningForm.querySelector(
                'input[name="metode"]:checked',
            );

            const metode = selected ? selected.value : "bank";
            const isEwallet = metode === "ewallet";

            bankFields.classList.toggle("hidden", isEwallet);
            ewalletFields.classList.toggle("hidden", !isEwallet);

            bankProvider.disabled = isEwallet;
            ewalletProvider.disabled = !isEwallet;

            bankProvider.required = !isEwallet;
            ewalletProvider.required = isEwallet;

            if (isEwallet) {
                ownerLabel.textContent = "Nama pemilik akun";
                numberLabel.textContent = "Nomor HP terdaftar";

                numberHelp.textContent =
                    "Masukkan nomor HP yang terhubung dengan akun E-Wallet.";

                numberInput.placeholder = "Contoh: 08xxxxxxxxxx";
                numberInput.inputMode = "numeric";

                numberIcon.className = "fa-solid fa-mobile-screen-button";
            } else {
                ownerLabel.textContent = "Nama pemilik rekening";
                numberLabel.textContent = "Nomor rekening";

                numberHelp.textContent =
                    "Pastikan nomor rekening benar dan masih aktif.";

                numberInput.placeholder = "Masukkan nomor rekening";
                numberInput.inputMode = "numeric";

                numberIcon.className = "fa-solid fa-building-columns";
            }
        }

        metodeInputs.forEach(function (input) {
            input.addEventListener("change", updateRekeningForm);
        });

        updateRekeningForm();
    }

    const validation = document.getElementById("saldo-modal-validation");

    if (validation) {
        if (validation.dataset.rekeningError === "true") {
            window.openRekeningModal();
        } else if (validation.dataset.withdrawError === "true") {
            window.openWithdrawModal();
        }
    }

    // ==========================================
    // TARIK SALDO - VALIDASI SALDO DAN NOMINAL
    // ==========================================

    const withdrawForm = document.getElementById("withdrawForm");
    const withdrawAmount = document.getElementById("jumlah_withdraw");
    const withdrawMaxButton = document.getElementById("withdrawMaxButton");
    const withdrawError = document.getElementById("withdrawAmountError");
    const withdrawSubmit = document.getElementById("submitWithdrawButton");
    const rekeningWithdraw = document.getElementById("rekening_withdraw");

    if (withdrawForm && withdrawAmount) {
        const minimumWithdraw = 10000;
        const maximumWithdraw = Math.max(0, Number(withdrawAmount.max) || 0);

        function showWithdrawError(message) {
            if (!withdrawError) return;

            withdrawError.textContent = message;
            withdrawError.classList.remove("hidden");
        }

        function clearWithdrawError() {
            if (!withdrawError) return;

            withdrawError.textContent = "";
            withdrawError.classList.add("hidden");
        }

        function saldoTidakCukup() {
            return maximumWithdraw < minimumWithdraw;
        }

        function validateWithdrawAmount() {
            const value = Number(withdrawAmount.value);

            clearWithdrawError();

            // Saldo tersedia tidak mencapai minimum
            if (saldoTidakCukup()) {
                showWithdrawError(
                    "Saldo tersedia belum mencukupi minimum pencairan Rp10.000.",
                );
                return false;
            }

            // Nominal kosong
            if (!withdrawAmount.value || !Number.isFinite(value)) {
                showWithdrawError(
                    "Masukkan nominal pencairan terlebih dahulu.",
                );
                return false;
            }

            // Kurang dari minimum
            if (value < minimumWithdraw) {
                showWithdrawError("Minimum pencairan adalah Rp10.000.");
                return false;
            }

            // Melebihi saldo
            if (value > maximumWithdraw) {
                showWithdrawError(
                    "Saldo tersedia tidak mencukupi untuk nominal pencairan tersebut. Saldo maksimal Rp" +
                        new Intl.NumberFormat("id-ID").format(maximumWithdraw) +
                        ".",
                );
                return false;
            }

            // Harus bilangan bulat
            if (!Number.isInteger(value)) {
                showWithdrawError(
                    "Nominal pencairan harus berupa bilangan bulat.",
                );
                return false;
            }

            return true;
        }

        // ======================================
        // KONDISI SALDO TIDAK MENCUKUPI
        // ======================================

        if (saldoTidakCukup()) {
            withdrawAmount.disabled = true;

            if (withdrawMaxButton) {
                withdrawMaxButton.disabled = true;
                withdrawMaxButton.classList.add(
                    "cursor-not-allowed",
                    "opacity-50",
                );
            }

            document
                .querySelectorAll("[data-withdraw-amount]")
                .forEach(function (button) {
                    button.disabled = true;
                    button.classList.add("cursor-not-allowed", "opacity-50");
                });

            if (withdrawSubmit) {
                withdrawSubmit.disabled = true;
                withdrawSubmit.classList.add(
                    "cursor-not-allowed",
                    "opacity-50",
                );
            }

            showWithdrawError(
                "Saldo tersedia belum mencukupi minimum pencairan Rp10.000.",
            );
        }

        // ======================================
        // NOMINAL CEPAT
        // ======================================

        document
            .querySelectorAll("[data-withdraw-amount]")
            .forEach(function (button) {
                button.addEventListener("click", function () {
                    const amount = Number(button.dataset.withdrawAmount);

                    if (saldoTidakCukup()) {
                        showWithdrawError(
                            "Saldo tersedia belum mencukupi minimum pencairan.",
                        );
                        return;
                    }

                    if (amount > maximumWithdraw) {
                        showWithdrawError(
                            "Saldo tidak mencukupi untuk nominal tersebut.",
                        );
                        return;
                    }

                    withdrawAmount.value = amount;
                    clearWithdrawError();

                    withdrawAmount.focus();
                });
            });

        // ======================================
        // NOMINAL MAKSIMAL
        // ======================================

        if (withdrawMaxButton) {
            withdrawMaxButton.addEventListener("click", function () {
                if (saldoTidakCukup()) {
                    showWithdrawError(
                        "Saldo tersedia belum mencukupi minimum pencairan Rp10.000.",
                    );
                    return;
                }

                withdrawAmount.value = maximumWithdraw;
                clearWithdrawError();

                withdrawAmount.focus();
            });
        }

        // ======================================
        // INPUT NOMINAL
        // ======================================

        withdrawAmount.addEventListener("input", function () {
            clearWithdrawError();

            if (saldoTidakCukup()) {
                showWithdrawError(
                    "Saldo tersedia belum mencukupi minimum pencairan.",
                );
                return;
            }

            const value = Number(withdrawAmount.value);

            if (withdrawAmount.value && value > maximumWithdraw) {
                showWithdrawError("Nominal melebihi saldo tersedia.");
            }
        });

        // ======================================
        // SUBMIT FORM
        // ======================================

        withdrawForm.addEventListener("submit", function (event) {
            if (saldoTidakCukup()) {
                event.preventDefault();

                showWithdrawError(
                    "Pengajuan tidak dapat dilakukan karena saldo tersedia kurang dari Rp10.000.",
                );

                return;
            }

            if (!rekeningWithdraw || !rekeningWithdraw.value) {
                event.preventDefault();

                if (rekeningWithdraw) {
                    rekeningWithdraw.focus();
                }

                return;
            }

            if (!validateWithdrawAmount()) {
                event.preventDefault();
                withdrawAmount.focus();

                return;
            }

            if (withdrawSubmit) {
                withdrawSubmit.disabled = true;

                withdrawSubmit.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Mengirim Pengajuan...';
            }
        });
    }
});

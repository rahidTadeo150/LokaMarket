
document.addEventListener("DOMContentLoaded", function () {
    // ==========================================
    // MODAL REKENING DAN PENARIKAN SALDO
    // ==========================================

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

    // ==========================================
    // FORM TAMBAH REKENING BANK / E-WALLET
    // ==========================================

    const rekeningForm = document.getElementById("rekeningForm");

    if (rekeningForm) {
        const metodeInputs = rekeningForm.querySelectorAll(
            'input[name="metode"]'
        );

        const bankFields = document.getElementById("bankFields");
        const ewalletFields = document.getElementById("ewalletFields");

        const bankProvider = document.getElementById("bankProvider");
        const ewalletProvider = document.getElementById("ewalletProvider");

        const ownerLabel = document.getElementById("ownerLabel");
        const numberLabel = document.getElementById("numberLabel");
        const numberHelp = document.getElementById("numberHelp");

        const numberIcon = document.getElementById("numberIcon");
        const numberIconWrapper = document.getElementById("numberIconWrapper");
        const numberPrefix = document.getElementById("numberPrefix");

        const numberInput = document.getElementById("nomor_rekening");

        let isEwallet = false;

        // Bersihkan nomor HP E-Wallet.
        // Contoh:
        // 081234567890  -> 81234567890
        // +6281234567890 -> 81234567890
        // 6281234567890 -> 81234567890

        function bersihkanNomorEwallet(value) {
            let nomor = String(value).replace(/\D/g, "");

            if (nomor.startsWith("62") && nomor.length >= 11) {
                nomor = nomor.substring(2);
            }

            nomor = nomor.replace(/^0+/, "");

            return nomor;
        }

        function updateRekeningForm() {
            const selected = rekeningForm.querySelector(
                'input[name="metode"]:checked'
            );

            const metode = selected ? selected.value : "bank";

            isEwallet = metode === "ewallet";

            if (bankFields) {
                bankFields.classList.toggle("hidden", isEwallet);
            }

            if (ewalletFields) {
                ewalletFields.classList.toggle("hidden", !isEwallet);
            }

            if (bankProvider) {
                bankProvider.disabled = isEwallet;
                bankProvider.required = !isEwallet;
            }

            if (ewalletProvider) {
                ewalletProvider.disabled = !isEwallet;
                ewalletProvider.required = isEwallet;
            }

            if (isEwallet) {
                if (ownerLabel) {
                    ownerLabel.textContent = "Nama pemilik akun";
                }

                if (numberLabel) {
                    numberLabel.textContent = "Nomor HP E-Wallet";
                }

                if (numberHelp) {
                    numberHelp.textContent =
                        "Masukkan nomor HP tanpa angka 0 di depan. Contoh: 81234567890. Kode negara +62 sudah tersedia.";
                }

                if (numberInput) {
                    numberInput.placeholder = "81234567890";
                    numberInput.inputMode = "numeric";
                    numberInput.maxLength = 13;

                    numberInput.value = bersihkanNomorEwallet(
                        numberInput.value
                    );

                    numberInput.classList.remove(
                        "pl-11",
                        "border-orange-100"
                    );

                    numberInput.classList.add(
                        "pl-16",
                        "border-blue-100"
                    );
                }

                if (numberIconWrapper) {
                    numberIconWrapper.classList.add("hidden");
                }

                if (numberPrefix) {
                    numberPrefix.classList.remove("hidden");
                    numberPrefix.classList.add("flex");
                }

                if (numberIcon) {
                    numberIcon.className =
                        "fa-solid fa-mobile-screen-button";
                }
            } else {
                if (ownerLabel) {
                    ownerLabel.textContent = "Nama pemilik rekening";
                }

                if (numberLabel) {
                    numberLabel.textContent = "Nomor rekening";
                }

                if (numberHelp) {
                    numberHelp.textContent =
                        "Pastikan nomor rekening benar dan masih aktif.";
                }

                if (numberInput) {
                    numberInput.placeholder = "Masukkan nomor rekening";
                    numberInput.inputMode = "numeric";
                    numberInput.maxLength = 50;

                    numberInput.classList.remove(
                        "pl-16",
                        "border-blue-100"
                    );

                    numberInput.classList.add(
                        "pl-11",
                        "border-orange-100"
                    );
                }

                if (numberIconWrapper) {
                    numberIconWrapper.classList.remove("hidden");
                }

                if (numberPrefix) {
                    numberPrefix.classList.add("hidden");
                    numberPrefix.classList.remove("flex");
                }

                if (numberIcon) {
                    numberIcon.className =
                        "fa-solid fa-building-columns";
                }
            }
        }

        // Perubahan metode pembayaran.

        metodeInputs.forEach(function (input) {
            input.addEventListener("change", updateRekeningForm);
        });

        // Otomatis menghapus angka 0 di awal nomor E-Wallet.

        if (numberInput) {
            numberInput.addEventListener("input", function () {
                if (!isEwallet) return;

                const posisiKursor = this.selectionStart;
                const nomorBersih = bersihkanNomorEwallet(this.value);

                this.value = nomorBersih;

                if (posisiKursor !== null) {
                    const posisiBaru = Math.min(
                        posisiKursor,
                        nomorBersih.length
                    );

                    this.setSelectionRange(posisiBaru, posisiBaru);
                }
            });

            // Normalisasi nomor sebelum dikirim ke server.
            // Format 81234567890 menjadi 081234567890.

            rekeningForm.addEventListener("submit", function () {
                if (!isEwallet) return;

                const nomor = bersihkanNomorEwallet(
                    numberInput.value
                );

                numberInput.value = nomor ? "0" + nomor : "";
            });
        }

        updateRekeningForm();
    }

    // ==========================================
    // VALIDASI MODAL BERDASARKAN ERROR
    // ==========================================

    const validation = document.getElementById(
        "saldo-modal-validation"
    );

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

        const maximumWithdraw = Math.max(
            0,
            Number(withdrawAmount.max) || 0
        );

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

            // Saldo tersedia tidak mencapai minimum.

            if (saldoTidakCukup()) {
                showWithdrawError(
                    "Saldo tersedia belum mencukupi minimum pencairan Rp10.000."
                );

                return false;
            }

            // Nominal kosong.

            if (!withdrawAmount.value || !Number.isFinite(value)) {
                showWithdrawError(
                    "Masukkan nominal pencairan terlebih dahulu."
                );

                return false;
            }

            // Kurang dari minimum.

            if (value < minimumWithdraw) {
                showWithdrawError(
                    "Minimum pencairan adalah Rp10.000."
                );

                return false;
            }

            // Melebihi saldo.

            if (value > maximumWithdraw) {
                showWithdrawError(
                    "Saldo tersedia tidak mencukupi untuk nominal pencairan tersebut. Saldo maksimal Rp" +
                    new Intl.NumberFormat("id-ID").format(maximumWithdraw) +
                    "."
                );

                return false;
            }

            // Harus bilangan bulat.

            if (!Number.isInteger(value)) {
                showWithdrawError(
                    "Nominal pencairan harus berupa bilangan bulat."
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
                    "opacity-50"
                );
            }

            document
                .querySelectorAll("[data-withdraw-amount]")
                .forEach(function (button) {
                    button.disabled = true;

                    button.classList.add(
                        "cursor-not-allowed",
                        "opacity-50"
                    );
                });

            if (withdrawSubmit) {
                withdrawSubmit.disabled = true;

                withdrawSubmit.classList.add(
                    "cursor-not-allowed",
                    "opacity-50"
                );
            }

            showWithdrawError(
                "Saldo tersedia belum mencukupi minimum pencairan Rp10.000."
            );
        }

        // ======================================
        // NOMINAL CEPAT
        // ======================================

        document
            .querySelectorAll("[data-withdraw-amount]")
            .forEach(function (button) {
                button.addEventListener("click", function () {
                    const amount = Number(
                        button.dataset.withdrawAmount
                    );

                    if (saldoTidakCukup()) {
                        showWithdrawError(
                            "Saldo tersedia belum mencukupi minimum pencairan."
                        );

                        return;
                    }

                    if (amount > maximumWithdraw) {
                        showWithdrawError(
                            "Saldo tidak mencukupi untuk nominal tersebut."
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
                        "Saldo tersedia belum mencukupi minimum pencairan Rp10.000."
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
                    "Saldo tersedia belum mencukupi minimum pencairan."
                );

                return;
            }

            const value = Number(withdrawAmount.value);

            if (withdrawAmount.value && value > maximumWithdraw) {
                showWithdrawError(
                    "Nominal melebihi saldo tersedia."
                );
            }
        });

        // ======================================
        // SUBMIT FORM PENARIKAN
        // ======================================

        withdrawForm.addEventListener("submit", function (event) {
            if (saldoTidakCukup()) {
                event.preventDefault();

                showWithdrawError(
                    "Pengajuan tidak dapat dilakukan karena saldo tersedia kurang dari Rp10.000."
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

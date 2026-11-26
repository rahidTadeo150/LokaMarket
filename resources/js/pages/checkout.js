document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("checkoutForm");
    const button = document.getElementById("checkoutButton");

    if (!form || !button) return;

    const addressModal = document.getElementById("addressAlertModal");
    const addressContent = document.getElementById("addressAlertContent");
    const closeAddressButton = document.getElementById("closeAddressAlert");

    const shippingOptions = document.getElementById("shippingOptions");
    const shippingLoading = document.getElementById("shippingLoading");
    const shippingError = document.getElementById("shippingError");
    const shippingErrorMessage = document.getElementById(
        "shippingErrorMessage",
    );
    const retryShippingButton = document.getElementById("retryShipping");

    const shippingSource = document.getElementById("shippingSource");
    const shippingSourceText = document.getElementById("shippingSourceText");

    const shippingTotalElement = document.getElementById("checkoutOngkir");
    const subtotalElement = document.getElementById("checkoutSubtotal");
    const totalElement = document.getElementById("checkoutTotal");

    const paymentRadios = form.querySelectorAll(".payment-radio");
    const bankOptions = document.getElementById("bankOptions");
    const bankRadios = form.querySelectorAll(".bank-radio");

    const addressId = form.dataset.addressId;
    const hasAddress = form.dataset.hasAddress === "true";

    const shippingUrl = form.dataset.shippingUrl;
    const paymentUrl = form.dataset.paymentUrl;

    const csrfToken =
        form.querySelector('input[name="_token"]')?.value ||
        document.querySelector('meta[name="csrf-token"]')?.content ||
        "";

    let shippingLoaded = false;
    let isSubmitting = false;
    let totalShippingGroups = 0;

    const selectedShipping = {};

    function formatRupiah(value) {
        return "Rp" + Number(value || 0).toLocaleString("id-ID");
    }

    function escapeHtml(value) {
        return String(value ?? "").replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;",
            }[char];
        });
    }

    function showError(message) {
        alert(message || "Terjadi kesalahan. Silakan coba kembali.");
    }

    function getErrorMessage(data) {
        if (data?.errors) {
            const firstError = Object.values(data.errors).flat().find(Boolean);

            if (firstError) return firstError;
        }

        return data?.message || "Terjadi kesalahan saat memproses pesanan.";
    }

    async function readJsonResponse(response) {
        const responseText = await response.text();

        if (!responseText) {
            throw new Error("Server tidak memberikan respons.");
        }

        try {
            return JSON.parse(responseText);
        } catch {
            console.error("Respons server bukan JSON:", responseText);

            throw new Error(
                "Respons server tidak valid. Periksa error Laravel dan konfigurasi controller.",
            );
        }
    }

    function openAddressModal() {
        if (!addressModal || !addressContent) {
            showError("Silakan tambahkan alamat pengiriman terlebih dahulu.");
            return;
        }

        addressModal.classList.remove("hidden");
        addressModal.classList.add("flex");

        requestAnimationFrame(function () {
            addressContent.classList.remove("scale-95", "opacity-0");
            addressContent.classList.add("scale-100", "opacity-100");
        });
    }

    function closeAddressModal() {
        if (!addressModal || !addressContent) return;

        addressContent.classList.remove("scale-100", "opacity-100");
        addressContent.classList.add("scale-95", "opacity-0");

        setTimeout(function () {
            addressModal.classList.add("hidden");
            addressModal.classList.remove("flex");
        }, 200);
    }

    closeAddressButton?.addEventListener("click", closeAddressModal);

    addressModal?.addEventListener("click", function (event) {
        if (event.target === addressModal) {
            closeAddressModal();
        }
    });

    function showShippingError(message) {
        if (shippingErrorMessage) {
            shippingErrorMessage.textContent =
                message || "Terjadi kesalahan ketika menghitung ongkos kirim.";
        }

        shippingError?.classList.remove("hidden");
    }

    function hideShippingError() {
        shippingError?.classList.add("hidden");

        if (shippingErrorMessage) {
            shippingErrorMessage.textContent = "";
        }
    }

    function setShippingLoading(loading) {
        if (!shippingLoading) return;

        shippingLoading.classList.toggle("hidden", !loading);
        shippingLoading.classList.toggle("flex", loading);
    }

    function hasSelectedAllShipping() {
        if (!shippingLoaded || totalShippingGroups === 0) {
            return false;
        }

        return Object.keys(selectedShipping).length === totalShippingGroups;
    }

    function updateCheckoutButton() {
        button.disabled =
            !hasAddress ||
            !shippingLoaded ||
            !hasSelectedAllShipping() ||
            isSubmitting;
    }

    function setSubmitting(submitting) {
        isSubmitting = submitting;

        if (submitting) {
            button.disabled = true;

            button.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin text-xs"></i>
                Memproses Pesanan...
            `;
        } else {
            button.innerHTML = `
                <i class="fa-solid fa-lock text-xs"></i>
                Buat Pesanan
            `;

            updateCheckoutButton();
        }
    }

    function updatePaymentOptions() {
        const selectedPayment = form.querySelector(
            'input[name="payment_method"]:checked',
        );

        const isBankTransfer = selectedPayment?.value === "bank_transfer";

        bankOptions?.classList.toggle("hidden", !isBankTransfer);

        bankRadios.forEach(function (radio) {
            radio.disabled = !isBankTransfer;
            radio.required = isBankTransfer;
        });

        if (isBankTransfer) {
            const selectedBank = form.querySelector(
                'input[name="bank_code"]:checked',
            );

            if (!selectedBank || selectedBank.disabled) {
                const defaultBank = form.querySelector(
                    'input[name="bank_code"][value="bca_va"]',
                );

                if (defaultBank) {
                    defaultBank.checked = true;
                }
            }
        }
    }

    paymentRadios.forEach(function (radio) {
        radio.addEventListener("change", updatePaymentOptions);
    });

    bankRadios.forEach(function (radio) {
        radio.addEventListener("change", function () {
            bankRadios.forEach(function (item) {
                const label = item.closest(".bank-option");

                if (!label) return;

                const check = label.querySelector(".bank-check");
                const icon = check?.querySelector("i");

                label.classList.toggle("border-orange-400", item.checked);
                label.classList.toggle("bg-orange-50", item.checked);

                if (check) {
                    check.classList.toggle("border-orange-500", item.checked);
                    check.classList.toggle("bg-orange-500", item.checked);
                }

                icon?.classList.toggle("scale-0", !item.checked);
                icon?.classList.toggle("scale-100", item.checked);
            });
        });
    });

    updatePaymentOptions();

    function updateShippingTotal() {
        const totalOngkir = Object.values(selectedShipping).reduce(function (
            total,
            item,
        ) {
            return total + Number(item.cost || 0);
        }, 0);

        const subtotal = Number(subtotalElement?.dataset.value || 0);
        const totalPembayaran = subtotal + totalOngkir;

        if (shippingTotalElement) {
            shippingTotalElement.textContent = formatRupiah(totalOngkir);
            shippingTotalElement.dataset.value = totalOngkir;
        }

        if (totalElement) {
            totalElement.textContent = formatRupiah(totalPembayaran);
        }

        updateCheckoutButton();
    }

    function updateShippingSource(source) {
        if (!shippingSource || !shippingSourceText) return;

        if (!source) {
            shippingSource.classList.add("hidden");
            return;
        }

        const messages = {
            database: "Tarif pengiriman menggunakan data cache LokaMarket.",
            api: "Tarif pengiriman diperoleh dari layanan RajaOngkir.",
            fallback:
                "Tarif pengiriman menggunakan perhitungan alternatif LokaMarket.",
        };

        shippingSourceText.textContent =
            messages[source] || "Tarif pengiriman berhasil dimuat.";

        shippingSource.classList.remove("hidden");
        shippingSource.classList.add("flex");
    }

    function renderShippingOptions(stores) {
        if (!shippingOptions) return;

        shippingOptions.innerHTML = "";

        Object.keys(selectedShipping).forEach(function (key) {
            delete selectedShipping[key];
        });

        totalShippingGroups = 0;
        shippingLoaded = false;

        if (!Array.isArray(stores) || stores.length === 0) {
            shippingOptions.innerHTML = `
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                    Tidak ada toko yang dapat diproses untuk pengiriman.
                </div>
            `;

            updateShippingTotal();
            return;
        }

        const invalidStore = stores.find(function (store) {
            return (
                !store.toko_id ||
                !Array.isArray(store.rates) ||
                store.rates.length === 0
            );
        });

        if (invalidStore) {
            shippingOptions.innerHTML = `
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                    Tidak tersedia layanan pengiriman untuk salah satu toko.
                    Silakan coba kembali beberapa saat lagi.
                </div>
            `;

            updateShippingTotal();
            return;
        }

        stores.forEach(function (store) {
            const tokoId = String(store.toko_id);

            totalShippingGroups++;

            let html = `
                <div
                    class="rounded-2xl border border-[#F1DCC8] bg-[#FFFCF9] p-4"
                    data-store-shipping="${escapeHtml(tokoId)}">

                    <div class="mb-4">
                        <div class="flex items-center gap-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                                <i class="fa-solid fa-store"></i>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-[#3B2115]">
                                    ${escapeHtml(store.nama_toko || "Toko")}
                                </p>

                                <p class="mt-1 text-xs text-[#A58C7D]">
                                    Berat: ${Number(store.berat_gram || 0).toLocaleString("id-ID")} gram
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
            `;

            store.rates.forEach(function (rate) {
                const rateId = String(rate.id);

                const courierName =
                    rate.courier_name || rate.courier || "Ekspedisi";

                const service = rate.service || "";
                const description = rate.description || "";
                const cost = Number(rate.cost || 0);
                const etd = rate.etd || "-";

                html += `
                    <label class="shipping-rate-option flex cursor-pointer items-start gap-3 rounded-xl border border-[#F1DCC8] bg-white p-3 transition hover:border-orange-300">

                        <input
                            type="radio"
                            class="shipping-radio mt-1 accent-orange-600"
                            name="pengiriman[${escapeHtml(tokoId)}][tarif_id]"
                            value="${escapeHtml(rateId)}"
                            data-toko="${escapeHtml(tokoId)}"
                            data-cost="${cost}"
                            required
                        >

                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-sm font-bold text-[#3B2115]">
                                    ${escapeHtml(courierName)}
                                    ${escapeHtml(service)}
                                </span>

                                <span class="text-sm font-extrabold text-[#C1440E]">
                                    ${formatRupiah(cost)}
                                </span>
                            </span>

                            <span class="mt-1 block text-xs text-[#8B7466]">
                                ${escapeHtml(description)}
                            </span>

                            <span class="mt-1 block text-[11px] text-[#A58C7D]">
                                Estimasi: ${escapeHtml(etd)}
                            </span>
                        </span>
                    </label>
                `;
            });

            html += `
                    </div>
                </div>
            `;

            shippingOptions.insertAdjacentHTML("beforeend", html);
        });

        shippingLoaded = totalShippingGroups > 0;

        shippingOptions
            .querySelectorAll(".shipping-radio")
            .forEach(function (radio) {
                radio.addEventListener("change", function () {
                    const tokoId = String(this.dataset.toko);

                    selectedShipping[tokoId] = {
                        id: this.value,
                        cost: Number(this.dataset.cost || 0),
                    };

                    const card = this.closest("[data-store-shipping]");

                    card?.querySelectorAll(".shipping-rate-option").forEach(
                        function (label) {
                            label.classList.remove(
                                "border-orange-400",
                                "bg-orange-50",
                            );
                        },
                    );

                    this.closest(".shipping-rate-option")?.classList.add(
                        "border-orange-400",
                        "bg-orange-50",
                    );

                    updateShippingTotal();
                });
            });

        updateShippingTotal();
    }

    async function loadShippingRates() {
        if (!addressId || !shippingUrl) {
            showShippingError(
                "Alamat atau URL perhitungan ongkir belum tersedia.",
            );
            return;
        }

        setShippingLoading(true);
        hideShippingError();

        shippingLoaded = false;
        totalShippingGroups = 0;

        Object.keys(selectedShipping).forEach(function (key) {
            delete selectedShipping[key];
        });

        shippingOptions.innerHTML = `
            <div class="rounded-xl border border-dashed border-[#E9D7C9] bg-[#FFFCF9] p-5 text-center">
                <i class="fa-solid fa-spinner fa-spin text-xl text-orange-500"></i>

                <p class="mt-3 text-sm text-[#72594B]">
                    Memuat pilihan ekspedisi...
                </p>
            </div>
        `;

        updateShippingTotal();
        shippingSource?.classList.add("hidden");

        try {
            const response = await fetch(shippingUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({
                    alamat_id: Number(addressId),
                }),
            });

            const data = await readJsonResponse(response);

            if (!response.ok || data.success !== true) {
                throw new Error(getErrorMessage(data));
            }

            renderShippingOptions(data.stores || []);
            updateShippingSource(data.source);

            if (data.stores?.length > 0 && shippingLoaded) {
                hideShippingError();
            } else {
                showShippingError(
                    "Tarif pengiriman tidak ditemukan untuk produk yang dipilih.",
                );
            }
        } catch (error) {
            console.error("Perhitungan ongkir gagal:", error);

            shippingLoaded = false;
            totalShippingGroups = 0;

            shippingOptions.innerHTML = `
                <div class="rounded-xl border border-dashed border-[#E9D7C9] bg-[#FFFCF9] p-5 text-center">
                    <i class="fa-solid fa-triangle-exclamation text-xl text-red-400"></i>

                    <p class="mt-3 text-sm font-semibold text-[#3B2115]">
                        Gagal memuat pilihan ekspedisi
                    </p>

                    <p class="mt-1 text-xs text-[#A58C7D]">
                        Silakan coba hitung ulang ongkos kirim.
                    </p>
                </div>
            `;

            showShippingError(error.message);
            updateShippingTotal();
        } finally {
            setShippingLoading(false);
        }
    }

    retryShippingButton?.addEventListener("click", function () {
        loadShippingRates();
    });

    function validateCheckout() {
        if (!hasAddress || !addressId) {
            openAddressModal();
            return false;
        }

        if (!shippingLoaded) {
            showError("Pilihan pengiriman belum berhasil dimuat.");
            return false;
        }

        if (!hasSelectedAllShipping()) {
            showError(
                "Silakan pilih satu layanan pengiriman untuk setiap toko.",
            );
            return false;
        }

        const selectedPayment = form.querySelector(
            'input[name="payment_method"]:checked',
        );

        if (!selectedPayment) {
            showError("Silakan pilih metode pembayaran.");
            return false;
        }

        if (selectedPayment.value === "bank_transfer") {
            const selectedBank = form.querySelector(
                'input[name="bank_code"]:checked',
            );

            if (!selectedBank || selectedBank.disabled) {
                showError("Silakan pilih bank untuk pembayaran.");
                return false;
            }
        }

        const shippingInputs = shippingOptions.querySelectorAll(
            ".shipping-radio:checked",
        );

        if (shippingInputs.length !== totalShippingGroups) {
            showError("Pilihan pengiriman setiap toko belum lengkap.");
            return false;
        }

        if (!paymentUrl) {
            showError("URL pembayaran tidak ditemukan.");
            return false;
        }

        return true;
    }

    function openMidtransPayment(snapToken, statusUrl) {
        if (!snapToken) {
            throw new Error("Snap Token tidak ditemukan.");
        }

        if (!statusUrl) {
            throw new Error("URL status pesanan tidak ditemukan.");
        }

        if (!window.snap || typeof window.snap.pay !== "function") {
            throw new Error(
                "Midtrans Snap belum berhasil dimuat. Silakan muat ulang halaman.",
            );
        }

        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                console.log("Pembayaran berhasil:", result);
                window.location.href = statusUrl;
            },

            onPending: function (result) {
                console.log("Pembayaran menunggu:", result);
                window.location.href = statusUrl;
            },

            onError: function (result) {
                console.error("Pembayaran gagal:", result);

                setSubmitting(false);

                showError(
                    "Pembayaran mengalami kendala. Silakan coba kembali.",
                );
            },

            onClose: function () {
                console.log("Popup pembayaran ditutup.");
                setSubmitting(false);
            },
        });
    }

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        if (isSubmitting) return;

        if (!validateCheckout()) return;

        if (!form.reportValidity()) return;

        setSubmitting(true);

        try {
            const formData = new FormData(form);

            /*
             * Kirim alamat yang sama dengan alamat yang dipakai menghitung ongkir.
             */
            formData.set("alamat_id", String(addressId));

            /*
             * Kirim tarif untuk masing-masing toko.
             */
            Object.entries(selectedShipping).forEach(function ([tokoId, item]) {
                formData.set(
                    `pengiriman[${tokoId}][tarif_id]`,
                    String(item.id),
                );
            });

            const response = await fetch(paymentUrl, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: formData,
            });

            const data = await readJsonResponse(response);

            if (!response.ok || data.success !== true) {
                throw new Error(getErrorMessage(data));
            }

            if (!data.snap_token) {
                throw new Error(
                    data.message || "Snap Token tidak diterima dari server.",
                );
            }

            const statusUrl = data.status_url || data.redirect_url;

            if (!statusUrl) {
                throw new Error("Server tidak mengirimkan URL status pesanan.");
            }

            openMidtransPayment(data.snap_token, statusUrl);
        } catch (error) {
            console.error("Checkout gagal:", error);

            setSubmitting(false);
            showError(error.message);
        }
    });

    if (hasAddress) {
        loadShippingRates();
    } else {
        updateCheckoutButton();
    }
});

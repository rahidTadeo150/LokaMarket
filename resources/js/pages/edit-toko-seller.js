document.addEventListener("DOMContentLoaded", function () {
    const profileForm = document.getElementById("form-edit-profil");
    const submitBtn = document.getElementById("submitBtn");

    if (!profileForm || !submitBtn) return;

    const fotoInput = document.getElementById("foto_profil");
    const previewFoto = document.getElementById("previewFotoToko");
    const placeholderFoto = document.getElementById("placeholderFotoToko");
    const previewSidebar = document.getElementById("previewFotoSidebar");
    const iconSidebar = document.getElementById("iconFotoSidebar");
    const namaFileFoto = document.getElementById("namaFileFoto");

    const namaInput = document.getElementById("nama_toko");
    const deskripsiInput = document.getElementById("deskripsi");
    const alamatInput = document.getElementById("alamat");
    const teleponInput = document.getElementById("no_telepon");

    const inputProvinsi = document.getElementById("provinsi");
    const inputKota = document.getElementById("kota");
    const inputKecamatan = document.getElementById("kecamatan");
    const inputRajaongkirLokasi = document.getElementById(
        "rajaongkir_lokasi_id",
    );
    const inputKodePos = document.getElementById("kode_pos");

    const dropdownAlamat = profileForm.querySelector(".dropdown-alamat");

    const jumlahDeskripsi = document.getElementById("jumlahDeskripsi");

    const previewNama = document.getElementById("previewNamaToko");
    const previewSlug = document.getElementById("previewSlugToko");
    const previewDeskripsi = document.getElementById("previewDeskripsiToko");
    const previewAlamat = document.getElementById("previewAlamatToko");
    const previewTelepon = document.getElementById("previewTeleponToko");

    const btnGantiTelepon = document.getElementById("btnGantiTelepon");
    const btnBatalTelepon = document.getElementById("btnBatalGantiTelepon");
    const btnSimpanTelepon = document.getElementById("btnSimpanTelepon");
    const formGantiTelepon = document.getElementById("formGantiTelepon");
    const teleponSaatIni = document.getElementById("teleponSaatIni");
    const teksTeleponSaatIni = document.getElementById("teksTeleponSaatIni");

    const nomorTeleponAwal = String(teleponInput?.value ?? "");

    // =====================================================
    // NILAI AWAL FORM
    // =====================================================

    function getInitialLocationValue(datasetKey, input) {
        const value = dropdownAlamat?.dataset?.[datasetKey];

        if (value !== undefined && value !== null && value !== "") {
            return String(value).trim();
        }

        return String(input?.value ?? "").trim();
    }

    const initialValues = {
        nama_toko: String(namaInput?.value ?? "").trim(),
        deskripsi: String(deskripsiInput?.value ?? "").trim(),
        no_telepon: String(teleponInput?.value ?? "").trim(),
        alamat: String(alamatInput?.value ?? "").trim(),

        provinsi: getInitialLocationValue("selectedProvinsi", inputProvinsi),

        kota: getInitialLocationValue("selectedKota", inputKota),

        kecamatan: getInitialLocationValue("selectedKecamatan", inputKecamatan),

        rajaongkir_lokasi_id: getInitialLocationValue(
            "selectedRajaongkirLokasi",
            inputRajaongkirLokasi,
        ),

        kode_pos: String(inputKodePos?.value ?? "").trim(),
    };

    // Menandai lokasi yang benar-benar diubah pengguna.
    const locationTouched = {
        provinsi: false,
        kota: false,
        kecamatan: false,
        rajaongkir_lokasi_id: false,
    };

    // =====================================================
    // MENGAMBIL NILAI FORM
    // =====================================================

    function getLocationValue(key, input) {
        const currentValue = String(input?.value ?? "").trim();

        // Dropdown belum selesai dimuat.
        // Gunakan nilai awal selama belum diubah pengguna.
        if (!locationTouched[key] && currentValue === "") {
            return initialValues[key] ?? "";
        }

        return currentValue;
    }

    function getCurrentValues() {
        return {
            nama_toko: String(namaInput?.value ?? "").trim(),
            deskripsi: String(deskripsiInput?.value ?? "").trim(),
            no_telepon: String(teleponInput?.value ?? "").trim(),
            alamat: String(alamatInput?.value ?? "").trim(),

            provinsi: getLocationValue("provinsi", inputProvinsi),

            kota: getLocationValue("kota", inputKota),

            kecamatan: getLocationValue("kecamatan", inputKecamatan),

            rajaongkir_lokasi_id: getLocationValue(
                "rajaongkir_lokasi_id",
                inputRajaongkirLokasi,
            ),

            kode_pos: String(inputKodePos?.value ?? "").trim(),
        };
    }

    // =====================================================
    // DETEKSI PERUBAHAN DATA
    // =====================================================

    function hasChanges() {
        const currentValues = getCurrentValues();

        const dataChanged = Object.keys(initialValues).some(function (key) {
            return (
                String(currentValues[key] ?? "").trim() !==
                String(initialValues[key] ?? "").trim()
            );
        });

        const fotoChanged = !!fotoInput?.files?.length;

        return dataChanged || fotoChanged;
    }

    // =====================================================
    // ERROR VALIDATION
    // =====================================================

    function showError(field, message) {
        if (!field?.input) return;

        field.borderField?.classList.remove("border-green-400");
        field.borderField?.classList.add("border-red-400");

        if (field.error) {
            field.error.textContent = message;
            field.error.classList.remove("hidden");
        }
    }

    function clearError(field) {
        if (!field?.input) return;

        field.borderField?.classList.remove(
            "border-red-400",
            "border-green-400",
        );

        if (field.error) {
            field.error.textContent = "";
            field.error.classList.add("hidden");
        }
    }

    // =====================================================
    // VALIDASI FOTO
    // =====================================================

    const fotoField = {
        input: fotoInput,
        borderField: fotoInput,
        error: document.getElementById("foto-profil-error"),

        validate: function () {
            const file = fotoInput?.files?.[0];

            if (!file) return "";

            if (!["image/jpeg", "image/png"].includes(file.type)) {
                return "Foto harus berformat JPG, JPEG, atau PNG.";
            }

            if (file.size > 2 * 1024 * 1024) {
                return "Ukuran foto maksimal 2 MB.";
            }

            return "";
        },
    };

    function validateFoto() {
        if (!fotoInput?.files?.length) {
            clearError(fotoField);
            return true;
        }

        const message = fotoField.validate();

        if (message) {
            showError(fotoField, message);
            return false;
        }

        clearError(fotoField);
        return true;
    }

    // =====================================================
    // VALIDASI LOKASI
    // =====================================================

    function validateLocation(fieldName, value, initialValue) {
        if (value) return "";

        // Data lokasi awal masih berlaku jika belum diubah.
        if (!locationTouched[fieldName] && initialValue) {
            return "";
        }

        const messages = {
            provinsi: "Provinsi wajib dipilih.",
            kota: "Kota atau kabupaten wajib dipilih.",
            kecamatan: "Kecamatan wajib dipilih.",
            rajaongkir_lokasi_id: "Desa atau kelurahan wajib dipilih.",
        };

        return messages[fieldName] || "Lokasi wajib dipilih.";
    }

    // =====================================================
    // KONFIGURASI VALIDASI FORM
    // =====================================================

    const inputForm = {
        nama_toko: {
            input: namaInput,
            borderField: namaInput,
            error: document.getElementById("nama-toko-error"),

            validate: function (value) {
                if (!value) return "Nama toko wajib diisi.";
                if (value.length < 3) return "Nama toko minimal 3 karakter.";
                if (value.length > 100) {
                    return "Nama toko maksimal 100 karakter.";
                }

                return "";
            },
        },

        deskripsi: {
            input: deskripsiInput,
            borderField: deskripsiInput,
            error: document.getElementById("deskripsi-error"),

            validate: function (value) {
                if (!value) return "Deskripsi toko wajib diisi.";
                if (value.length < 10) {
                    return "Deskripsi toko minimal 10 karakter.";
                }
                if (value.length > 500) {
                    return "Deskripsi toko maksimal 500 karakter.";
                }

                return "";
            },
        },

        no_telepon: {
            input: teleponInput,
            borderField: teleponInput,
            error: document.getElementById("no-telepon-error"),

            validate: function (value) {
                if (!value) return "Nomor telepon wajib diisi.";

                const nomor = value.replace(/\D/g, "");

                if (nomor.length < 10) {
                    return "Nomor telepon minimal 10 digit.";
                }

                if (nomor.length > 15) {
                    return "Nomor telepon maksimal 15 digit.";
                }

                return "";
            },
        },

        provinsi: {
            input: inputProvinsi,
            borderField: inputProvinsi,
            error: document.getElementById("provinsi-error"),

            validate: function (value) {
                return validateLocation(
                    "provinsi",
                    value,
                    initialValues.provinsi,
                );
            },
        },

        kota: {
            input: inputKota,
            borderField: inputKota,
            error: document.getElementById("kota-error"),

            validate: function (value) {
                return validateLocation("kota", value, initialValues.kota);
            },
        },

        kecamatan: {
            input: inputKecamatan,
            borderField: inputKecamatan,
            error: document.getElementById("kecamatan-error"),

            validate: function (value) {
                return validateLocation(
                    "kecamatan",
                    value,
                    initialValues.kecamatan,
                );
            },
        },

        rajaongkir_lokasi: {
            input: inputRajaongkirLokasi,
            borderField: inputRajaongkirLokasi,
            error: document.getElementById("rajaongkir-lokasi-error"),

            validate: function (value) {
                return validateLocation(
                    "rajaongkir_lokasi_id",
                    value,
                    initialValues.rajaongkir_lokasi_id,
                );
            },
        },

        alamat: {
            input: alamatInput,
            borderField: alamatInput,
            error: document.getElementById("alamat-error"),

            validate: function (value) {
                if (!value) return "Alamat lengkap wajib diisi.";
                if (value.length < 10) {
                    return "Alamat lengkap minimal 10 karakter.";
                }
                if (value.length > 500) {
                    return "Alamat lengkap maksimal 500 karakter.";
                }

                return "";
            },
        },
    };

    // =====================================================
    // VALIDASI SATU FIELD
    // =====================================================

    function validateField(field) {
        if (!field?.input) return false;

        const value = String(field.input.value ?? "").trim();
        const message = field.validate(value);

        if (message) {
            showError(field, message);
            return false;
        }

        clearError(field);
        return true;
    }

    // =====================================================
    // VALIDASI SELURUH FORM DAN TOMBOL SIMPAN
    // =====================================================

    function validateForm() {
        const requiredFields = Object.values(inputForm);

        const fieldsExist = requiredFields.every(function (field) {
            return !!field.input;
        });

        const fieldsValid =
            fieldsExist &&
            requiredFields.every(function (field) {
                return validateField(field);
            });

        const fotoValid = validateFoto();
        const changed = hasChanges();

        const canSubmit = changed && fieldsValid && fotoValid;

        submitBtn.disabled = !canSubmit;

        submitBtn.classList.toggle("opacity-50", !canSubmit);

        submitBtn.classList.toggle("cursor-not-allowed", !canSubmit);

        return canSubmit;
    }

    // =====================================================
    // PREVIEW NAMA TOKO
    // =====================================================

    function updatePreviewNama() {
        if (previewNama && namaInput) {
            previewNama.textContent =
                namaInput.value.trim() || "Nama Toko Anda";
        }

        if (previewSlug && namaInput) {
            const slug = namaInput.value
                .trim()
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/[^a-z0-9\s-]/g, "")
                .replace(/\s+/g, "-")
                .replace(/-+/g, "-")
                .replace(/^-|-$/g, "");

            previewSlug.textContent = "/toko/" + (slug || "url-toko");
        }
    }

    // =====================================================
    // PREVIEW DESKRIPSI
    // =====================================================

    function updatePreviewDeskripsi() {
        if (previewDeskripsi && deskripsiInput) {
            previewDeskripsi.textContent =
                deskripsiInput.value.trim() ||
                "Deskripsi toko akan ditampilkan di sini.";
        }

        if (jumlahDeskripsi && deskripsiInput) {
            jumlahDeskripsi.textContent = deskripsiInput.value.length + "/500";
        }
    }

    // =====================================================
    // PREVIEW ALAMAT
    // =====================================================

    function updatePreviewAlamat() {
        if (!previewAlamat || !alamatInput) return;

        previewAlamat.textContent =
            alamatInput.value.trim() || "Alamat toko belum diisi";
    }

    // =====================================================
    // PREVIEW TELEPON
    // =====================================================

    function updatePreviewTelepon(value) {
        if (previewTelepon) {
            previewTelepon.textContent = value || "Nomor telepon belum diisi";
        }

        if (teksTeleponSaatIni) {
            teksTeleponSaatIni.textContent = value || "Belum ada nomor telepon";
        }
    }

    // =====================================================
    // EVENT LISTENER FIELD FORM
    // =====================================================

    Object.entries(inputForm).forEach(function ([key, field]) {
        if (!field.input) return;

        ["input", "change"].forEach(function (eventName) {
            field.input.addEventListener(eventName, function (event) {
                if (Object.hasOwn(locationTouched, key) && event.isTrusted) {
                    locationTouched[key] = true;

                    // Jika provinsi berubah, kota dan lokasi di bawahnya
                    // harus dipilih kembali.
                    if (key === "provinsi") {
                        locationTouched.kota = true;
                        locationTouched.kecamatan = true;
                        locationTouched.rajaongkir_lokasi_id = true;
                    }

                    // Jika kota berubah, kecamatan dan kelurahan
                    // harus dipilih kembali.
                    if (key === "kota") {
                        locationTouched.kecamatan = true;
                        locationTouched.rajaongkir_lokasi_id = true;
                    }

                    // Jika kecamatan berubah, kelurahan harus dipilih ulang.
                    if (key === "kecamatan") {
                        locationTouched.rajaongkir_lokasi_id = true;
                    }
                }

                validateField(field);
                validateForm();
            });
        });
    });

    // =====================================================
    // EVENT FOTO PROFIL
    // =====================================================

    if (fotoInput) {
        fotoInput.addEventListener("change", function () {
            const file = this.files?.[0];

            if (!file) {
                validateForm();
                return;
            }

            const message = fotoField.validate();

            if (message) {
                showError(fotoField, message);
                alert(message);

                this.value = "";

                validateForm();
                return;
            }

            clearError(fotoField);

            const reader = new FileReader();

            reader.onload = function (event) {
                const imageUrl = event.target.result;

                if (previewFoto) {
                    previewFoto.src = imageUrl;
                    previewFoto.classList.remove("hidden");
                }

                if (placeholderFoto) {
                    placeholderFoto.classList.add("hidden");
                }

                if (previewSidebar) {
                    previewSidebar.src = imageUrl;
                    previewSidebar.classList.remove("hidden");
                }

                if (iconSidebar) {
                    iconSidebar.classList.add("hidden");
                }

                if (namaFileFoto) {
                    namaFileFoto.textContent = file.name;
                }
            };

            reader.readAsDataURL(file);

            validateForm();
        });
    }

    // =====================================================
    // EVENT PREVIEW NAMA
    // =====================================================

    if (namaInput) {
        namaInput.addEventListener("input", function () {
            updatePreviewNama();
            validateForm();
        });

        updatePreviewNama();
    }

    // =====================================================
    // EVENT PREVIEW DESKRIPSI
    // =====================================================

    if (deskripsiInput) {
        deskripsiInput.addEventListener("input", function () {
            updatePreviewDeskripsi();
            validateForm();
        });

        updatePreviewDeskripsi();
    }

    // =====================================================
    // EVENT PREVIEW ALAMAT
    // =====================================================

    if (alamatInput) {
        alamatInput.addEventListener("input", function () {
            updatePreviewAlamat();
            validateForm();
        });

        updatePreviewAlamat();
    }

    // =====================================================
    // EVENT KODE POS
    // =====================================================

    if (inputKodePos) {
        inputKodePos.addEventListener("input", validateForm);
        inputKodePos.addEventListener("change", validateForm);
    }

    // =====================================================
    // FORM GANTI TELEPON
    // =====================================================

    function bukaFormTelepon() {
        formGantiTelepon?.classList.remove("hidden");
        teleponSaatIni?.classList.add("hidden");
        btnGantiTelepon?.classList.add("hidden");

        teleponInput?.focus();
    }

    function tutupFormTelepon() {
        formGantiTelepon?.classList.add("hidden");
        teleponSaatIni?.classList.remove("hidden");
        btnGantiTelepon?.classList.remove("hidden");
    }

    if (btnGantiTelepon) {
        btnGantiTelepon.addEventListener("click", bukaFormTelepon);
    }

    if (btnBatalTelepon) {
        btnBatalTelepon.addEventListener("click", function () {
            if (teleponInput) {
                teleponInput.value = nomorTeleponAwal;

                updatePreviewTelepon(nomorTeleponAwal);
                clearError(inputForm.no_telepon);

                validateForm();
            }

            tutupFormTelepon();
        });
    }

    if (btnSimpanTelepon) {
        btnSimpanTelepon.addEventListener("click", function () {
            const field = inputForm.no_telepon;

            if (!validateField(field)) {
                teleponInput?.focus();
                validateForm();
                return;
            }

            updatePreviewTelepon(teleponInput.value.trim());

            tutupFormTelepon();
            validateForm();
        });
    }

    // =====================================================
    // SUBMIT FORM
    // =====================================================

    profileForm.addEventListener("submit", function (event) {
        if (!validateForm()) {
            event.preventDefault();

            const firstInvalid = Object.values(inputForm).find(
                function (field) {
                    return (
                        field.input &&
                        field.error &&
                        !field.error.classList.contains("hidden")
                    );
                },
            );

            if (firstInvalid) {
                firstInvalid.input.focus();
            }
        }
    });

    // =====================================================
    // INISIALISASI
    // =====================================================

    updatePreviewNama();
    updatePreviewDeskripsi();
    updatePreviewAlamat();
    updatePreviewTelepon(nomorTeleponAwal);

    validateForm();
});

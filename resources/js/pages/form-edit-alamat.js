document.addEventListener("DOMContentLoaded", () => {
    const addressForm = document.getElementById("addressForm");
    const submitBtn = document.getElementById("submitBtn");

    if (!addressForm || !submitBtn) {
        return;
    }

    const getElement = (id) => document.getElementById(id);

    const provinsi = getElement("provinsi_id");
    const kota = getElement("kota_id");
    const kecamatan = getElement("kecamatan_id");
    const kelurahan = getElement("rajaongkir_lokasi_id");
    const kodePos = getElement("kode_pos");

    const inputForm = {
        label: {
            input: getElement("label"),
            error: getElement("label-error"),

            validate: (value) => {
                if (!value) {
                    return "Nama alamat tidak boleh kosong!";
                }

                if (value.length < 2) {
                    return "Nama alamat minimal 2 karakter!";
                }

                if (value.length > 50) {
                    return "Nama alamat maksimal 50 karakter!";
                }

                return "";
            },
        },

        nama_penerima: {
            input: getElement("nama_penerima"),
            error: getElement("nama-penerima-error"),

            validate: (value) => {
                if (!value) {
                    return "Nama penerima tidak boleh kosong!";
                }

                if (value.length < 3) {
                    return "Nama penerima minimal 3 karakter!";
                }

                if (value.length > 100) {
                    return "Nama penerima maksimal 100 karakter!";
                }

                if (!/^[a-zA-Z\s.'-]+$/.test(value)) {
                    return "Nama penerima hanya boleh berisi huruf!";
                }

                return "";
            },
        },

        no_telepon: {
            input: getElement("no_telepon"),
            error: getElement("no-telepon-error"),

            validate: (value) => {
                value = value.replace(/\D/g, "");
                value = value.replace(/^0+/, "");

                const input = getElement("no_telepon");

                if (input && input.value !== value) {
                    input.value = value;
                }

                if (!value) {
                    return "Nomor telepon tidak boleh kosong!";
                }

                if (!value.startsWith("8")) {
                    return "Nomor telepon harus diawali angka 8!";
                }

                if (value.length < 9) {
                    return "Nomor telepon minimal 9 digit!";
                }

                if (value.length > 14) {
                    return "Nomor telepon maksimal 14 digit!";
                }

                return "";
            },
        },

        kode_pos: {
            input: kodePos,
            error: getElement("kode-pos-error"),

            validate: (value) => {
                value = value.replace(/\D/g, "");
                value = value.substring(0, 5);

                if (kodePos && kodePos.value !== value) {
                    kodePos.value = value;
                }

                if (!value) {
                    return "Kode pos tidak boleh kosong!";
                }

                if (value.length !== 5) {
                    return "Kode pos harus terdiri dari 5 digit!";
                }

                return "";
            },
        },

        alamat_lengkap: {
            input: getElement("alamat_lengkap"),
            error: getElement("alamat-lengkap-error"),

            validate: (value) => {
                if (!value) {
                    return "Alamat lengkap tidak boleh kosong!";
                }

                if (value.length < 10) {
                    return "Alamat lengkap minimal 10 karakter!";
                }

                if (value.length > 500) {
                    return "Alamat lengkap maksimal 500 karakter!";
                }

                return "";
            },
        },
    };

    function validateField(field) {
        if (!field.input) {
            return true;
        }

        const value = field.input.value.trim();
        const message = field.validate(value);

        field.input.classList.remove("border-red-400", "border-green-400");

        if (message) {
            field.input.classList.add("border-red-400");

            if (field.error) {
                field.error.textContent = message;
                field.error.classList.remove("hidden");
            }

            return false;
        }

        field.input.classList.add("border-green-400");

        if (field.error) {
            field.error.textContent = "";
            field.error.classList.add("hidden");
        }

        return true;
    }

    function validateLocation() {
        let valid = true;

        const locationFields = [
            {
                input: provinsi,
                error: getElement("provinsi-error"),
                message: "Provinsi wajib dipilih!",
            },
            {
                input: kota,
                error: getElement("kota-error"),
                message: "Kota/Kabupaten wajib dipilih!",
            },
            {
                input: kecamatan,
                error: getElement("kecamatan-error"),
                message: "Kecamatan wajib dipilih!",
            },
            {
                input: kelurahan,
                error: getElement("kelurahan-error"),
                message: "Kelurahan wajib dipilih!",
            },
        ];

        locationFields.forEach((field) => {
            if (!field.input) {
                return;
            }

            field.input.classList.remove("border-red-400", "border-green-400");

            if (!field.input.value) {
                valid = false;

                field.input.classList.add("border-red-400");

                if (field.error) {
                    field.error.textContent = field.message;
                    field.error.classList.remove("hidden");
                }
            } else {
                field.input.classList.add("border-green-400");

                if (field.error) {
                    field.error.textContent = "";
                    field.error.classList.add("hidden");
                }
            }
        });

        return valid;
    }

    function validateForm() {
        let valid = true;

        Object.values(inputForm).forEach((field) => {
            if (!validateField(field)) {
                valid = false;
            }
        });

        if (!validateLocation()) {
            valid = false;
        }

        submitBtn.disabled = !valid;

        submitBtn.classList.toggle("opacity-50", !valid);
        submitBtn.classList.toggle("cursor-not-allowed", !valid);

        return valid;
    }

    Object.values(inputForm).forEach((field) => {
        if (!field.input) {
            return;
        }

        field.input.addEventListener("input", () => {
            validateForm();
        });

        field.input.addEventListener("blur", () => {
            validateForm();
        });
    });

    [provinsi, kota, kecamatan, kelurahan].forEach((select) => {
        if (!select) {
            return;
        }

        select.addEventListener("change", () => {
            validateForm();
        });
    });

    if (kodePos) {
        kodePos.addEventListener("change", () => {
            validateForm();
        });
    }

    addressForm.addEventListener("submit", (event) => {
        if (!validateForm()) {
            event.preventDefault();

            const firstInvalidField = Object.values(inputForm).find((field) => {
                return (
                    field.input &&
                    field.input.classList.contains("border-red-400")
                );
            });

            if (firstInvalidField) {
                firstInvalidField.input.focus();
                return;
            }

            const firstInvalidLocation = [
                provinsi,
                kota,
                kecamatan,
                kelurahan,
            ].find((select) => {
                return select && select.classList.contains("border-red-400");
            });

            if (firstInvalidLocation) {
                firstInvalidLocation.focus();
            }
        }
    });
    validateForm();
});

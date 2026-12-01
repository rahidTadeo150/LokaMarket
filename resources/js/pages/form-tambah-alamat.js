document.addEventListener("DOMContentLoaded", () => {
    const addressForm = document.getElementById("addressForm");

    if (!addressForm) return;

    const submitBtn = addressForm.querySelector("#submitBtn");

    if (!submitBtn) return;

    const inputForm = {
        label: {
            input: addressForm.querySelector("#label"),
            error: addressForm.querySelector("#label-error"),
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
            input: addressForm.querySelector("#nama_penerima"),
            error: addressForm.querySelector("#nama-penerima-error"),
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
            input: addressForm.querySelector("#no_telepon"),
            error: addressForm.querySelector("#no-telepon-error"),
            validate: (value) => {
                value = value.replace(/\D/g, "");
                value = value.replace(/^0+/, "");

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
            input: addressForm.querySelector("#kode_pos"),
            error: addressForm.querySelector("#kode-pos-error"),
            validate: (value) => {
                value = value.replace(/\D/g, "");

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
            input: addressForm.querySelector("#alamat_lengkap"),
            error: addressForm.querySelector("#alamat-lengkap-error"),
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

    const locationFields = [
        {
            input: addressForm.querySelector("#provinsi"),
            error: addressForm.querySelector("#provinsi-error"),
            message: "Provinsi wajib dipilih!",
        },
        {
            input: addressForm.querySelector("#kota"),
            error: addressForm.querySelector("#kota-error"),
            message: "Kota/Kabupaten wajib dipilih!",
        },
        {
            input: addressForm.querySelector("#kecamatan"),
            error: addressForm.querySelector("#kecamatan-error"),
            message: "Kecamatan wajib dipilih!",
        },
    ];

    function showError(field, message) {
        if (field.input) {
            field.input.classList.remove("border-green-400");
            field.input.classList.add("border-red-400");
        }

        if (field.error) {
            field.error.textContent = message;
            field.error.classList.remove("hidden");
        }
    }

    function clearError(field) {
        if (field.input) {
            field.input.classList.remove("border-red-400");
            field.input.classList.add("border-green-400");
        }

        if (field.error) {
            field.error.textContent = "";
            field.error.classList.add("hidden");
        }
    }

    function validateField(field) {
        if (!field.input) {
            return false;
        }

        const value = field.input.value.trim();
        const message = field.validate(value);

        if (message) {
            showError(field, message);
            return false;
        }

        clearError(field);

        return true;
    }

    function validateLocation() {
        let valid = true;

        locationFields.forEach((field) => {
            if (!field.input) {
                valid = false;
                return;
            }

            if (!field.input.value) {
                showError(field, field.message);

                valid = false;
            } else {
                clearError(field);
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
        submitBtn.classList.toggle("opacity-100", valid);
        submitBtn.classList.toggle("cursor-pointer", valid);

        return valid;
    }

    Object.values(inputForm).forEach((field) => {
        if (!field.input) return;

        field.input.addEventListener("input", () => {
            if (field.input.id === "no_telepon") {
                field.input.value = field.input.value
                    .replace(/\D/g, "")
                    .replace(/^0+/, "");
            }

            if (field.input.id === "kode_pos") {
                field.input.value = field.input.value
                    .replace(/\D/g, "")
                    .slice(0, 5);
            }

            validateForm();
        });

        field.input.addEventListener("change", validateForm);
        field.input.addEventListener("blur", validateForm);
    });

    locationFields.forEach((field) => {
        if (!field.input) return;

        field.input.addEventListener("change", () => {
            validateForm();
        });
    });

    addressForm.addEventListener("submit", (event) => {
        if (!validateForm()) {
            event.preventDefault();

            const firstInvalidField = Object.values(inputForm).find((field) => {
                return (
                    !field.input ||
                    field.input.classList.contains("border-red-400")
                );
            });

            if (firstInvalidField && firstInvalidField.input) {
                firstInvalidField.input.focus();
            } else {
                const firstInvalidLocation = locationFields.find((field) => {
                    return !field.input || !field.input.value;
                });

                if (firstInvalidLocation && firstInvalidLocation.input) {
                    firstInvalidLocation.input.focus();
                }
            }
        }
    });

    validateForm();
});

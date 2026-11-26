/* =====================================================
   LOKAMARKET - ADMIN GANTI PASSWORD
===================================================== */

document.addEventListener("DOMContentLoaded", function () {
    const passwordPage = document.querySelector("[data-password-form]");
    const otpModal = document.querySelector("[data-otp-modal]");

    console.log("Tes JavaScript LokaMarket");

    // =================================================
    // TOGGLE PASSWORD
    // =================================================

    document
        .querySelectorAll("[data-password-toggle]")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const wrapper = button.parentElement;
                const input = wrapper.querySelector("input");
                const icon = button.querySelector("i");

                if (!input || !icon) return;

                const showPassword = input.type === "password";

                input.type = showPassword ? "text" : "password";

                icon.classList.toggle("fa-eye", !showPassword);
                icon.classList.toggle("fa-eye-slash", showPassword);

                button.setAttribute(
                    "aria-label",
                    showPassword
                        ? "Sembunyikan password"
                        : "Tampilkan password",
                );

                button.setAttribute(
                    "aria-pressed",
                    showPassword ? "true" : "false",
                );
            });
        });

    // =================================================
    // VALIDASI PASSWORD
    // =================================================

    if (passwordPage) {
        const currentPassword = passwordPage.querySelector(
            '[data-password-field="current"]',
        );

        const newPassword = passwordPage.querySelector(
            '[data-password-field="new"]',
        );

        const confirmPassword = passwordPage.querySelector(
            '[data-password-field="confirmation"]',
        );

        const submitButton = passwordPage.querySelector(
            "[data-password-submit]",
        );

        function showError(name, message) {
            const input = passwordPage.querySelector(`[name="${name}"]`);
            const error = passwordPage.querySelector(
                `[data-error-for="${name}"]`,
            );

            if (error) {
                error.textContent = message;
                error.classList.remove("hidden");
            }

            if (input) {
                input.classList.remove("border-orange-100");
                input.classList.add("border-red-400");
                input.setAttribute("aria-invalid", "true");
            }
        }

        function clearError(name) {
            const input = passwordPage.querySelector(`[name="${name}"]`);
            const error = passwordPage.querySelector(
                `[data-error-for="${name}"]`,
            );

            if (error) {
                error.textContent = "";
                error.classList.add("hidden");
            }

            if (input) {
                input.classList.remove("border-red-400");
                input.classList.add("border-orange-100");
                input.removeAttribute("aria-invalid");
            }
        }

        function validateCurrentPassword() {
            clearError("current_password");

            if (!currentPassword.value.trim()) {
                showError("current_password", "Password saat ini wajib diisi.");

                return false;
            }

            return true;
        }

        function validateNewPassword() {
            clearError("password");

            const currentValue = currentPassword.value;
            const newValue = newPassword.value;

            if (!newValue) {
                showError("password", "Password baru wajib diisi.");
                return false;
            }

            if (newValue.length < 8) {
                showError("password", "Password baru minimal 8 karakter.");

                return false;
            }

            if (currentValue && newValue === currentValue) {
                showError(
                    "password",
                    "Password baru tidak boleh sama dengan password saat ini.",
                );

                return false;
            }

            return true;
        }

        function validateConfirmation() {
            clearError("password_confirmation");

            if (!confirmPassword.value) {
                showError(
                    "password_confirmation",
                    "Konfirmasi password wajib diisi.",
                );

                return false;
            }

            if (newPassword.value !== confirmPassword.value) {
                showError(
                    "password_confirmation",
                    "Konfirmasi password tidak sama.",
                );

                return false;
            }

            return true;
        }

        passwordPage.addEventListener("submit", function (event) {
            const validCurrent = validateCurrentPassword();
            const validNew = validateNewPassword();
            const validConfirmation = validateConfirmation();

            if (!validCurrent || !validNew || !validConfirmation) {
                event.preventDefault();

                const invalidInput = passwordPage.querySelector(
                    '[aria-invalid="true"]',
                );

                if (invalidInput) {
                    invalidInput.focus();
                }

                return;
            }

            if (submitButton) {
                submitButton.disabled = true;

                submitButton.innerHTML = `
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Mengirim Kode Verifikasi...
                `;
            }
        });

        currentPassword.addEventListener("input", function () {
            validateCurrentPassword();

            if (newPassword.value) {
                validateNewPassword();
            }
        });

        newPassword.addEventListener("input", function () {
            validateNewPassword();

            if (confirmPassword.value) {
                validateConfirmation();
            }
        });

        confirmPassword.addEventListener("input", validateConfirmation);
    }

    // =================================================
    // MODAL OTP
    // =================================================

    if (otpModal) {
        const closeButton = otpModal.querySelector("[data-otp-close]");
        const openButtons = document.querySelectorAll("[data-otp-open]");
        const otpInput = otpModal.querySelector("[data-otp-input]");
        const otpForm = otpModal.querySelector("[data-otp-form]");
        const otpSubmit = otpModal.querySelector("[data-otp-submit]");

        function openModal() {
            otpModal.classList.remove("hidden");
            otpModal.classList.add("flex");

            document.body.classList.add("overflow-hidden");

            if (otpInput) {
                setTimeout(function () {
                    otpInput.focus();
                }, 100);
            }
        }

        function closeModal() {
            otpModal.classList.add("hidden");
            otpModal.classList.remove("flex");

            document.body.classList.remove("overflow-hidden");
        }

        // Otomatis tampil saat OTP sudah dikirim
        openModal();

        if (closeButton) {
            closeButton.addEventListener("click", closeModal);
        }

        openButtons.forEach(function (button) {
            button.addEventListener("click", openModal);
        });

        otpModal.addEventListener("click", function (event) {
            if (event.target === otpModal) {
                closeModal();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (
                event.key === "Escape" &&
                !otpModal.classList.contains("hidden")
            ) {
                closeModal();
            }
        });

        // =================================================
        // VALIDASI OTP
        // =================================================

        if (otpInput) {
            otpInput.addEventListener("input", function () {
                this.value = this.value.replace(/\D/g, "").slice(0, 6);

                const error = otpModal.querySelector(
                    '[data-error-for="kode_otp"]',
                );

                if (error) {
                    error.textContent = "";
                    error.classList.add("hidden");
                }

                this.classList.remove("border-red-400");
                this.classList.add("border-orange-100");
                this.removeAttribute("aria-invalid");
            });
        }

        if (otpForm) {
            otpForm.addEventListener("submit", function (event) {
                const value = otpInput ? otpInput.value.trim() : "";

                const error = otpModal.querySelector(
                    '[data-error-for="kode_otp"]',
                );

                if (!/^\d{6}$/.test(value)) {
                    event.preventDefault();

                    if (error) {
                        error.textContent =
                            "Kode OTP harus terdiri dari 6 angka.";
                        error.classList.remove("hidden");
                    }

                    if (otpInput) {
                        otpInput.classList.remove("border-orange-100");
                        otpInput.classList.add("border-red-400");
                        otpInput.setAttribute("aria-invalid", "true");
                        otpInput.focus();
                    }

                    return;
                }

                if (otpSubmit) {
                    otpSubmit.disabled = true;

                    otpSubmit.innerHTML = `
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        Memverifikasi Kode...
                    `;
                }
            });
        }
    }
});

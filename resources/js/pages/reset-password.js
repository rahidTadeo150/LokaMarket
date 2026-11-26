/* =========================================================
   LOKAMARKET - ADMIN RESET PASSWORD
========================================================= */

document.addEventListener("DOMContentLoaded", function () {
    const resetForm = document.getElementById("resetPasswordForm");

    const verifyOtpForm = document.getElementById("verifyResetOtpForm");

    const otpModal = document.querySelector("[data-reset-otp-modal]");

    const otpInput = document.getElementById("kode_otp");

    const passwordInput = document.getElementById("password");

    const confirmPasswordInput = document.getElementById(
        "password_confirmation",
    );

    const passwordStrengthBar = document.getElementById("passwordStrengthBar");

    const passwordStrengthText = document.getElementById(
        "passwordStrengthText",
    );

    const passwordMatchMessage = document.getElementById(
        "passwordMatchMessage",
    );

    /* =====================================================
       TOGGLE PASSWORD
    ===================================================== */

    document
        .querySelectorAll("[data-toggle-password]")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const targetId = button.dataset.togglePassword;

                const input = document.getElementById(targetId);

                if (!input) return;

                const icon = button.querySelector("i");

                const isPassword = input.type === "password";

                input.type = isPassword ? "text" : "password";

                if (icon) {
                    icon.classList.toggle("fa-eye", !isPassword);

                    icon.classList.toggle("fa-eye-slash", isPassword);
                }

                button.setAttribute(
                    "aria-label",
                    isPassword ? "Sembunyikan password" : "Tampilkan password",
                );
            });
        });

    /* =====================================================
       PASSWORD STRENGTH
    ===================================================== */

    if (
        resetForm &&
        passwordInput &&
        passwordStrengthBar &&
        passwordStrengthText
    ) {
        function checkPasswordStrength(password) {
            let score = 0;

            if (password.length >= 8) score++;

            if (/[a-z]/.test(password)) score++;

            if (/[A-Z]/.test(password)) score++;

            if (/[0-9]/.test(password)) score++;

            if (/[^A-Za-z0-9]/.test(password)) score++;

            return score;
        }

        function updatePasswordStrength() {
            const password = passwordInput.value;

            const score = checkPasswordStrength(password);

            const levels = [
                {
                    text: "Belum diisi",
                    width: "0%",
                    color: "bg-gray-300",
                    textColor: "text-gray-400",
                },
                {
                    text: "Sangat Lemah",
                    width: "20%",
                    color: "bg-red-500",
                    textColor: "text-red-500",
                },
                {
                    text: "Lemah",
                    width: "40%",
                    color: "bg-orange-500",
                    textColor: "text-orange-500",
                },
                {
                    text: "Cukup",
                    width: "60%",
                    color: "bg-yellow-500",
                    textColor: "text-yellow-600",
                },
                {
                    text: "Kuat",
                    width: "80%",
                    color: "bg-lime-500",
                    textColor: "text-lime-600",
                },
                {
                    text: "Sangat Kuat",
                    width: "100%",
                    color: "bg-emerald-500",
                    textColor: "text-emerald-600",
                },
            ];

            const level = password.length === 0 ? levels[0] : levels[score];

            passwordStrengthBar.style.width = level.width;

            passwordStrengthBar.className =
                "h-full rounded-full transition-all duration-300 " +
                level.color;

            passwordStrengthText.textContent = level.text;

            passwordStrengthText.className =
                "text-[11px] font-semibold " + level.textColor;
        }

        passwordInput.addEventListener("input", function () {
            updatePasswordStrength();

            updatePasswordMatch();
        });

        /* =================================================
           PASSWORD MATCH
        ================================================= */

        function updatePasswordMatch() {
            if (!confirmPasswordInput || !passwordMatchMessage) return;

            const password = passwordInput.value;

            const confirmation = confirmPasswordInput.value;

            if (confirmation.length === 0) {
                passwordMatchMessage.classList.add("hidden");

                return;
            }

            passwordMatchMessage.classList.remove("hidden");

            if (password === confirmation) {
                passwordMatchMessage.textContent =
                    "Konfirmasi password sesuai.";

                passwordMatchMessage.className =
                    "mt-2 text-xs font-medium text-emerald-600";
            } else {
                passwordMatchMessage.textContent =
                    "Konfirmasi password tidak sesuai.";

                passwordMatchMessage.className =
                    "mt-2 text-xs font-medium text-red-500";
            }
        }

        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener("input", updatePasswordMatch);
        }

        /* =================================================
           VALIDASI FORM PASSWORD
        ================================================= */

        resetForm.addEventListener("submit", function (event) {
            const password = passwordInput.value;

            const confirmation = confirmPasswordInput.value;

            if (password.length < 8) {
                event.preventDefault();

                alert("Password harus memiliki minimal 8 karakter.");

                passwordInput.focus();

                return;
            }

            if (password !== confirmation) {
                event.preventDefault();

                alert("Konfirmasi password tidak sesuai.");

                confirmPasswordInput.focus();

                return;
            }

            const button = document.getElementById("btnResetPassword");

            if (button) {
                button.disabled = true;

                button.innerHTML = `
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Mengirim OTP...
                `;

                button.classList.add("opacity-70", "cursor-not-allowed");
            }
        });
    }

    /* =====================================================
       MODAL OTP
    ===================================================== */

    if (!otpModal) return;

    const openOtpButtons = document.querySelectorAll("[data-open-reset-otp]");

    const closeOtpButtons = document.querySelectorAll("[data-close-reset-otp]");

    /* =====================================================
       BUKA MODAL
    ===================================================== */

    function openOtpModal() {
        otpModal.classList.remove("hidden");

        otpModal.classList.add("flex");

        otpModal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        setTimeout(function () {
            if (otpInput) {
                otpInput.focus();
            }
        }, 150);
    }

    /* =====================================================
       TUTUP MODAL
    ===================================================== */

    function closeOtpModal() {
        otpModal.classList.add("hidden");

        otpModal.classList.remove("flex");

        otpModal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    /* =====================================================
       TOMBOL BUKA MODAL
    ===================================================== */

    openOtpButtons.forEach(function (button) {
        button.addEventListener("click", openOtpModal);
    });

    /* =====================================================
       TOMBOL TUTUP MODAL
    ===================================================== */

    closeOtpButtons.forEach(function (button) {
        button.addEventListener("click", closeOtpModal);
    });

    /* =====================================================
       KLIK BACKDROP
    ===================================================== */

    otpModal.addEventListener("click", function (event) {
        if (event.target === otpModal) {
            closeOtpModal();
        }
    });

    /* =====================================================
       TOMBOL ESCAPE
    ===================================================== */

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && !otpModal.classList.contains("hidden")) {
            closeOtpModal();
        }
    });

    /* =====================================================
       AUTO OPEN MODAL
    ===================================================== */

    if (otpModal.dataset.autoOpen === "true") {
        openOtpModal();
    }

    /* =====================================================
       INPUT OTP HANYA ANGKA
    ===================================================== */

    if (otpInput) {
        otpInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, "").slice(0, 6);
        });
    }

    /* =====================================================
       SUBMIT VERIFIKASI OTP
    ===================================================== */

    if (verifyOtpForm) {
        verifyOtpForm.addEventListener("submit", function (event) {
            if (!otpInput || otpInput.value.length !== 6) {
                event.preventDefault();

                alert("Masukkan kode OTP yang terdiri dari 6 digit.");

                if (otpInput) otpInput.focus();

                return;
            }

            const button = document.getElementById("btnVerifyResetOtp");

            if (button) {
                button.disabled = true;

                button.innerHTML = `
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    Memverifikasi OTP...
                `;

                button.classList.add("opacity-70", "cursor-not-allowed");
            }
        });
    }
});

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("chatForm");
    const input = document.getElementById("chatInput");
    const chatMessages = document.getElementById("chatMessages");
    const tombolKirim = document.querySelector("[data-chat-send]");
    const chatError = document.getElementById("chatError");

    if (!form || !input || !chatMessages || !tombolKirim || !chatError) {
        return;
    }

    const tampilkanError = (pesan) => {
        chatError.textContent = pesan;
        chatError.classList.remove("hidden");
    };

    const sembunyikanError = () => {
        chatError.textContent = "";
        chatError.classList.add("hidden");
    };

    const buatPesan = (pesan) => {
        const wrapper = document.createElement("div");
        wrapper.className = "flex w-full justify-end";
        wrapper.dataset.messageId = pesan.id;

        const container = document.createElement("div");
        container.className = "max-w-[85%] sm:max-w-[70%]";

        const bubble = document.createElement("div");
        bubble.className =
            "rounded-2xl rounded-br-md bg-[#F97316] px-4 py-3 text-white shadow-sm";

        const isi = document.createElement("p");
        isi.className =
            "whitespace-pre-wrap break-words text-sm leading-relaxed";
        isi.textContent = pesan.isi_pesan;

        const informasi = document.createElement("div");
        informasi.className =
            "mt-1 flex items-center justify-end gap-1.5 px-1 text-[10px] text-[#A18A7A]";

        const waktu = document.createElement("span");
        waktu.textContent = pesan.created_at;

        const status = document.createElement("i");
        status.className = "fa-solid fa-check";
        status.title = "Terkirim";

        bubble.appendChild(isi);
        informasi.appendChild(waktu);
        informasi.appendChild(status);

        container.appendChild(bubble);
        container.appendChild(informasi);
        wrapper.appendChild(container);

        return wrapper;
    };

    const kirimPesan = async () => {
        const isiPesan = input.value.trim();

        if (!isiPesan) {
            input.focus();
            return;
        }

        if (isiPesan.length > 5000) {
            tampilkanError("Pesan maksimal 5000 karakter.");
            return;
        }

        sembunyikanError();

        tombolKirim.disabled = true;

        const icon = tombolKirim.querySelector("i");

        if (icon) {
            icon.className = "fa-solid fa-spinner fa-spin";
        }

        try {
            const token = form.querySelector('input[name="_token"]')?.value;

            const response = await fetch(form.action, {
                method: "POST",
                headers: {
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token,
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify({
                    isi_pesan: isiPesan,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors?.isi_pesan) {
                    throw new Error(data.errors.isi_pesan[0]);
                }

                if (response.status === 401) {
                    throw new Error(
                        "Sesi login kamu telah berakhir. Silakan login kembali.",
                    );
                }

                if (response.status === 403) {
                    throw new Error(
                        "Kamu tidak memiliki akses ke percakapan ini.",
                    );
                }

                throw new Error(data.message || "Pesan gagal dikirim.");
            }

            if (!data.success || !data.pesan) {
                throw new Error(data.message || "Pesan gagal dikirim.");
            }

            const emptyState = document.getElementById("chatEmptyState");

            if (emptyState) {
                emptyState.remove();
            }

            chatMessages.appendChild(buatPesan(data.pesan));

            input.value = "";
            input.style.height = "auto";

            chatMessages.scrollTop = chatMessages.scrollHeight;
        } catch (error) {
            tampilkanError(
                error.message || "Terjadi kesalahan saat mengirim pesan.",
            );
        } finally {
            tombolKirim.disabled = false;

            if (icon) {
                icon.className = "fa-solid fa-paper-plane";
            }

            input.focus();
        }
    };

    form.addEventListener("submit", (event) => {
        event.preventDefault();
        kirimPesan();
    });

    input.addEventListener("keydown", (event) => {
        if (event.key === "Enter" && !event.shiftKey) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    input.addEventListener("input", () => {
        input.style.height = "auto";
        input.style.height = `${Math.min(input.scrollHeight, 128)}px`;
    });

    chatMessages.scrollTop = chatMessages.scrollHeight;
});

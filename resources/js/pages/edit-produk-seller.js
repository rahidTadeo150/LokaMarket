document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("editProdukForm");

    if (!form) return;

    const namaProduk = document.getElementById("namaProduk");
    const kategori = document.getElementById("kategori");
    const harga = document.getElementById("harga");
    const stok = document.getElementById("stok");
    const deskripsi = document.getElementById("deskripsi");

    const beratInput = document.getElementById("berat_input");
    const beratSatuan = document.getElementById("berat_satuan");
    const beratHidden = document.getElementById("berat");
    const beratKonversi = document.getElementById("berat-konversi");
    const beratError = document.getElementById("berat-error");

    const hargaPreview = document.getElementById("hargaPreview");
    const jumlahKarakter = document.getElementById("jumlahKarakter");

    const ringkasanKategori = document.getElementById("ringkasanKategori");
    const ringkasanHarga = document.getElementById("ringkasanHarga");
    const ringkasanStok = document.getElementById("ringkasanStok");
    const ringkasanBerat = document.getElementById("ringkasanBerat");

    function formatAngka(nilai) {
        return (Number(nilai) || 0).toLocaleString("id-ID");
    }

    function formatRupiah(nilai) {
        return "Rp" + formatAngka(nilai);
    }

    function konversiBerat() {
        if (!beratInput || !beratSatuan || !beratHidden) {
            return false;
        }

        const nilaiInput = beratInput.value.trim();
        const nilai = Number(nilaiInput);
        const satuan = beratSatuan.value;

        if (nilaiInput === "" || !Number.isFinite(nilai) || nilai <= 0) {
            beratHidden.value = "";

            if (beratKonversi) {
                beratKonversi.textContent = "—";
            }

            if (ringkasanBerat) {
                ringkasanBerat.textContent = "—";
            }

            if (beratError) {
                beratError.textContent = "Masukkan berat produk yang valid.";
                beratError.classList.remove("hidden");
            }

            return false;
        }

        const hasilGram = satuan === "kg" ? nilai * 1000 : nilai;

        if (!Number.isInteger(hasilGram) || hasilGram > 1000000) {
            beratHidden.value = "";

            if (beratKonversi) {
                beratKonversi.textContent = "—";
            }

            if (ringkasanBerat) {
                ringkasanBerat.textContent = "—";
            }

            if (beratError) {
                beratError.textContent =
                    "Berat harus menghasilkan bilangan gram bulat dan maksimal 1.000.000 gram.";

                beratError.classList.remove("hidden");
            }

            return false;
        }

        beratHidden.value = String(hasilGram);

        if (beratKonversi) {
            beratKonversi.textContent = formatAngka(hasilGram) + " gram";
        }

        if (ringkasanBerat) {
            ringkasanBerat.textContent = formatAngka(hasilGram) + " Gram";
        }

        if (beratError) {
            beratError.textContent = "";
            beratError.classList.add("hidden");
        }

        return true;
    }

    function updateRingkasan() {
        if (kategori && ringkasanKategori) {
            const pilihan = kategori.options[kategori.selectedIndex];

            ringkasanKategori.textContent = pilihan ? pilihan.text.trim() : "-";
        }

        if (harga) {
            const hargaFormatted = formatRupiah(harga.value);

            if (hargaPreview) {
                hargaPreview.textContent = hargaFormatted;
            }

            if (ringkasanHarga) {
                ringkasanHarga.textContent = hargaFormatted;
            }
        }

        if (stok && ringkasanStok) {
            ringkasanStok.textContent = formatAngka(stok.value) + " Pcs";
        }

        if (deskripsi && jumlahKarakter) {
            jumlahKarakter.textContent = deskripsi.value.length + "/500";
        }

        konversiBerat();
    }

    [namaProduk, kategori, harga, stok, deskripsi].forEach(function (input) {
        if (!input) return;

        input.addEventListener("input", updateRingkasan);
        input.addEventListener("change", updateRingkasan);
    });

    if (beratInput) {
        beratInput.addEventListener("input", konversiBerat);
        beratInput.addEventListener("change", konversiBerat);
    }

    if (beratSatuan) {
        beratSatuan.addEventListener("change", konversiBerat);
    }

    updateRingkasan();

    const MAX_SIZE = 2 * 1024 * 1024;
    const MAX_FOTO = 4;

    function validasiGambar(file) {
        const tipeDiizinkan = ["image/jpeg", "image/png", "image/webp"];

        if (!tipeDiizinkan.includes(file.type)) {
            return "Format gambar harus JPG, PNG, atau WEBP.";
        }

        if (file.size > MAX_SIZE) {
            return "Ukuran gambar maksimal 2 MB.";
        }

        return null;
    }

    const inputThumbnail = document.getElementById("inputThumbnail");
    const previewThumbnail = document.getElementById("previewThumbnail");
    const btnThumbnail = document.getElementById("btnThumbnail");
    const hapusThumbnail = document.getElementById("hapusThumbnail");
    const namaThumbnail = document.getElementById("namaThumbnail");

    const thumbnailAwal = previewThumbnail
        ? previewThumbnail.getAttribute("src")
        : "";

    let urlThumbnailBaru = null;

    if (btnThumbnail && inputThumbnail) {
        btnThumbnail.addEventListener("click", function () {
            inputThumbnail.click();
        });
    }

    if (inputThumbnail) {
        inputThumbnail.addEventListener("change", function () {
            const file = inputThumbnail.files?.[0];

            if (!file) return;

            const pesanError = validasiGambar(file);

            if (pesanError) {
                alert(pesanError);
                inputThumbnail.value = "";
                return;
            }

            if (urlThumbnailBaru) {
                URL.revokeObjectURL(urlThumbnailBaru);
                urlThumbnailBaru = null;
            }

            urlThumbnailBaru = URL.createObjectURL(file);

            if (previewThumbnail) {
                previewThumbnail.src = urlThumbnailBaru;
            }

            if (namaThumbnail) {
                namaThumbnail.textContent = file.name;
            }
        });
    }

    if (hapusThumbnail) {
        hapusThumbnail.addEventListener("click", function () {
            if (urlThumbnailBaru) {
                URL.revokeObjectURL(urlThumbnailBaru);
                urlThumbnailBaru = null;
            }

            if (inputThumbnail) {
                inputThumbnail.value = "";
            }

            if (previewThumbnail) {
                previewThumbnail.src = thumbnailAwal;
            }

            if (namaThumbnail) {
                namaThumbnail.textContent = "";
            }
        });
    }

    const inputFotoPreview = document.getElementById("inputFotoPreview");
    const btnTambahFoto = document.getElementById("btnTambahFoto");
    const gridFoto = document.getElementById("gridFotoPreview");

    const jumlahFotoPreview = document.getElementById("jumlahFotoPreview");
    const pesanFotoPreview = document.getElementById("pesanFotoPreview");

    const fotoDihapusContainer = document.getElementById(
        "fotoDihapusContainer",
    );

    let daftarFotoBaru = [];

    if (
        inputFotoPreview &&
        btnTambahFoto &&
        gridFoto &&
        jumlahFotoPreview &&
        pesanFotoPreview &&
        fotoDihapusContainer
    ) {
        function tampilkanPesanFoto(pesan) {
            pesanFotoPreview.textContent = pesan;
            pesanFotoPreview.classList.remove("hidden");
        }

        function sembunyikanPesanFoto() {
            pesanFotoPreview.textContent = "";
            pesanFotoPreview.classList.add("hidden");
        }

        function hitungFotoPreview() {
            return gridFoto.querySelectorAll(".preview-item").length;
        }

        function sinkronisasiInputFoto() {
            const transfer = new DataTransfer();

            daftarFotoBaru.forEach(function (item) {
                transfer.items.add(item.file);
            });

            inputFotoPreview.files = transfer.files;
        }

        function updateNomorFoto() {
            gridFoto
                .querySelectorAll(".preview-item")
                .forEach(function (item, index) {
                    const nomor = item.querySelector(".nomor-foto");

                    if (nomor) {
                        nomor.textContent = "Foto " + (index + 1);
                    }
                });
        }

        function updateJumlahFoto() {
            const jumlah = hitungFotoPreview();

            jumlahFotoPreview.textContent = jumlah + "/4 foto";

            btnTambahFoto.classList.toggle("hidden", jumlah >= MAX_FOTO);
        }

        function buatFotoPreview(file) {
            const urlFoto = URL.createObjectURL(file);

            const wrapper = document.createElement("div");

            wrapper.className =
                "preview-item group relative aspect-square overflow-hidden rounded-xl border border-orange-100 bg-[#FFF9F4]";

            const gambar = document.createElement("img");

            gambar.src = urlFoto;
            gambar.alt = "Foto preview produk baru";

            gambar.className = "preview-foto h-full w-full object-cover";

            const tombolHapus = document.createElement("button");

            tombolHapus.type = "button";

            tombolHapus.className =
                "hapus-foto absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 text-red-500 shadow-sm transition hover:bg-red-50";

            tombolHapus.title = "Batalkan foto baru";
            tombolHapus.setAttribute("aria-label", "Batalkan foto baru");

            tombolHapus.innerHTML = '<i class="fa-solid fa-trash text-xs"></i>';

            const nomor = document.createElement("span");

            nomor.className =
                "nomor-foto absolute bottom-2 left-2 rounded-md bg-black/60 px-2 py-1 text-[9px] font-bold text-white";

            wrapper.append(gambar, tombolHapus, nomor);

            const dataFoto = {
                file: file,
                wrapper: wrapper,
                url: urlFoto,
            };

            daftarFotoBaru.push(dataFoto);

            tombolHapus.addEventListener("click", function () {
                URL.revokeObjectURL(urlFoto);

                daftarFotoBaru = daftarFotoBaru.filter(function (item) {
                    return item !== dataFoto;
                });

                wrapper.remove();

                sinkronisasiInputFoto();
                updateNomorFoto();
                updateJumlahFoto();
                sembunyikanPesanFoto();
            });

            gridFoto.insertBefore(wrapper, btnTambahFoto);
        }

        btnTambahFoto.addEventListener("click", function () {
            sembunyikanPesanFoto();

            if (hitungFotoPreview() >= MAX_FOTO) {
                tampilkanPesanFoto("Maksimal hanya 4 foto preview.");

                return;
            }

            inputFotoPreview.value = "";
            inputFotoPreview.click();
        });

        inputFotoPreview.addEventListener("change", function () {
            const files = Array.from(inputFotoPreview.files);

            sembunyikanPesanFoto();

            let adaFotoDitolak = false;

            for (const file of files) {
                if (hitungFotoPreview() >= MAX_FOTO) {
                    tampilkanPesanFoto("Maksimal hanya 4 foto preview.");

                    adaFotoDitolak = true;
                    break;
                }

                const pesanError = validasiGambar(file);

                if (pesanError) {
                    tampilkanPesanFoto(file.name + ": " + pesanError);

                    adaFotoDitolak = true;
                    continue;
                }

                buatFotoPreview(file);
            }

            sinkronisasiInputFoto();
            updateNomorFoto();
            updateJumlahFoto();

            if (!adaFotoDitolak) {
                sembunyikanPesanFoto();
            }
        });

        gridFoto
            .querySelectorAll(".preview-item[data-foto-id] .hapus-foto")
            .forEach(function (tombol) {
                tombol.addEventListener("click", function () {
                    const wrapper = tombol.closest(
                        ".preview-item[data-foto-id]",
                    );

                    if (!wrapper) return;

                    const fotoId = wrapper.dataset.fotoId;

                    if (!fotoId) return;

                    const sudahDitandai = Array.from(
                        fotoDihapusContainer.querySelectorAll(
                            'input[name="hapus_foto_ids[]"]',
                        ),
                    ).some(function (input) {
                        return input.value === fotoId;
                    });

                    if (!sudahDitandai) {
                        const input = document.createElement("input");

                        input.type = "hidden";
                        input.name = "hapus_foto_ids[]";
                        input.value = fotoId;

                        fotoDihapusContainer.appendChild(input);
                    }

                    wrapper.remove();

                    updateNomorFoto();
                    updateJumlahFoto();
                });
            });

        updateNomorFoto();
        updateJumlahFoto();
    }

    form.addEventListener("submit", function (event) {
        if (beratInput && beratSatuan && beratHidden) {
            const beratValid = konversiBerat();

            if (!beratValid) {
                event.preventDefault();

                beratInput.focus();

                if (beratError) {
                    beratError.scrollIntoView({
                        behavior: "smooth",
                        block: "center",
                    });
                }

                return;
            }
        }
    });

    const statusAktif = document.getElementById("statusAktif");
    const statusContainer = document.getElementById("statusContainer");
    const statusLabel = document.getElementById("statusLabel");
    const statusKeterangan = document.getElementById("statusKeterangan");

    if (statusAktif && statusContainer && statusLabel && statusKeterangan) {
        function updateStatus() {
            const aktif = statusAktif.checked;

            statusLabel.textContent = aktif
                ? "Produk Aktif"
                : "Produk Nonaktif";

            statusKeterangan.textContent = aktif
                ? "Produk dapat dilihat pelanggan."
                : "Produk tidak ditampilkan kepada pelanggan.";

            statusContainer.classList.toggle("border-green-100", aktif);
            statusContainer.classList.toggle("bg-green-50/70", aktif);

            statusContainer.classList.toggle("border-red-100", !aktif);
            statusContainer.classList.toggle("bg-red-50/70", !aktif);

            statusLabel.classList.toggle("text-green-700", aktif);
            statusLabel.classList.toggle("text-red-700", !aktif);
        }

        statusAktif.addEventListener("change", updateStatus);

        updateStatus();
    }

    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");
    const openSidebar = document.getElementById("openSidebar");
    const closeSidebar = document.getElementById("closeSidebar");

    function bukaSidebar() {
        if (!sidebar || !overlay) return;

        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
    }

    function tutupSidebar() {
        if (!sidebar || !overlay) return;

        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    }

    if (openSidebar) {
        openSidebar.addEventListener("click", bukaSidebar);
    }

    if (closeSidebar) {
        closeSidebar.addEventListener("click", tutupSidebar);
    }

    if (overlay) {
        overlay.addEventListener("click", tutupSidebar);
    }

    window.addEventListener("pagehide", function () {
        daftarFotoBaru.forEach(function (item) {
            URL.revokeObjectURL(item.url);
        });

        if (urlThumbnailBaru) {
            URL.revokeObjectURL(urlThumbnailBaru);
        }
    });
});

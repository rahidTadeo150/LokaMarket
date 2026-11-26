document.addEventListener("DOMContentLoaded", function () {
    const addressDropdown = document.querySelector(".dropdown-alamat");

    if (!addressDropdown) {
        return;
    }

    const provinsi = addressDropdown.querySelector("#provinsi");
    const kota = addressDropdown.querySelector("#kota");
    const kecamatan = addressDropdown.querySelector("#kecamatan");
    const kelurahan = addressDropdown.querySelector("#rajaongkir_lokasi_id");
    const kodePos = addressDropdown.querySelector("#kode_pos");

    if (!provinsi || !kota || !kecamatan || !kelurahan || !kodePos) {
        return;
    }

    const selectedProvinsi = addressDropdown.dataset.selectedProvinsi || "";
    const selectedKota = addressDropdown.dataset.selectedKota || "";
    const selectedKecamatan = addressDropdown.dataset.selectedKecamatan || "";
    const selectedKelurahan =
        addressDropdown.dataset.selectedRajaongkirLokasi || "";

    const kotaUrl = "/regions/kota/";
    const kecamatanUrl = "/regions/kecamatan/";
    const kelurahanUrl = "/ongkir/pilihan-kode-pos";

    let kelurahanRequest = null;

    function resetKota() {
        kota.innerHTML = '<option value="">Pilih Kota / Kabupaten</option>';
        kota.disabled = true;

        resetKecamatan();
    }

    function resetKecamatan() {
        kecamatan.innerHTML = '<option value="">Pilih Kecamatan</option>';
        kecamatan.disabled = true;

        resetKelurahan();
    }

    function resetKelurahan() {
        if (kelurahanRequest) {
            kelurahanRequest.abort();
            kelurahanRequest = null;
        }

        kelurahan.innerHTML =
            '<option value="">Pilih Kelurahan / Desa</option>';
        kelurahan.disabled = true;

        kodePos.value = "";
    }

    function appendOption(select, value, text, selected = false) {
        const option = document.createElement("option");

        option.value = value;
        option.textContent = text;
        option.selected = selected;

        select.appendChild(option);

        return option;
    }

    async function loadKota(provinsiId, selectedId = "") {
        if (!provinsiId) {
            resetKota();
            return;
        }

        kota.disabled = true;
        kota.innerHTML = '<option value="">Memuat kota...</option>';

        resetKecamatan();

        try {
            const response = await fetch(
                `${kotaUrl}${encodeURIComponent(provinsiId)}`,
            );

            if (!response.ok) {
                throw new Error("Gagal mengambil data kota.");
            }

            const data = await response.json();

            kota.innerHTML = "";
            appendOption(kota, "", "Pilih Kota / Kabupaten");

            data.forEach(function (item) {
                appendOption(
                    kota,
                    item.id,
                    item.nama,
                    String(selectedId) === String(item.id),
                );
            });

            kota.disabled = false;
        } catch (error) {
            console.error(error);

            kota.innerHTML = '<option value="">Gagal memuat kota</option>';
            kota.disabled = true;
        }
    }

    async function loadKecamatan(kotaId, selectedId = "") {
        if (!kotaId) {
            resetKecamatan();
            return;
        }

        kecamatan.disabled = true;
        kecamatan.innerHTML = '<option value="">Memuat kecamatan...</option>';

        resetKelurahan();

        try {
            const response = await fetch(
                `${kecamatanUrl}${encodeURIComponent(kotaId)}`,
            );

            if (!response.ok) {
                throw new Error("Gagal mengambil data kecamatan.");
            }

            const data = await response.json();

            kecamatan.innerHTML = "";
            appendOption(kecamatan, "", "Pilih Kecamatan");

            data.forEach(function (item) {
                appendOption(
                    kecamatan,
                    item.id,
                    item.nama,
                    String(selectedId) === String(item.id),
                );
            });

            kecamatan.disabled = false;
        } catch (error) {
            console.error(error);

            kecamatan.innerHTML =
                '<option value="">Gagal memuat kecamatan</option>';
            kecamatan.disabled = true;
        }
    }

    async function loadKelurahan(kecamatanId, selectedId = "") {
        resetKelurahan();

        if (!kecamatanId) {
            return;
        }

        const selectedProvinsiOption = provinsi.options[provinsi.selectedIndex];
        const selectedKotaOption = kota.options[kota.selectedIndex];
        const selectedKecamatanOption =
            kecamatan.options[kecamatan.selectedIndex];

        if (
            !selectedProvinsiOption ||
            !selectedKotaOption ||
            !selectedKecamatanOption
        ) {
            return;
        }

        const params = new URLSearchParams({
            kecamatan_id: kecamatanId,
            province_name: selectedProvinsiOption.textContent.trim(),
            city_name: selectedKotaOption.textContent.trim(),
            district_name: selectedKecamatanOption.textContent.trim(),
        });

        kelurahan.disabled = true;
        kelurahan.innerHTML =
            '<option value="">Memuat kelurahan dan kode pos...</option>';

        const controller = new AbortController();
        kelurahanRequest = controller;

        try {
            const response = await fetch(
                `${kelurahanUrl}?${params.toString()}`,
                {
                    method: "GET",
                    headers: {
                        Accept: "application/json",
                    },
                    signal: controller.signal,
                },
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || "Gagal mengambil data kelurahan.",
                );
            }

            const data = Array.isArray(result) ? result : result.data || [];

            kelurahan.innerHTML = "";
            appendOption(kelurahan, "", "Pilih Kelurahan / Desa");

            data.forEach(function (item) {
                const namaKelurahan =
                    item.subdistrict_name || item.district_name || "Kelurahan";

                const kodePosItem = item.postal_code || item.zip_code || "";

                const option = appendOption(
                    kelurahan,
                    item.id,
                    kodePosItem
                        ? `${namaKelurahan} - ${kodePosItem}`
                        : namaKelurahan,
                    String(selectedId) === String(item.id),
                );

                option.dataset.kodePos = kodePosItem;
            });

            kelurahan.disabled = false;

            if (data.length === 1 && !selectedId) {
                kelurahan.selectedIndex = 1;

                kodePos.value = kelurahan.options[1].dataset.kodePos || "";
            } else if (selectedId) {
                const selectedOption =
                    kelurahan.options[kelurahan.selectedIndex];

                if (selectedOption && selectedOption.value) {
                    kodePos.value = selectedOption.dataset.kodePos || "";
                }
            }
        } catch (error) {
            if (error.name === "AbortError") {
                return;
            }

            console.error(error);

            kelurahan.innerHTML =
                '<option value="">Gagal memuat kelurahan</option>';
            kelurahan.disabled = true;

            kodePos.value = "";
        } finally {
            if (kelurahanRequest === controller) {
                kelurahanRequest = null;
            }
        }
    }

    provinsi.addEventListener("change", function () {
        resetKota();

        if (this.value) {
            loadKota(this.value);
        }
    });

    kota.addEventListener("change", function () {
        resetKecamatan();

        if (this.value) {
            loadKecamatan(this.value);
        }
    });

    kecamatan.addEventListener("change", function () {
        resetKelurahan();

        if (this.value) {
            loadKelurahan(this.value);
        }
    });

    kelurahan.addEventListener("change", function () {
        const selectedOption = this.options[this.selectedIndex];

        kodePos.value = selectedOption
            ? selectedOption.dataset.kodePos || ""
            : "";
    });

    async function restoreLocation() {
        if (!selectedProvinsi) {
            return;
        }

        await loadKota(selectedProvinsi, selectedKota);

        if (!selectedKota || !kota.value) {
            return;
        }

        await loadKecamatan(selectedKota, selectedKecamatan);

        if (!selectedKecamatan || !kecamatan.value) {
            return;
        }

        await loadKelurahan(selectedKecamatan, selectedKelurahan);
    }

    restoreLocation();
});

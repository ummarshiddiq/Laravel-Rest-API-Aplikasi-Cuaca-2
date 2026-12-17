<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Latihan Mandiri - Form Pesanan dan REST API Aplikasi Cuaca</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #a8df00;
            font-family: Georgia, Times New Roman, serif;
            color: #174d43;
            min-height: 100vh;
            padding: 25px 15px;
        }

        .container-main {
            max-width: 1150px;
            margin: auto;
        }

        h2 {
            font-weight: bold;
            margin-bottom: 22px;
            color: #385b72;
        }

        .weather-banner {
            background: linear-gradient(110deg, #39bd65, #639bd0);
            color: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .weather-banner h3 {
            font-size: 27px;
            margin-top: 12px;
        }

        .content-card {
            background: #00a77e;
            border-radius: 12px;
            padding: 25px;
            height: 100%;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .content-card h3 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border-radius: 9px;
            padding: 11px;
            margin-bottom: 14px;
        }

        textarea.form-control {
            min-height: 85px;
        }

        .btn-submit {
            width: 100%;
            background: #347bd0;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-submit:hover {
            background: #245fa9;
            color: white;
        }

        .endpoint {
            background: rgba(0, 0, 0, 0.07);
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .status-message {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            display: none;
            overflow-wrap: anywhere;
        }

        .status-success {
            display: block;
            background: #d1e7dd;
            color: #0f5132;
        }

        .status-error {
            display: block;
            background: #f8d7da;
            color: #842029;
        }

        .status-info {
            display: block;
            background: #cff4fc;
            color: #055160;
        }

        .product-item {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
        }

        .small-info {
            font-size: 13px;
            margin-top: -8px;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }

            .content-card {
                padding: 18px;
            }

            .weather-banner {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-main">

    <h2>Latihan Mandiri</h2>

    <!-- INFORMASI CUACA -->
    <section class="weather-banner">
        <h5>Informasi Cuaca Jakarta</h5>
        <h3>Selamat Datang di Latihan Mandiri</h3>
        <p class="mb-0">
            Silakan isi formulir pesanan dan gunakan REST API produk.
        </p>
    </section>

    <div class="row g-4">

        <!-- FORM PESANAN -->
        <div class="col-lg-7">

            <section class="content-card">

                <h3>Form Pesanan</h3>

                <form id="orderForm">

                    <!-- NAMA -->
                    <label for="customer_name" class="form-label">
                        Nama Pelanggan
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="customer_name"
                        name="customer_name"
                        maxlength="255"
                        required
                    >

                    <!-- EMAIL -->
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        maxlength="255"
                        required
                    >

                    <!-- ALAMAT -->
                    <label for="address" class="form-label">
                        Alamat
                    </label>

                    <textarea
                        class="form-control"
                        id="address"
                        name="address"
                        required
                    ></textarea>

                    <!-- PROVINSI -->
                    <label for="province" class="form-label">
                        Provinsi
                    </label>

                    <select
                        class="form-select"
                        id="province"
                        required
                    >
                        <option value="">Memuat provinsi...</option>
                    </select>

                    <input
                        type="hidden"
                        id="province_code"
                        name="province_code"
                    >

                    <input
                        type="hidden"
                        id="province_name"
                        name="province_name"
                    >

                    <div id="provinceInfo" class="small-info">
                        Menunggu data provinsi...
                    </div>

                    <!-- KABUPATEN/KOTA -->
                    <label for="regency" class="form-label">
                        Kabupaten/Kota
                    </label>

                    <select
                        class="form-select"
                        id="regency"
                        required
                        disabled
                    >
                        <option value="">Pilih provinsi dahulu</option>
                    </select>

                    <input
                        type="hidden"
                        id="city_code"
                        name="city_code"
                    >

                    <input
                        type="hidden"
                        id="city_name"
                        name="city_name"
                    >

                    <div id="cityInfo" class="small-info">
                        Pilih provinsi terlebih dahulu.
                    </div>

                    <!-- JUMLAH PESANAN -->
                    <label for="quantity" class="form-label">
                        Jumlah Pesanan
                    </label>

                    <input
                        type="number"
                        class="form-control"
                        id="quantity"
                        name="quantity"
                        min="1"
                        max="100000"
                        required
                    >

                    <!-- CATATAN -->
                    <label for="notes" class="form-label">
                        Catatan
                    </label>

                    <textarea
                        class="form-control"
                        id="notes"
                        name="notes"
                    ></textarea>

                    <button
                        type="submit"
                        class="btn-submit"
                        id="submitButton"
                    >
                        Kirim Pesanan
                    </button>

                </form>

                <div
                    id="orderMessage"
                    class="status-message"
                    role="alert"
                    aria-live="polite"
                ></div>

            </section>

        </div>

        <!-- REST API PRODUK -->
        <div class="col-lg-5">

            <section class="content-card">

                <h3>REST API Produk</h3>

                <p>
                    API produk menyediakan lima endpoint CRUD.
                </p>

                <ul>
                    <li>GET - Menampilkan produk.</li>
                    <li>POST - Menambahkan produk.</li>
                    <li>GET - Menampilkan detail produk.</li>
                    <li>PUT - Memperbarui produk.</li>
                    <li>DELETE - Menghapus produk.</li>
                </ul>

                <hr>

                <h5>Endpoint API</h5>

                <div class="endpoint">
                    <strong>GET</strong>
                    <code>/api/products</code>
                </div>

                <div class="endpoint">
                    <strong>GET</strong>
                    <code>/api/products?search=laptop</code>
                </div>

                <hr>

                <!-- PENCARIAN PRODUK -->
                <h5>Cari Produk</h5>

                <form id="productSearchForm">

                    <input
                        type="search"
                        class="form-control"
                        id="productSearch"
                        placeholder="Masukkan nama produk..."
                    >

                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="searchButton"
                    >
                        Cari Produk
                    </button>

                </form>

                <div
                    id="productMessage"
                    class="status-message"
                    role="status"
                ></div>

                <div id="productResults"></div>

                <hr>

                <h5>Pengujian API</h5>

                <p>
                    Gunakan Postman untuk menguji seluruh endpoint
                    dan validasi REST API.
                </p>

                <a
                    href="https://www.postman.com/downloads/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline-primary"
                >
                    Informasi Postman
                </a>

            </section>

        </div>

    </div>

</div>

<script>
"use strict";

/* =====================================
   KONFIGURASI API
===================================== */

const API = {
    provinces: "{{ url('/api/wilayah/provinces') }}",

    regencies: "{{ url('/api/wilayah/regencies') }}",

    orders: "{{ url('/api/orders') }}",

    products: "{{ url('/api/products') }}"
};


/* =====================================
   ELEMEN HTML
===================================== */

const provinceSelect = document.getElementById('province');

const regencySelect = document.getElementById('regency');

const provinceCode = document.getElementById('province_code');

const provinceName = document.getElementById('province_name');

const cityCode = document.getElementById('city_code');

const cityName = document.getElementById('city_name');

const provinceInfo = document.getElementById('provinceInfo');

const cityInfo = document.getElementById('cityInfo');


/* =====================================
   FUNGSI MENGAMBIL DATA JSON
===================================== */

async function fetchJSON(url, options = {}) {

    const response = await fetch(url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            ...(options.body ? {
                'Content-Type': 'application/json'
            } : {}),
            ...options.headers
        }
    });

    let result;

    try {
        result = await response.json();
    } catch {
        throw new Error(
            'Server tidak mengembalikan format JSON yang valid.'
        );
    }

    if (!response.ok) {

        const errors = result.errors
            ? Object.values(result.errors).flat().join(' ')
            : result.message;

        throw new Error(
            errors || `HTTP Error ${response.status}`
        );
    }

    return result;
}


/* =====================================
   MENGAMBIL ARRAY DATA API
===================================== */

function extractArray(result) {

    if (Array.isArray(result)) {
        return result;
    }

    if (Array.isArray(result.data)) {
        return result.data;
    }

    if (
        result.data &&
        Array.isArray(result.data.data)
    ) {
        return result.data.data;
    }

    return [];
}


/* =====================================
   MEMUAT PROVINSI INDONESIA
===================================== */

async function loadProvinces() {

    provinceSelect.disabled = true;

    provinceSelect.innerHTML =
        '<option value="">Memuat provinsi...</option>';

    provinceInfo.textContent = 'Mengambil data provinsi...';

    try {

        const result = await fetchJSON(API.provinces);

        const provinces = extractArray(result);

        if (provinces.length === 0) {
            throw new Error('Data provinsi kosong.');
        }

        provinceSelect.innerHTML =
            '<option value="">Pilih Provinsi</option>';

        provinces.forEach(item => {

            if (!item.code || !item.name) {
                return;
            }

            const option = document.createElement('option');

            option.value = String(item.code);

            option.textContent = item.name;

            option.dataset.name = item.name;

            provinceSelect.appendChild(option);

        });

        provinceSelect.disabled = false;

        provinceInfo.textContent =
            `${provinces.length} provinsi berhasil dimuat.`;

        /*
         * Default pilihan DKI Jakarta.
         * Seluruh provinsi tetap tersedia.
         */

        const jakarta = Array.from(
            provinceSelect.options
        ).find(option => option.value === '31');

        if (jakarta) {

            provinceSelect.value = '31';

            await loadRegencies('31');

        }

    } catch (error) {

        provinceSelect.innerHTML =
            '<option value="">Gagal memuat provinsi</option>';

        provinceInfo.textContent =
            'Gagal memuat provinsi: ' + error.message;

        console.error('Province Error:', error);

    }
}


/* =====================================
   MEMUAT KABUPATEN / KOTA
===================================== */

async function loadRegencies(code) {

    regencySelect.disabled = true;

    regencySelect.innerHTML =
        '<option value="">Memuat kabupaten/kota...</option>';

    cityCode.value = '';

    cityName.value = '';

    const selectedProvince =
        provinceSelect.options[provinceSelect.selectedIndex];

    provinceCode.value = code;

    provinceName.value =
        selectedProvince?.dataset.name || '';

    cityInfo.textContent =
        'Mengambil data kabupaten/kota...';

    try {

        const result = await fetchJSON(
            `${API.regencies}/${encodeURIComponent(code)}`
        );

        const regencies = extractArray(result);

        if (regencies.length === 0) {
            throw new Error(
                'Data kabupaten/kota tidak ditemukan.'
            );
        }

        regencySelect.innerHTML =
            '<option value="">Pilih Kabupaten/Kota</option>';

        regencies.forEach(item => {

            if (!item.code || !item.name) {
                return;
            }

            const option = document.createElement('option');

            option.value = String(item.code);

            option.textContent = item.name;

            option.dataset.name = item.name;

            regencySelect.appendChild(option);

        });

        regencySelect.disabled = false;

        cityInfo.textContent =
            `${regencies.length} kabupaten/kota berhasil dimuat.`;

    } catch (error) {

        regencySelect.innerHTML =
            '<option value="">Gagal memuat kabupaten/kota</option>';

        cityInfo.textContent =
            'Gagal memuat kabupaten/kota: ' + error.message;

        console.error('Regency Error:', error);

    }

}


/* =====================================
   EVENT PILIH PROVINSI
===================================== */

provinceSelect.addEventListener('change', async function () {

    const option = this.options[this.selectedIndex];

    provinceCode.value = this.value;

    provinceName.value =
        option.dataset.name || '';

    cityCode.value = '';

    cityName.value = '';

    if (!this.value) {

        regencySelect.disabled = true;

        regencySelect.innerHTML =
            '<option value="">Pilih provinsi dahulu</option>';

        cityInfo.textContent =
            'Pilih provinsi terlebih dahulu.';

        return;
    }

    await loadRegencies(this.value);

});


/* =====================================
   EVENT PILIH KABUPATEN / KOTA
===================================== */

regencySelect.addEventListener('change', function () {

    const option = this.options[this.selectedIndex];

    cityCode.value = this.value;

    cityName.value =
        option.dataset.name || '';

});


/* =====================================
   KIRIM PESANAN KE LARAVEL
===================================== */

document.getElementById('orderForm')
.addEventListener('submit', async function (event) {

    event.preventDefault();

    const button = document.getElementById('submitButton');

    const message = document.getElementById('orderMessage');

    message.className = 'status-message';

    message.textContent = '';

    /*
     * Pastikan pilihan wilayah sudah lengkap.
     */

    if (
        !provinceCode.value ||
        !provinceName.value ||
        !cityCode.value ||
        !cityName.value
    ) {

        message.className =
            'status-message status-error';

        message.textContent =
            'Silakan pilih provinsi dan kabupaten/kota terlebih dahulu.';

        return;
    }

    const payload = {

        customer_name:
            document.getElementById('customer_name').value.trim(),

        email:
            document.getElementById('email').value.trim(),

        address:
            document.getElementById('address').value.trim(),

        province_code:
            provinceCode.value,

        province_name:
            provinceName.value,

        city_code:
            cityCode.value,

        city_name:
            cityName.value,

        quantity:
            Number(document.getElementById('quantity').value),

        notes:
            document.getElementById('notes').value.trim()

    };

    button.disabled = true;

    button.textContent = 'Mengirim pesanan...';

    message.className =
        'status-message status-info';

    message.textContent =
        'Sedang menyimpan pesanan ke database...';

    try {

        const result = await fetchJSON(API.orders, {

            method: 'POST',

            body: JSON.stringify(payload)

        });

        message.className =
            'status-message status-success';

        message.textContent =
            `${result.message} ID Pesanan: ${result.data?.id ?? '-'}`;

        this.reset();

        /*
         * Kembalikan pilihan wilayah ke DKI Jakarta.
         */

        await loadProvinces();

    } catch (error) {

        message.className =
            'status-message status-error';

        message.textContent =
            'Gagal menyimpan pesanan: ' + error.message;

        console.error('Order Error:', error);

    } finally {

        button.disabled = false;

        button.textContent = 'Kirim Pesanan';

    }

});


/* =====================================
   PENCARIAN PRODUK
===================================== */

document.getElementById('productSearchForm')
.addEventListener('submit', async function (event) {

    event.preventDefault();

    const keyword =
        document.getElementById('productSearch').value.trim();

    const button =
        document.getElementById('searchButton');

    const message =
        document.getElementById('productMessage');

    const results =
        document.getElementById('productResults');

    results.replaceChildren();

    message.className = 'status-message';

    if (!keyword) {

        message.className =
            'status-message status-error';

        message.textContent =
            'Masukkan nama produk terlebih dahulu.';

        return;
    }

    button.disabled = true;

    button.textContent = 'Mencari...';

    try {

        const result = await fetchJSON(
            `${API.products}?search=${encodeURIComponent(keyword)}`
        );

        const products = extractArray(result);

        if (products.length === 0) {

            message.className =
                'status-message status-info';

            message.textContent =
                'Belum ada produk yang ditemukan.';

            return;
        }

        message.className =
            'status-message status-success';

        message.textContent =
            `${products.length} produk ditemukan.`;

        products.forEach(product => {

            const card = document.createElement('div');

            card.className = 'product-item';

            const title = document.createElement('strong');

            title.textContent =
                product.name || product.nama || product.title || 'Produk';

            const detail = document.createElement('p');

            detail.className = 'mb-0';

            detail.textContent =
                'Harga: ' +
                (product.price ?? product.harga ?? 'Tidak tersedia');

            card.appendChild(title);

            card.appendChild(detail);

            results.appendChild(card);

        });

    } catch (error) {

        message.className =
            'status-message status-error';

        message.textContent =
            'Pencarian produk gagal: ' + error.message;

        console.error('Product Error:', error);

    } finally {

        button.disabled = false;

        button.textContent = 'Cari Produk';

    }

});


/* =====================================
   JALANKAN SAAT HALAMAN DIBUKA
===================================== */

document.addEventListener('DOMContentLoaded', function () {

    loadProvinces();

});

</script>

</body>
</html>

# 📚 Knowledge Base — Dashboard Agro-Klimatologi BMKG Sumatera Utara

> Dokumen ini adalah panduan lengkap untuk memahami, memelihara, dan mengembangkan aplikasi ini.
> Terakhir diperbarui: 26 Februari 2026.

---

## 1. Gambaran Umum Aplikasi

**Apa ini?**
Sebuah dashboard web **single-page** yang menampilkan data iklim (curah hujan, suhu, kelembapan) untuk wilayah-wilayah di Sumatera Utara. Dashboard ini juga memberikan **rekomendasi tanam komoditas pertanian** berdasarkan data iklim bulanan.

**Siapa penggunanya?**
Petugas BMKG Sumatera Utara dan petani/penyuluh pertanian yang ingin mengetahui kondisi iklim dan kesesuaian tanam.

**Fitur utama:**
1. **Filter interaktif** — pilih wilayah, parameter iklim, dan tahun
2. **Perbandingan wilayah** — bandingkan 2 kabupaten secara berdampingan
3. **Peta Leaflet** — visualisasi lokasi dengan marker + popup info
4. **3 Chart** — line chart (tren vs normal), bar chart, area chart
5. **Rekomendasi tanam** — 9 komoditas dievaluasi berdasarkan 3 parameter iklim
6. **Tabel analisis detail** — evaluasi kelayakan per komoditas
7. **Tips perawatan lahan** — saran berdasarkan curah hujan bulan terpilih
8. **Mode inklusif** — mode ramah buta warna (toggle di navbar)
9. **Ekspor PDF** — menggunakan `window.print()` dengan CSS `@media print`

---

## 2. Arsitektur & Alur Data

```
┌─────────────────────────────────────────────────────────┐
│                     BROWSER (Client)                     │
│                                                          │
│  dashboard.blade.php                                     │
│  ├── Form Filter (GET /)                                 │
│  ├── Leaflet Map                                         │
│  ├── Chart.js (line, bar, area)                          │
│  ├── Rekomendasi Tanam (JS logic)                        │
│  └── Tabel Analisis Detail                               │
└──────────────────────┬───────────────────────────────────┘
                       │ HTTP GET /?kabupaten=X&tahun=Y&parameter=Z
                       ▼
┌──────────────────────────────────────────────────────────┐
│                    LARAVEL BACKEND                        │
│                                                          │
│  routes/web.php                                          │
│    Route::get('/', [IklimController::class, 'index'])    │
│                                                          │
│  IklimController@index                                   │
│    1. Baca filter dari request                           │
│    2. Query data bulanan tahun terpilih ($dataRaw)       │
│    3. Query data pembanding ($dataPembanding)            │
│    4. Query baseline normal 2015-2025 ($rataSeluruhTahun)│
│    5. Hitung lokasi peta ($lokasiTerpilih)               │
│    6. Return view('dashboard', compact(...))             │
│                                                          │
│  Model: App\Models\Iklim                                 │
│    Tabel: iklim                                          │
└──────────────────────┬───────────────────────────────────┘
                       │
                       ▼
┌──────────────────────────────────────────────────────────┐
│                    MySQL / MariaDB                        │
│  Database: dashboardbmkg                                 │
│  Tabel: iklim (27.303 baris data harian 2015-2025)       │
│  Sumber: database/data/Iklim_sumut.csv                   │
└──────────────────────────────────────────────────────────┘
```

**PENTING:** Tidak ada REST API. Semua data mengalir langsung dari Controller → Blade View → JavaScript (inline).

---

## 3. Struktur File Penting

```
dashboard-iklim-bmkg/
│
├── app/
│   ├── Http/Controllers/
│   │   └── IklimController.php      ← OTAK utama: semua query & logic
│   └── Models/
│       └── Iklim.php                ← Model Eloquent untuk tabel iklim
│
├── database/
│   ├── data/
│   │   └── Iklim_sumut.csv         ← Sumber data CSV (27.408 baris)
│   ├── migrations/
│   │   └── 2026_01_27_042028_create_iklim_table.php  ← Schema tabel
│   └── seeders/
│       ├── DatabaseSeeder.php       ← Panggil IklimSeeder + buat user admin
│       └── IklimSeeder.php          ← Import CSV ke database
│
├── resources/views/
│   └── dashboard.blade.php          ← SATU-SATUNYA halaman (602 baris)
│
├── routes/
│   └── web.php                      ← Satu route: GET /
│
├── .env                             ← Konfigurasi database & app
├── composer.json                    ← Dependency PHP + script dev/test
├── package.json                     ← Dependency JS (Vite, Tailwind)
└── vite.config.js                   ← Build config frontend
```

---

## 4. Database Schema

### Tabel `iklim`

| Kolom        | Tipe             | Keterangan                                |
|-------------|------------------|-------------------------------------------|
| id          | bigint (PK, AI)  | Primary key auto-increment               |
| tanggal     | date             | Tanggal pengukuran (2015-01-01 s/d 2025) |
| kabupaten   | varchar(255)     | Nama kabupaten/kota                       |
| curah_hujan | float            | Curah hujan harian (mm). Default: 0       |
| suhu        | float            | Suhu udara (°C). Default: 0               |
| kelembapan  | float            | Kelembapan udara (%). Default: 0          |
| wilayah     | varchar(255)     | Nama wilayah (nullable, isinya = kabupaten)|
| lat         | decimal(10,6)    | Latitude koordinat                        |
| lng         | decimal(10,6)    | Longitude koordinat                       |
| created_at  | timestamp        | Auto-filled Laravel                       |
| updated_at  | timestamp        | Auto-filled Laravel                       |

**Data CSV:** Format header → `tanggal,kabupaten,curah_hujan,suhu,kelembapan,wilayah,lat,lng`

**Wilayah yang tersedia dalam data:**
- Deli Serdang, Kab Padang Lawas Utara, Medan (2 lokasi), Kab Nias, Tapanuli Tengah, Tapanuli Utara, dan lainnya.

---

## 5. Controller — Penjelasan Detail

File: `app/Http/Controllers/IklimController.php`

### Input (dari GET request)

| Parameter   | Default          | Contoh Value                  |
|------------|------------------|-------------------------------|
| kabupaten  | "Semua Wilayah"  | "Deli Serdang", "Medan"       |
| kabupaten2 | "None"           | "Tapanuli Utara" (pembanding) |
| tahun      | "2023"           | "2020", "2025"                |
| parameter  | "curah_hujan"    | "suhu", "kelembapan"          |

### Query yang Dijalankan

#### A. Data Bulanan Tahun Terpilih (`$dataRaw`)
```sql
-- Jika parameter = curah_hujan:
SELECT MONTH(tanggal) as bulan, SUM(curah_hujan) as nilai
FROM iklim WHERE YEAR(tanggal) = 2023
GROUP BY bulan ORDER BY bulan;

-- Jika parameter = suhu atau kelembapan:
SELECT MONTH(tanggal) as bulan, AVG(suhu) as nilai
FROM iklim WHERE YEAR(tanggal) = 2023
GROUP BY bulan ORDER BY bulan;
```
> ⚠️ **ATURAN KRITIS**: Curah hujan selalu di-**SUM** per bulan (total mm bulanan). Suhu & kelembapan selalu di-**AVG** (rata-rata). Jangan pernah tukar!

#### B. Data Pembanding (`$dataPembanding`)
Query sama seperti A, tapi untuk kabupaten kedua. Hanya dijalankan jika `kabupaten2 !== 'None'`.

#### C. Baseline Normal 2015-2025 (`$rataSeluruhTahun`)
```sql
-- Curah hujan (2 tahap):
-- Tahap 1: SUM per bulan per tahun
-- Tahap 2: AVG dari SUM tersebut antar tahun
SELECT bln as bulan, AVG(total_bulanan) as rata_rata
FROM (
    SELECT YEAR(tanggal) as thn, MONTH(tanggal) as bln, SUM(curah_hujan) as total_bulanan
    FROM iklim WHERE YEAR(tanggal) BETWEEN 2015 AND 2025
    GROUP BY thn, bln
) as sub
GROUP BY bln ORDER BY bln;

-- Suhu/kelembapan (langsung AVG):
SELECT MONTH(tanggal) as bulan, AVG(suhu) as rata_rata
FROM iklim WHERE YEAR(tanggal) BETWEEN 2015 AND 2025
GROUP BY bulan ORDER BY bulan;
```

#### D. Lokasi Peta (`$lokasiTerpilih`)
- "Semua Wilayah" → pusat Sumut: lat 2.1154, lng 99.5451
- Kabupaten spesifik → ambil lat/lng dari row pertama yang cocok

### Output ke View
```php
compact(
    'dataRaw',            // Data bulanan tahun terpilih (12 bulan)
    'dataPembanding',     // Data bulanan kabupaten pembanding
    'rataSeluruhTahun',   // Baseline normal 2015-2025
    'daftarKabupaten',    // List kabupaten untuk dropdown
    'daftarTahun',        // List tahun untuk dropdown
    'kabupaten',          // Kabupaten terpilih
    'kabupaten2',         // Kabupaten pembanding
    'tahun',              // Tahun terpilih
    'parameter',          // Parameter terpilih
    'lokasiTerpilih',     // Koordinat untuk peta
    'rataTahunanIni'      // Rata-rata tahunan untuk widget
)
```

---

## 6. Frontend — Penjelasan Detail

File: `resources/views/dashboard.blade.php` (603 baris, single file)

### Struktur Layout

```
┌─ NAVBAR ──────────────────────────────────────────┐
│  Logo BMKG | Judul     [Mode Inklusif] [Ekspor]   │
├───────────────────────────────────────────────────-┤
│  FILTER BAR                                        │
│  [Wilayah▼] [Pembanding▼] [Parameter▼] [Tahun▼]   │
│  [PROSES]  │ Rerata Tahunan: 123.4 mm │            │
├───────────────────────────────────────────────────-┤
│  COL-7              │  COL-5                        │
│  ┌────────────┐     │  ┌──────────────────┐         │
│  │   LEAFLET  │     │  │ REKOMENDASI TANAM│         │
│  │    MAP     │     │  │  🌾🌽🥔☕🌶️🧅🌴🥜🫛 │         │
│  └────────────┘     │  └──────────────────┘         │
│  [Max] [Min] [S.F]  │  ┌──────────────────┐         │
│                      │  │ CHART: Tren vs   │         │
│                      │  │ Normal (line,    │         │
│                      │  │ bar, area)       │         │
│                      │  └──────────────────┘         │
├───────────────────────────────────────────────────-┤
│  COL-4              │  COL-8                        │
│  Tips Keamanan      │  TABEL ANALISIS DETAIL         │
│  + Saran Perawatan  │  (9 komoditas × 3 parameter)  │
├───────────────────────────────────────────────────-┤
│  FOOTER BMKG                                        │
└───────────────────────────────────────────────────-┘
```

### Library yang Digunakan (CDN)

| Library          | Versi  | Kegunaan                      |
|-----------------|--------|-------------------------------|
| Bootstrap       | 5.3.0  | Layout grid, utility classes  |
| Leaflet         | 1.9.4  | Peta interaktif               |
| Chart.js        | latest | Grafik (line, bar, area)      |
| Font Awesome    | 6.4.0  | Ikon (fas fa-*)               |

> **Catatan**: Tailwind juga di-install via Vite tapi **tidak dipakai di dashboard.blade.php**. Dashboard sepenuhnya pakai Bootstrap + CSS custom inline.

### Data Flow: PHP → JavaScript

Data dari controller disisipkan ke JavaScript inline menggunakan Blade `@foreach`:

```javascript
// Array 12 bulan diisi dari PHP
const dataValues = new Array(12).fill(0);
@foreach($dataRaw as $item)
    dataValues[{{ $item->bulan - 1 }}] = {{ number_format($item->nilai, 2, '.', '') }};
@endforeach
```

Variabel JavaScript utama:

| Variabel       | Isi                                              |
|---------------|--------------------------------------------------|
| `dataValues`  | Data bulanan parameter terpilih (12 angka)       |
| `dataNormal`  | Baseline normal 2015-2025 (12 angka)             |
| `dataCompare` | Data bulanan kabupaten pembanding (12 angka)     |
| `dataHujan`   | Data curah hujan (real jika parameter=curah_hujan, else default 150) |
| `dataSuhu`    | Data suhu (real jika parameter=suhu, else default 27) |
| `dataLembap`  | Data kelembapan (real jika parameter=kelembapan, else default 80) |

### Logika Rekomendasi Tanam (JavaScript)

Setiap komoditas punya **3 syarat** yang harus terpenuhi **bersamaan**:

| Komoditas | Hujan (mm/bulan) | Suhu (°C)  | Kelembapan (%) |
|-----------|:-----------------:|:----------:|:--------------:|
| 🌾 Padi    | 150 – 450        | 24 – 29   | 70 – 90        |
| 🌽 Jagung  | 80 – 200         | 23 – 30   | 60 – 80        |
| 🥔 Jahe    | 150 – 300        | 20 – 28   | 60 – 85        |
| ☕ Kopi    | 125 – 250        | 18 – 26   | 70 – 85        |
| 🌶️ Cabai   | 100 – 200        | 24 – 28   | 60 – 80        |
| 🧅 Bawang  | 80 – 150         | 25 – 32   | 60 – 75        |
| 🌴 Sawit   | 150 – 350        | 25 – 30   | 80 – 90        |
| 🥜 Kacang  | 70 – 150         | 23 – 28   | 65 – 80        |
| 🫛 Kedelai | 100 – 200        | 25 – 30   | 60 – 75        |

> **PENTING**: Jika user hanya memilih 1 parameter (misal curah_hujan), maka parameter lain diisi **default** (suhu=27°C, kelembapan=80%). Ini berarti evaluasi tidak 100% akurat karena 2 parameter lainnya pakai angka tebakan, bukan data real.

### Tips Perawatan Berdasarkan Curah Hujan

| Kondisi Hujan  | Threshold | Saran                               |
|---------------|-----------|--------------------------------------|
| Hujan deras   | > 200 mm  | Bersihkan parit, semprot fungisida, tunda pupuk |
| Kemarau       | < 60 mm   | Siapkan pompa air, mulsa, cek hama   |
| Normal        | 60-200 mm | Waktu ideal tanam, sebar pupuk, cabut gulma |

### Mode Inklusif (Buta Warna)

Toggle `body.cb-active` mengubah:
- Warna chart: biru (#005AB5) dan merah (#DC3220) yang distinguishable oleh deuteranopia
- Badge sukses: kotak solid biru
- Badge gagal: outline dashed merah
- Contrast dinaikkan 15%

---

## 7. Cara Menjalankan

### Prasyarat
- PHP 8.2+
- Composer
- Node.js + npm
- MySQL/MariaDB (XAMPP)
- Database `dashboardbmkg` sudah dibuat

### Pertama Kali Setup
```bash
# 1. Install dependency
composer install
npm install

# 2. Copy environment (jika belum ada)
cp .env.example .env
php artisan key:generate

# 3. Buat database di phpMyAdmin: dashboardbmkg

# 4. Migrasi + seed data
php artisan migrate:fresh --seed

# 5. Build frontend
npm run build
```

### Development Sehari-hari
```bash
# Jalankan semua sekaligus (server + vite + queue + logs)
composer run dev

# Atau manual:
php artisan serve          # Backend di http://localhost:8000
npm run dev                # Vite dev server (hot reload CSS/JS)
```

### Jalankan Tests
```bash
composer run test
# atau langsung:
php artisan test
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

---

## 8. Masalah yang Sudah Diketahui

### 🔴 Kritis

| #  | Masalah | File | Detail |
|----|---------|------|--------|
| 1  | **Data rekomendasi tidak akurat** | dashboard.blade.php | Jika user pilih parameter "curah_hujan", data suhu dan kelembapan diisi default (27°C / 80%), bukan data real. Evaluasi 3-parameter jadi tidak valid. |
| 2  | **Model cast tidak lengkap** | Iklim.php | `curah_hujan`, `suhu`, `kelembapan` bertipe float di DB tapi tidak ada cast di model. Tambahkan `'curah_hujan' => 'float'` dst. |

### 🟡 Sedang

| #  | Masalah | File | Detail |
|----|---------|------|--------|
| 3  | **Potensi SQL injection** | IklimController.php | `$kabupaten` dimasukkan ke raw SQL tanpa binding di subquery curah hujan baseline. Gunakan `mergeBindings` + `?` placeholder. |
| 4  | **Tidak ada input validation** | IklimController.php | `$request->kabupaten` tidak divalidasi. User bisa kirim value apapun. |
| 5  | **Kolom `wilayah` redundan** | Migration + Seeder | Kolom `wilayah` isinya selalu = `kabupaten`. Belum dipakai di controller/view. |
| 6  | **Seeder lambat** | IklimSeeder.php | Insert 27.000+ baris satu per satu (~7 detik). Bisa dioptimasi pakai bulk insert/chunk. |

### 🟢 Minor

| #  | Masalah | File | Detail |
|----|---------|------|--------|
| 7  | **Tidak ada caching** | IklimController.php | Baseline 2015-2025 jarang berubah tapi dihitung ulang setiap request. |
| 8  | **Semua di satu file** | dashboard.blade.php | 603 baris HTML+CSS+JS dalam satu file. Susah maintain. |
| 9  | **Tailwind tidak terpakai** | app.css, vite.config | Di-install tapi dashboard.blade.php pakai Bootstrap CDN + inline CSS. |
| 10 | **Tidak ada error page** | — | Tidak ada custom 404/500 page. |
| 11 | **Tidak ada index di tabel** | Migration | Kolom `kabupaten`, `tanggal` sering di-query tapi tidak diindeks. |

---

## 9. Panduan Pengembangan

### A. Menambah Parameter Iklim Baru (misal: kecepatan_angin)

1. **Migration** — Tambah kolom baru:
   ```php
   $table->float('kecepatan_angin')->default(0);
   ```
2. **Model** — Masukkan ke `$fillable` dan `$casts`
3. **CSV** — Tambah kolom di CSV + update `IklimSeeder.php`
4. **Controller** — Tambah di logika `$fungsiAgregat` (pilih AVG atau SUM)
5. **View** — Tambah option di dropdown parameter + update logic JS

### B. Menambah Komoditas Baru

Tambahkan di array `crops` pada `dashboard.blade.php`:
```javascript
{ name: "Tomat", minH: 100, maxH: 200, minT: 20, maxT: 27,
  minL: 60, maxL: 80, icon: "🍅", rec_ok: "Kondisi ideal untuk tomat." }
```

### C. Mengubah Sumber Data (misal: dari API)

1. Buat command: `php artisan make:command FetchIklimData`
2. Panggil API BMKG di command tersebut
3. Simpan ke tabel `iklim` (format sama)
4. Schedule di `routes/console.php`

### D. Memisahkan View Menjadi Komponen

```
resources/views/
├── dashboard.blade.php              ← layout utama
├── components/
│   ├── filter-bar.blade.php         ← form filter
│   ├── map-section.blade.php        ← peta leaflet
│   ├── chart-section.blade.php      ← grafik
│   ├── recommendation.blade.php     ← rekomendasi tanam
│   └── analysis-table.blade.php     ← tabel detail
└── layouts/
    └── app.blade.php                ← layout base
```

### E. Menambah REST API (untuk mobile app / integrasi)

```php
// routes/api.php
Route::get('/api/iklim', [IklimApiController::class, 'index']);
Route::get('/api/iklim/{kabupaten}', [IklimApiController::class, 'show']);
```

---

## 10. Branding & Desain

### Warna BMKG
```css
--bmkg-navy: #003366;   /* Background navbar, teks utama */
--bmkg-blue: #0066cc;   /* Border, aksen, chart default */
--bg:        #f8fafc;   /* Background body */
--success:   #28a745;   /* Badge/card cocok tanam */
```

### Warna Aman Buta Warna
```css
--cb-blue: #005AB5;     /* Menggantikan hijau di mode inklusif */
--cb-red:  #DC3220;     /* Menggantikan merah standar */
```

### Chart Color Scheme
| Mode Normal | Warna                  | Kegunaan          |
|------------|------------------------|--------------------|
| Curah hujan| #0066cc (biru)         | Data utama         |
| Suhu       | #ef4444 (merah)        | Data utama         |
| Kelembapan | #10b981 (hijau)        | Data utama         |
| Normal     | #10b981 + dashed       | Baseline           |
| Pembanding | #ef4444 + dashed dots  | Kabupaten kedua    |

---

## 11. Perintah Berguna

```bash
# Cek jumlah data di database
php artisan tinker --execute="echo DB::table('iklim')->count();"

# Cek struktur tabel
php artisan tinker --execute="print_r(DB::select('SHOW COLUMNS FROM iklim'));"

# Cek kabupaten yang tersedia
php artisan tinker --execute="print_r(DB::table('iklim')->select('kabupaten')->distinct()->pluck('kabupaten')->toArray());"

# Cek range tahun data
php artisan tinker --execute="echo DB::table('iklim')->selectRaw('MIN(tanggal), MAX(tanggal)')->first()->{'MIN(tanggal)'};"

# Format kode PHP
./vendor/bin/pint

# Clear semua cache
php artisan optimize:clear
```

---

## 12. Dependency & Versi

### Backend (composer.json)
| Package           | Versi    |
|-------------------|----------|
| PHP               | ^8.2     |
| Laravel Framework | ^12.0    |
| Laravel Tinker    | ^2.10.1  |
| PHPUnit           | ^11.5.3  |
| Laravel Pint      | ^1.24    |
| Laravel Pail      | ^1.2.2   |

### Frontend (package.json)
| Package              | Versi   |
|----------------------|---------|
| Vite                 | ^7.0.7  |
| Tailwind CSS         | ^4.0.0  |
| @tailwindcss/vite    | ^4.0.0  |
| laravel-vite-plugin  | ^2.0.0  |
| Axios                | ^1.11.0 |
| Concurrently         | ^9.0.1  |

### CDN (di dashboard.blade.php)
| Library        | Versi   | URL                                           |
|---------------|---------|-----------------------------------------------|
| Bootstrap CSS | 5.3.0   | cdn.jsdelivr.net/npm/bootstrap@5.3.0          |
| Leaflet CSS   | 1.9.4   | unpkg.com/leaflet@1.9.4                       |
| Leaflet JS    | 1.9.4   | unpkg.com/leaflet@1.9.4                       |
| Font Awesome  | 6.4.0   | cdnjs.cloudflare.com/ajax/libs/font-awesome   |
| Chart.js      | latest  | cdn.jsdelivr.net/npm/chart.js                 |

---

## 13. Environment (.env)

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dashboardbmkg
DB_USERNAME=root
DB_PASSWORD=            ← kosong (XAMPP default)

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

> **Catatan**: SESSION, CACHE, dan QUEUE semua pakai database. Pastikan migration `create_cache_table` dan `create_jobs_table` sudah dijalankan.

---

## 14. Glosarium Istilah

| Istilah             | Arti                                                              |
|---------------------|-------------------------------------------------------------------|
| Curah Hujan         | Total air hujan yang turun (mm). Di-SUM per bulan.               |
| Suhu                | Temperatur udara rata-rata (°C). Di-AVG.                        |
| Kelembapan          | Persentase uap air di udara (%). Di-AVG.                        |
| Baseline / Normal   | Rata-rata iklim selama 2015-2025 sebagai pembanding.            |
| S. Ferguson (B/K)   | Indeks Schmidt-Ferguson: jumlah Bulan Basah vs Bulan Kering.     |
| Bulan Basah         | Curah hujan > 100 mm/bulan.                                     |
| Bulan Kering        | Curah hujan < 60 mm/bulan.                                      |
| Mode Inklusif       | Tampilan ramah buta warna (deuteranopia).                       |
| Komoditas           | Jenis tanaman pertanian (padi, jagung, kopi, dll).              |
| Syarat Kementan     | Standar kesesuaian iklim per komoditas dari Kementerian Pertanian.|

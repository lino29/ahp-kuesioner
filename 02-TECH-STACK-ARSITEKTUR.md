# Tech Stack dan Arsitektur Sistem

## 1. Prinsip Pemilihan

Tech stack dipilih berdasarkan:

- mudah dieksekusi dan dipelihara oleh AI coding agent;
- pola folder dan konvensi yang kuat;
- kompatibel dengan shared hosting/VPS;
- mendukung form bertahap, autosave, dashboard, ekspor, dan perhitungan AHP;
- tidak menambah kompleksitas microservices yang belum diperlukan.

## 2. Stack Utama yang Direkomendasikan

| Lapisan | Teknologi | Keputusan |
|---|---|---|
| Backend | Laravel 13, PHP 8.3+ | Framework utama dan sumber aturan bisnis |
| Frontend | Vue 3 + TypeScript | Komponen form interaktif dan type safety |
| Bridge | Inertia.js 3 | Modern monolith tanpa API terpisah untuk UI utama |
| Build tool | Vite | Build frontend |
| Styling | Tailwind CSS 4 + design tokens | Migrasi visual dari prototipe secara konsisten |
| Database | MySQL 8.x | Kompatibel dengan banyak layanan hosting |
| Authentication | Laravel starter kit/Fortify | Login peneliti dan reset password |
| Authorization | Laravel Policies + role/permission | Admin, peneliti, reviewer |
| Queue | Database queue pada MVP | Email undangan dan pembuatan ekspor |
| Cache | Database/file pada MVP; Redis opsional | Dapat ditingkatkan tanpa mengubah domain |
| Testing backend | Pest atau PHPUnit | Feature, unit, dan integration test |
| Testing frontend | Vitest + Vue Test Utils | Komponen dan composable |
| E2E | Playwright | Alur responden dan admin |
| Code quality PHP | Laravel Pint + PHPStan/Larastan | Formatting dan static analysis |
| Code quality JS | ESLint + Prettier + vue-tsc | Lint, format, dan type check |
| CI | GitHub Actions | Test dan build otomatis |
| Deployment | Shared hosting/VPS | Build asset dilakukan di CI/lokal bila server tidak memiliki Node |

## 3. Alasan Arsitektur Modern Monolith

Aplikasi ini memiliki satu domain utama, transaksi data yang saling berkaitan, dan skala awal yang relatif terbatas. Modular monolith memberi manfaat:

- transaksi database sederhana;
- deployment satu aplikasi;
- autentikasi dan policy terpusat;
- AI Agent lebih mudah memahami lokasi controller, service, model, request, dan test;
- tidak memerlukan sinkronisasi data lintas layanan;
- mudah dipisah menjadi API pada masa depan bila benar-benar dibutuhkan.

## 4. Gambaran Arsitektur

```text
Browser Pakar / Browser Peneliti
              │
              ▼
       Inertia + Vue 3 UI
              │
              ▼
       Laravel Web Routes
              │
   ┌──────────┼───────────────┐
   ▼          ▼               ▼
Form Request  Policies      Controllers
   │          │               │
   └──────────┴───────┬───────┘
                      ▼
                Domain Services
       ┌──────────────┼───────────────┐
       ▼              ▼               ▼
Submission       AHP Analysis      Export/Report
Service          Services          Services
       │              │               │
       └──────────────┴───────┬───────┘
                              ▼
                    Eloquent Repositories
                              │
                              ▼
                           MySQL
```

## 5. Modul Aplikasi

### 5.1 Identity and Access

- login peneliti;
- pengelolaan pengguna;
- role dan permission;
- policy akses proyek;
- audit log.

### 5.2 Research Project

- identitas penelitian;
- peneliti dan institusi;
- konfigurasi kontak;
- status aktif/arsip;
- pengaturan ambang CR dan CVI.

### 5.3 Questionnaire Builder

- versi kuesioner;
- kategori aset;
- kriteria;
- pernyataan persetujuan;
- pernyataan penilaian umum;
- urutan tampilan;
- preview;
- publish dan archive.

### 5.4 Expert Invitation

- data pakar;
- kategori kompetensi;
- kategori yang ditugaskan;
- token undangan satu kali;
- masa berlaku;
- email undangan;
- status undangan.

### 5.5 Questionnaire Response

- profil pakar;
- persetujuan;
- validasi kriteria;
- perbandingan berpasangan;
- penilaian umum;
- konfirmasi akhir;
- autosave;
- resume;
- final submission;
- revision flow.

### 5.6 AHP Analysis

Pisahkan algoritma ke service yang deterministik dan dapat diuji:

- `PairwiseMatrixBuilder`;
- `PriorityVectorCalculator`;
- `ConsistencyCalculator`;
- `GroupJudgmentAggregator`;
- `AhpResultService`.

Algoritma minimum:

1. Bentuk matriks diagonal 1.
2. Untuk setiap pasangan, isi nilai `a_ij` dan reciprocal `a_ji = 1/a_ij`.
3. Hitung bobot dengan geometric mean atau principal eigenvector. Pilih satu metode dan dokumentasikan; rekomendasi MVP: geometric mean karena stabil dan sederhana diuji.
4. Normalisasi bobot hingga total = 1.
5. Hitung `lambda_max`.
6. Hitung `CI = (lambda_max - n)/(n - 1)`.
7. Hitung `CR = CI / RI`.
8. Status konsisten bila `CR <= threshold`, default 0,10.
9. Agregasi antarpakar menggunakan geometric mean pada setiap judgment (Aggregation of Individual Judgments/AIJ), kemudian hitung bobot kelompok.

Nilai Random Index yang dibutuhkan:

| n | RI |
|---:|---:|
| 1 | 0.00 |
| 2 | 0.00 |
| 3 | 0.58 |
| 4 | 0.90 |
| 5 | 1.12 |
| 6 | 1.24 |
| 7 | 1.32 |
| 8 | 1.41 |
| 9 | 1.45 |
| 10 | 1.49 |

### 5.7 Content Validity Analysis

- mapping default: SR dan R = relevan; KR dan TR = tidak relevan;
- I-CVI = jumlah pakar yang memberi nilai relevan / jumlah pakar yang menilai item;
- S-CVI/Ave = rerata seluruh I-CVI;
- tampilkan jumlah penilai dan missing response;
- threshold harus dapat dikonfigurasi, bukan hardcoded.

### 5.8 Reporting and Export

- laporan respons individual;
- rekap validasi kriteria;
- matriks AHP individual;
- CR per kategori dan pakar;
- bobot individual;
- bobot agregat;
- ekspor CSV aman;
- ekspor XLSX;
- PDF ringkasan;
- JSON audit/export.

## 6. Struktur Folder yang Disarankan

```text
app/
├── Actions/
│   ├── Questionnaire/
│   ├── Submission/
│   └── Invitation/
├── Domain/
│   ├── Ahp/
│   │   ├── DTO/
│   │   ├── Services/
│   │   └── ValueObjects/
│   └── Cvi/
├── Enums/
├── Http/
│   ├── Controllers/Admin/
│   ├── Controllers/Respondent/
│   ├── Middleware/
│   └── Requests/
├── Jobs/
├── Models/
├── Policies/
├── Services/
└── Support/

resources/js/
├── Components/
│   ├── Questionnaire/
│   └── Admin/
├── Composables/
├── Layouts/
├── Pages/
│   ├── Admin/
│   └── Respondent/
├── Types/
└── Utils/

tests/
├── Feature/
├── Unit/Ahp/
├── Unit/Cvi/
└── Browser/
```

## 7. Kontrak Autosave

- autosave dipicu 800–1500 ms setelah perubahan terakhir;
- request mengirim `submission_id`, `step`, `payload`, dan `version`;
- server memvalidasi payload parsial;
- server melakukan transaksi dan menaikkan revision/version;
- response memuat `saved_at`, `version`, dan error field;
- bila jaringan gagal, payload masuk antrean lokal;
- saat koneksi pulih, sinkronkan dengan urutan revision;
- konflik dua tab menghasilkan HTTP 409 dan dialog pemulihan.

## 8. Keamanan

Minimum kontrol:

- token undangan disimpan dalam bentuk hash;
- token memiliki expiration dan dapat dicabut;
- rate limiting pada halaman token dan autosave;
- CSRF protection;
- server-side validation;
- output escaping;
- authorization policy per proyek;
- data final memiliki checksum/hash;
- audit log untuk publish, reopen, delete, dan export;
- data sensitif tidak ditulis pada log aplikasi;
- backup database terjadwal;
- CSV formula neutralization;
- Content Security Policy yang sesuai;
- HTTPS wajib pada produksi.

## 9. Strategi Testing

### Unit test wajib

- pembentukan seluruh pasangan untuk n kriteria;
- reciprocal matrix;
- bobot total mendekati 1;
- matriks konsisten menghasilkan CR mendekati 0;
- matriks inkonsisten menghasilkan CR > 0,10;
- AIJ geometric mean;
- I-CVI dan S-CVI;
- sanitasi CSV formula.

### Feature test wajib

- token valid/expired/revoked;
- autosave draft;
- validasi per langkah;
- final submit incomplete ditolak;
- final submit complete berhasil dan terkunci;
- reopen hanya oleh peneliti berwenang;
- publish version mengunci master data;
- export hanya dapat diakses pengguna berizin.

### E2E test wajib

- pakar membuka link, mengisi, keluar, lalu melanjutkan;
- status autosave terlihat;
- seluruh pasangan kategori terisi;
- CR tidak konsisten memicu permintaan tinjau;
- final submit berhasil;
- peneliti melihat respons pada dashboard.

## 10. Deployment

### Shared hosting

- build frontend di komputer lokal atau GitHub Actions;
- upload folder aplikasi dan asset hasil build;
- document root diarahkan ke `/public`;
- gunakan database queue bila worker permanen tidak tersedia;
- jalankan scheduler melalui cron;
- hindari ketergantungan pada proses Node di server produksi.

### VPS

- Nginx/Apache;
- PHP-FPM 8.3+;
- MySQL;
- Supervisor untuk queue worker;
- Redis opsional;
- deploy otomatis dari GitHub Actions;
- zero-downtime migration bila diperlukan.

## 11. Referensi Resmi Stack

- Laravel 13: https://laravel.com/docs/13.x
- Laravel release notes: https://laravel.com/docs/13.x/releases
- Inertia.js 3: https://inertiajs.com/docs/v3
- Vue TypeScript: https://vuejs.org/guide/typescript/overview
- Tailwind CSS: https://tailwindcss.com/docs

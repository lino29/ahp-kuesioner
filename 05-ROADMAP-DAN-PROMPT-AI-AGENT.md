# Roadmap Implementasi dan Prompt AI Agent

## 1. Strategi Eksekusi

Jangan meminta AI Agent membangun seluruh aplikasi dalam satu prompt. Gunakan milestone kecil, jalankan test, review migration, dan commit setiap tahap.

## 2. Milestone

### M0 — Inisialisasi dan keputusan proyek

**Output:** repository siap dikembangkan.

- buat Laravel 13 + Inertia 3 + Vue 3 + TypeScript;
- konfigurasi MySQL;
- pasang auth starter kit;
- pasang lint, formatter, static analysis, test;
- buat CI GitHub Actions;
- salin prototipe ke `docs/reference/kuesioner-pakar.html`;
- tambahkan ADR-001 tentang modular monolith dan ADR-002 tentang metode AHP.

**Selesai bila:** login berjalan, migration awal lulus, frontend build dan CI hijau.

### M1 — Identity, project, dan permission

- users;
- research projects;
- project members;
- roles/policies;
- audit log dasar;
- CRUD proyek.

**Selesai bila:** pengguna hanya dapat membuka proyek yang menjadi kewenangannya.

### M2 — Questionnaire builder dan versioning

- questionnaires;
- questionnaire versions;
- categories;
- criteria;
- consent items;
- general statements;
- pair generator;
- preview;
- publish lock;
- seeder dari data HTML.

**Selesai bila:** versi published identik secara isi dengan prototipe dan tidak dapat diedit.

### M3 — Pakar dan invitation token

- experts;
- competencies;
- import CSV;
- invitations;
- assigned categories;
- token hash;
- expiry/revoke/resend;
- email template.

**Selesai bila:** token valid membuka halaman dan token invalid ditolak.

### M4 — Form responden dan migrasi UI

- QuestionnaireShell;
- stepper;
- profil;
- consent;
- validasi kriteria;
- pairwise slider;
- penilaian umum;
- konfirmasi;
- review lengkap;
- mobile dan keyboard support.

**Selesai bila:** tampilan dan alur utama mempertahankan karakter desain HTML tanpa hardcoded master data.

### M5 — Autosave, resume, dan submit

- draft creation;
- autosave debounce;
- optimistic locking;
- status indicator;
- local recovery queue;
- validation per step;
- final validation;
- idempotent submit;
- checksum;
- lock dan reopen.

**Selesai bila:** E2E tutup browser dan resume berhasil tanpa kehilangan jawaban.

### M6 — Engine AHP

- matrix builder;
- reciprocal validation;
- weight calculation;
- lambda max, CI, RI, CR;
- threshold policy;
- diagnostic warning;
- individual weights;
- unit tests dengan fixture matriks.

**Selesai bila:** fixture diketahui menghasilkan bobot dan CR dalam toleransi yang ditetapkan.

### M7 — Dashboard dan analisis kelompok

- status dashboard;
- filters;
- detail response;
- CVI;
- AIJ geometric mean;
- analysis run snapshot;
- aggregate weights dan ranking.

**Selesai bila:** hasil analisis dapat direproduksi dari daftar submission dan algorithm version yang sama.

### M8 — Ekspor dan laporan

- JSON;
- CSV aman;
- XLSX multi-sheet;
- PDF individual;
- PDF rekap;
- background job bila diperlukan.

**Selesai bila:** ekspor cocok dengan data database dan lolos test formula injection.

### M9 — Hardening dan deployment

- rate limit;
- CSP;
- backup;
- production logging;
- error monitoring;
- accessibility audit;
- load test ringan;
- deployment pipeline;
- user acceptance testing.

**Selesai bila:** seluruh acceptance criteria SRS lulus pada staging.

## 3. Prompt Utama untuk AI Agent

```text
Anda adalah senior software engineer yang mengembangkan aplikasi “Sistem Kuesioner Penilaian Pakar dan Analisis AHP”.

Sumber kebenaran proyek, secara berurutan:
1. docs/04-SRS-KUESIONER-AHP.md
2. docs/03-ERD-KUESIONER-AHP.md
3. docs/02-TECH-STACK-ARSITEKTUR.md
4. docs/05-ROADMAP-DAN-PROMPT-AI-AGENT.md
5. docs/reference/kuesioner-pakar.html sebagai referensi visual, bukan arsitektur produksi.

Stack wajib:
- Laravel 13 dan PHP 8.3+
- Inertia.js 3
- Vue 3 Composition API dan TypeScript strict
- Tailwind CSS
- MySQL 8
- Pest/PHPUnit untuk backend
- Vitest dan Playwright untuk frontend/E2E

Prinsip wajib:
- modular monolith;
- controller tipis;
- validasi menggunakan Form Request;
- otorisasi menggunakan Policy;
- algoritma AHP berada dalam pure domain services yang tidak bergantung pada HTTP atau database;
- seluruh perubahan schema melalui migration;
- versi kuesioner published immutable;
- token undangan disimpan sebagai hash;
- autosave menggunakan optimistic locking;
- semua tindakan sensitif diaudit;
- tidak boleh memakai data master hardcoded pada komponen Vue;
- jangan mengubah SRS diam-diam. Bila ada konflik, tulis asumsi dan ajukan perubahan sebagai ADR.

Cara bekerja:
1. Kerjakan hanya milestone yang diminta.
2. Sebelum coding, tulis rencana file yang akan dibuat/diubah.
3. Setelah coding, jalankan formatter, static analysis, unit test, feature test, dan frontend build yang relevan.
4. Laporkan file yang berubah, migration, route, test, risiko, dan pekerjaan tersisa.
5. Jangan melanjutkan ke milestone berikutnya bila test milestone aktif gagal.
6. Jangan melakukan destructive database operation tanpa instruksi eksplisit.
7. Gunakan transaksi pada publish, final submit, reopen, dan analysis run.
8. Tambahkan test untuk bug yang diperbaiki.

Tugas saat ini:
[ISI NAMA MILESTONE DAN DELIVERABLE DI SINI]
```

## 4. Prompt per Milestone

### Prompt M0

```text
Kerjakan Milestone M0. Inisialisasikan stack, auth, MySQL config example, quality tools, CI, dan struktur docs. Jangan membuat tabel domain selain tabel auth standar. Pastikan semua test bawaan dan frontend build lulus.
```

### Prompt M2

```text
Kerjakan Milestone M2 berdasarkan SRS FR-010 sampai FR-021 dan ERD. Buat migrations, models, factories, seeders, policies, form requests, actions/services, controllers, routes, Vue pages, dan tests. Seeder harus memigrasikan 3 kategori dan 20 kriteria dari file HTML referensi. Pair generator harus diuji menghasilkan 21, 21, dan 15 pasangan. Versi published harus immutable.
```

### Prompt M4

```text
Kerjakan Milestone M4. Migrasikan desain prototipe menjadi komponen Vue terpisah. Pertahankan design tokens, stepper, progress, tab, pairwise balance widget, dan responsivitas. Data wajib berasal dari props/database, bukan konstanta hardcoded. Tambahkan akses keyboard, aria label, error state, empty state, dan skeleton/loading yang diperlukan.
```

### Prompt M5

```text
Kerjakan Milestone M5 sesuai FR-090 sampai FR-102. Implementasikan autosave dengan debounce, optimistic lock_version, status indicator, retry, local queue recovery, validation per step, review lengkap, idempotent final submit, checksum, lock, dan reopen. Buat feature test serta Playwright test untuk resume draft dan konflik dua tab.
```

### Prompt M6

```text
Kerjakan Milestone M6. Buat domain service AHP murni: PairwiseMatrixBuilder, GeometricMeanPriorityCalculator, ConsistencyCalculator, dan AhpResultService. Gunakan decimal/toleransi numerik yang jelas. Simpan hasil individual dan consistency result. Tambahkan fixture matriks konsisten dan inkonsisten, test reciprocal, total bobot, lambda max, CI, RI, dan CR. Jangan menaruh algoritma di controller/model event.
```

### Prompt M7

```text
Kerjakan Milestone M7. Implementasikan dashboard respons, filter, I-CVI, S-CVI/Ave, AIJ geometric mean, analysis run snapshot, aggregate weights, dan ranking. Analysis run harus menyimpan submission yang disertakan, filter, method, algorithm version, dan timestamp agar dapat direproduksi.
```

## 5. Checklist Review untuk Setiap Pull Request

### Data dan migration

- foreign key dan unique constraint sesuai ERD;
- index untuk query utama;
- migration reversible;
- tidak mengubah migration yang sudah dipakai produksi;
- factory/seeder tersedia.

### Backend

- controller tipis;
- Form Request dan Policy tersedia;
- transaksi digunakan bila perlu;
- N+1 query dihindari;
- enum digunakan untuk status;
- exception memiliki response yang jelas.

### Frontend

- TypeScript strict tanpa `any` yang tidak beralasan;
- data tidak hardcoded;
- form error server ditampilkan;
- loading/error/empty/success state ada;
- dapat digunakan via keyboard;
- mobile 360 px diperiksa.

### Test

- happy path;
- unauthorized;
- invalid input;
- boundary value;
- duplicate/idempotency;
- regression test;
- CI hijau.

## 6. Prioritas Backlog Setelah MVP

1. Modul SAW untuk penilaian alternatif aset.
2. Template kuesioner reusable lintas penelitian.
3. Multi-language Indonesia/Inggris.
4. Signature pad dan integrasi tanda tangan tersertifikasi bila diperlukan.
5. Pengingat otomatis pakar.
6. Analisis sensitivitas bobot.
7. Visualisasi heatmap matriks.
8. API publik terautentikasi untuk integrasi e-lelang.
9. PWA/offline-first penuh.
10. Anonimisasi dataset untuk publikasi penelitian.

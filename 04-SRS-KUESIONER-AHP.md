# Software Requirements Specification
## Sistem Kuesioner Penilaian Pakar dan Analisis AHP

**Versi dokumen:** 1.0  
**Tanggal:** 19 Juni 2026

---

## 1. Pendahuluan

### 1.1 Tujuan

Dokumen ini mendefinisikan kebutuhan perangkat lunak untuk sistem kuesioner pakar yang mengumpulkan validasi kriteria dan perbandingan berpasangan AHP, menghitung konsistensi, menghasilkan bobot individual dan kelompok, serta menyediakan dashboard dan ekspor bagi peneliti.

### 1.2 Ruang lingkup

Sistem mencakup dua area utama:

1. **Area peneliti/admin:** menyusun dan mempublikasikan kuesioner, mengelola pakar, mengirim undangan, memantau respons, menjalankan analisis, dan mengekspor hasil.
2. **Area pakar/responden:** membuka undangan, mengisi kuesioner bertahap, menyimpan draft, melihat status konsistensi, meninjau, dan mengirim jawaban final.

### 1.3 Definisi

- **AHP:** Analytical Hierarchy Process.
- **CR:** Consistency Ratio.
- **CI:** Consistency Index.
- **RI:** Random Index.
- **CVI:** Content Validity Index.
- **I-CVI:** CVI per item/kriteria.
- **S-CVI/Ave:** rerata I-CVI seluruh item.
- **AIJ:** Aggregation of Individual Judgments.
- **Submission:** satu paket jawaban satu pakar pada satu versi kuesioner.

---

## 2. Aktor

| Aktor | Deskripsi |
|---|---|
| Administrator | Mengelola akun, konfigurasi global, dan seluruh proyek |
| Peneliti/Owner | Mengelola proyek, kuesioner, pakar, undangan, analisis, dan ekspor |
| Reviewer/Viewer | Melihat data dan laporan tanpa mengubah master atau respons |
| Pakar/Responden | Mengisi kuesioner melalui token undangan |
| Sistem | Menjalankan autosave, kalkulasi, notifikasi, dan audit |

---

## 3. Asumsi dan Batasan

1. Pakar mengakses sistem melalui browser modern.
2. Pakar tidak wajib membuat akun; akses menggunakan token undangan aman.
3. Satu undangan hanya berlaku untuk satu pakar dan satu versi kuesioner.
4. Struktur versi yang telah dipublikasikan bersifat immutable.
5. Nilai AHP menggunakan skala Saaty 1–9.
6. Batas CR default 0,10 dan dapat dikonfigurasi per proyek.
7. MVP tidak menghitung pemeringkatan alternatif SAW.
8. Tanda tangan pada MVP adalah konfirmasi elektronik, bukan tanda tangan digital tersertifikasi.

---

## 4. Kebutuhan Fungsional

### 4.1 Identitas, akses, dan proyek

**FR-001** Sistem harus menyediakan login bagi administrator dan peneliti.  
**FR-002** Sistem harus menyediakan reset password.  
**FR-003** Sistem harus menerapkan role dan policy per proyek.  
**FR-004** Peneliti harus dapat membuat, mengubah, mengarsipkan, dan melihat proyek penelitian.  
**FR-005** Proyek harus menyimpan judul, identitas peneliti, institusi, kontak, email, threshold CR, dan threshold CVI.  
**FR-006** Sistem harus mencatat tindakan sensitif pada audit log.

### 4.2 Kuesioner dan versioning

**FR-010** Peneliti harus dapat membuat satu atau lebih kuesioner dalam proyek.  
**FR-011** Peneliti harus dapat membuat versi draft kuesioner.  
**FR-012** Versi harus memiliki judul publik, pengantar, estimasi waktu, dan status.  
**FR-013** Peneliti harus dapat mengelola kategori aset.  
**FR-014** Peneliti harus dapat mengelola kriteria per kategori, termasuk kode, nama, definisi, urutan, dan status aktif.  
**FR-015** Sistem harus menghasilkan seluruh pasangan unik dalam satu kategori.  
**FR-016** Peneliti harus dapat mengelola pernyataan persetujuan.  
**FR-017** Peneliti harus dapat mengelola pernyataan penilaian umum.  
**FR-018** Sistem harus menyediakan preview sebelum publish.  
**FR-019** Publish harus ditolak bila kategori tidak memiliki minimal dua kriteria atau konfigurasi wajib belum lengkap.  
**FR-020** Setelah publish, master versi tidak boleh diubah.  
**FR-021** Perubahan setelah publish harus dibuat sebagai versi baru.

### 4.3 Pakar dan undangan

**FR-030** Peneliti harus dapat menambah dan mengimpor data pakar.  
**FR-031** Sistem harus menghasilkan kode pakar unik.  
**FR-032** Peneliti harus dapat mengatur kompetensi pakar.  
**FR-033** Peneliti harus dapat menentukan kategori yang wajib diisi oleh pakar.  
**FR-034** Sistem harus menghasilkan token undangan acak yang disimpan dalam bentuk hash.  
**FR-035** Undangan harus memiliki waktu kedaluwarsa.  
**FR-036** Peneliti harus dapat mengirim, mengirim ulang, dan mencabut undangan.  
**FR-037** Sistem harus mencatat waktu undangan dikirim, dibuka, dan diselesaikan.  
**FR-038** Token invalid, expired, completed, atau revoked harus ditolak dengan pesan yang sesuai.

### 4.4 Pengisian profil dan persetujuan

**FR-040** Pakar harus dapat melihat sampul, tujuan, identitas penelitian, estimasi waktu, dan kebijakan kerahasiaan.  
**FR-041** Sistem harus memuat profil awal dari data undangan bila tersedia.  
**FR-042** Pakar harus dapat memperbarui profil yang diizinkan.  
**FR-043** Sistem harus memvalidasi nama dan kategori kompetensi sebagai data wajib.  
**FR-044** Pakar harus menyetujui seluruh pernyataan wajib sebelum melanjutkan ke final submission.  
**FR-045** Tanggal persetujuan harus tersimpan pada server dan menggunakan zona waktu proyek.  
**FR-046** Sistem harus menyimpan nama konfirmasi, timestamp, versi teks persetujuan, dan token/submission terkait.

### 4.5 Validasi kriteria

**FR-050** Sistem harus menampilkan seluruh kriteria per kategori.  
**FR-051** Pakar harus dapat memilih SR, R, KR, atau TR untuk setiap kriteria wajib.  
**FR-052** Pakar harus dapat menulis saran per kriteria.  
**FR-053** Pakar harus dapat memberi usulan kriteria tambahan atau penghapusan per kategori.  
**FR-054** Sistem harus menampilkan jumlah kriteria terisi per kategori.  
**FR-055** Sistem harus menolak final submission bila validasi wajib belum lengkap.

### 4.6 Perbandingan berpasangan AHP

**FR-060** Sistem harus menampilkan setiap pasangan kriteria tepat satu kali.  
**FR-061** Input harus memungkinkan pilihan sama penting atau salah satu kriteria lebih penting dengan intensitas 2–9.  
**FR-062** UI boleh memakai slider -8 hingga +8, tetapi payload domain harus dikonversi menjadi kriteria pilihan dan intensitas 1–9.  
**FR-063** Sistem harus menampilkan arti nilai yang dipilih.  
**FR-064** Pakar harus dapat memberi catatan per pasangan.  
**FR-065** Sistem harus menampilkan progres per kategori.  
**FR-066** Sistem harus menyimpan pasangan secara autosave.  
**FR-067** Sistem harus membangun matriks reciprocal dari jawaban.  
**FR-068** Sistem harus menghitung bobot prioritas per kategori.  
**FR-069** Sistem harus menghitung lambda maksimum, CI, RI, dan CR.  
**FR-070** Sistem harus membandingkan CR dengan threshold proyek.  
**FR-071** Bila CR melebihi threshold, sistem harus menandai kategori “perlu ditinjau”.  
**FR-072** Sistem harus menampilkan pasangan yang paling berkontribusi pada inkonsistensi bila algoritma diagnostik tersedia.  
**FR-073** Kebijakan submit saat CR tinggi harus dapat dikonfigurasi: blokir atau izinkan dengan peringatan. Default MVP: blokir.

### 4.7 Penilaian umum dan konfirmasi

**FR-080** Sistem harus menampilkan pernyataan umum skala 1–5.  
**FR-081** Pakar harus dapat memberi saran umum.  
**FR-082** Sistem harus memvalidasi seluruh pernyataan wajib.  
**FR-083** Pakar harus mengisi nama dan tempat/tanggal konfirmasi akhir.  
**FR-084** Sistem harus menyediakan halaman tinjauan yang memuat seluruh jawaban, bukan hanya status bagian.

### 4.8 Autosave dan final submission

**FR-090** Sistem harus membuat submission draft saat undangan pertama kali dibuka.  
**FR-091** Perubahan harus disimpan otomatis setelah pengguna berhenti mengetik/berinteraksi.  
**FR-092** UI harus menunjukkan status “menyimpan”, “tersimpan”, dan “gagal”.  
**FR-093** Sistem harus menyimpan current step dan waktu terakhir disimpan.  
**FR-094** Pakar harus dapat melanjutkan draft melalui token yang sama.  
**FR-095** Autosave harus menggunakan optimistic locking.  
**FR-096** Sistem harus menangani konflik dua tab dengan HTTP 409.  
**FR-097** Final submit harus dijalankan dalam transaksi database.  
**FR-098** Final submit harus menjalankan validasi kelengkapan dan konsistensi.  
**FR-099** Setelah submit, jawaban harus terkunci.  
**FR-100** Peneliti berwenang harus dapat membuka kembali submission dengan alasan wajib.  
**FR-101** Reopen dan submit ulang harus tercatat pada audit log.  
**FR-102** Sistem harus membuat checksum payload final.

### 4.9 Dashboard peneliti

**FR-110** Dashboard harus menampilkan jumlah undangan per status.  
**FR-111** Dashboard harus menampilkan progres setiap pakar.  
**FR-112** Dashboard harus menampilkan waktu terakhir autosave dan submit.  
**FR-113** Dashboard harus menampilkan CR per pakar dan kategori.  
**FR-114** Peneliti harus dapat memfilter berdasarkan status, kategori kompetensi, kategori tugas, dan konsistensi.  
**FR-115** Peneliti harus dapat membuka detail respons individual.  
**FR-116** Sistem harus menampilkan rekap relevansi kriteria.  
**FR-117** Sistem harus menghitung I-CVI dan S-CVI/Ave.  
**FR-118** Sistem harus menghitung bobot agregat antarpakar menggunakan metode yang dipilih.  
**FR-119** Sistem harus menyimpan parameter dan daftar submission yang masuk dalam satu analysis run.  
**FR-120** Peneliti harus dapat mengecualikan submission dari analisis tanpa menghapus data mentah.

### 4.10 Ekspor dan laporan

**FR-130** Sistem harus mengekspor daftar pakar dan status undangan.  
**FR-131** Sistem harus mengekspor respons individual dalam JSON.  
**FR-132** Sistem harus mengekspor data tabular dalam CSV yang aman dari formula injection.  
**FR-133** Sistem harus menyediakan ekspor XLSX multi-sheet.  
**FR-134** Sistem harus menyediakan PDF ringkasan individual.  
**FR-135** Sistem harus menyediakan laporan bobot dan CR individual.  
**FR-136** Sistem harus menyediakan laporan bobot agregat.  
**FR-137** Sistem harus menyediakan laporan CVI dan saran pakar.  
**FR-138** Setiap ekspor harus mencantumkan versi kuesioner, waktu ekspor, dan filter analisis.

---

## 5. Aturan Bisnis

**BR-001** Satu submission hanya untuk satu pakar dan satu versi kuesioner.  
**BR-002** Satu pasangan kriteria hanya boleh muncul satu kali per submission.  
**BR-003** Kriteria dalam satu pasangan harus berasal dari kategori yang sama.  
**BR-004** Intensitas AHP hanya 1–9.  
**BR-005** Nilai 1 berarti sama penting dan tidak memiliki preferred criterion.  
**BR-006** Nilai >1 wajib memiliki preferred criterion.  
**BR-007** Semua persetujuan bertanda wajib harus diterima.  
**BR-008** Submission submitted tidak dapat diedit tanpa reopen.  
**BR-009** Versi published tidak dapat diubah.  
**BR-010** Respons dari versi berbeda tidak boleh digabung dalam satu analysis run tanpa transformasi eksplisit.  
**BR-011** Default relevan untuk CVI adalah SR dan R.  
**BR-012** Default CR valid adalah <=0,10.  
**BR-013** Bobot dalam satu kategori harus berjumlah 1 dalam toleransi numerik.  
**BR-014** Analysis run menyimpan snapshot filter dan algoritma.  
**BR-015** Penghapusan submission yang telah submit harus berupa soft delete dan diaudit.

---

## 6. Kebutuhan Nonfungsional

### 6.1 Kinerja

**NFR-001** Halaman responden harus tampil awal dalam <=3 detik pada koneksi 4G normal.  
**NFR-002** Autosave p95 harus selesai <=1,5 detik pada beban normal.  
**NFR-003** Kalkulasi AHP individual harus selesai <=2 detik.  
**NFR-004** Dashboard 500 pakar harus tampil <=3 detik dengan pagination dan indeks yang sesuai.

### 6.2 Keandalan

**NFR-010** Autosave gagal tidak boleh menghapus state lokal.  
**NFR-011** Final submit harus atomic.  
**NFR-012** Sistem harus memiliki backup harian database.  
**NFR-013** Sistem harus dapat memulihkan draft setelah browser ditutup.

### 6.3 Keamanan dan privasi

**NFR-020** Seluruh produksi menggunakan HTTPS.  
**NFR-021** Password disimpan menggunakan hashing bawaan Laravel.  
**NFR-022** Token undangan minimal 32 byte random dan disimpan sebagai hash.  
**NFR-023** Endpoint publik diberi rate limit.  
**NFR-024** Semua input divalidasi server-side.  
**NFR-025** Akses data harus diperiksa melalui policy.  
**NFR-026** PII tidak boleh muncul pada log debug produksi.  
**NFR-027** Sistem harus mendukung retensi dan penghapusan data sesuai kebijakan penelitian.

### 6.4 Usability dan aksesibilitas

**NFR-030** UI responsif minimal pada lebar 360 px.  
**NFR-031** Seluruh fungsi utama dapat dioperasikan dengan keyboard.  
**NFR-032** Elemen input memiliki label dan error yang terasosiasi.  
**NFR-033** Kontras warna mengikuti WCAG 2.1 AA sejauh praktis.  
**NFR-034** Animasi menghormati `prefers-reduced-motion`.  
**NFR-035** Sistem tidak hanya mengandalkan warna untuk menyatakan status.

### 6.5 Maintainability

**NFR-040** Domain AHP tidak boleh bergantung pada HTTP atau UI.  
**NFR-041** Algoritma AHP memiliki unit test untuk contoh matriks diketahui.  
**NFR-042** Semua migration dapat dijalankan dari database kosong.  
**NFR-043** CI harus menjalankan test, lint, static analysis, dan frontend build.  
**NFR-044** Dokumentasi setup dan environment tersedia di repository.

---

## 7. Use Case Utama

### UC-01 Membuat dan mempublikasikan kuesioner

**Aktor:** Peneliti  
**Prasyarat:** login dan memiliki akses proyek.

Alur:

1. Peneliti membuat versi draft.
2. Menambahkan kategori, kriteria, consent, dan general statements.
3. Sistem menghasilkan pasangan otomatis.
4. Peneliti membuka preview.
5. Peneliti memilih publish.
6. Sistem memvalidasi konfigurasi.
7. Sistem mengunci versi dan mencatat audit.

### UC-02 Mengundang pakar

1. Peneliti memilih versi published.
2. Memilih/menambah pakar.
3. Menentukan kategori tugas dan expiry.
4. Sistem membuat token hash.
5. Sistem mengirim email atau menyediakan link salin.
6. Status menjadi sent.

### UC-03 Mengisi kuesioner

1. Pakar membuka token.
2. Sistem memvalidasi token dan membuat/memuat draft.
3. Pakar mengisi setiap langkah.
4. Sistem autosave dan menampilkan status.
5. Sistem menghitung progres.
6. Pakar dapat menutup browser dan melanjutkan kemudian.

### UC-04 Meninjau konsistensi AHP

1. Pakar menyelesaikan pasangan kategori.
2. Sistem menghitung CR.
3. Bila CR valid, kategori ditandai konsisten.
4. Bila tidak valid, sistem menampilkan peringatan dan meminta tinjau.
5. Pakar memperbaiki perbandingan.
6. Sistem menghitung ulang.

### UC-05 Final submit

1. Pakar membuka tinjauan lengkap.
2. Sistem memvalidasi semua field wajib dan CR.
3. Pakar menyetujui konfirmasi akhir.
4. Sistem menyimpan transaksi final, checksum, hasil AHP, dan timestamp.
5. Submission dikunci.
6. Peneliti menerima status completed.

### UC-06 Analisis kelompok

1. Peneliti memilih versi dan filter submission.
2. Sistem menampilkan submission eligible.
3. Peneliti menjalankan analisis.
4. Sistem melakukan AIJ geometric mean.
5. Sistem menghitung bobot kelompok dan peringkat.
6. Sistem menyimpan analysis run.
7. Peneliti mengekspor laporan.

---

## 8. Acceptance Criteria MVP

### AC-01 Undangan dan resume

- token valid membuka kuesioner;
- token invalid/expired/revoked ditolak;
- draft tetap tersedia setelah browser ditutup;
- progress dan current step pulih dengan benar.

### AC-02 Pairwise

- kategori 7 kriteria menghasilkan 21 pasangan;
- kategori 6 kriteria menghasilkan 15 pasangan;
- tidak ada pasangan duplikat;
- pilihan kanan nilai 5 menghasilkan rasio kiri-kanan 0,2;
- pilihan kiri nilai 5 menghasilkan rasio 5;
- sama penting menghasilkan rasio 1.

### AC-03 Konsistensi

- matriks konsisten menghasilkan CR <= threshold;
- matriks inkonsisten menghasilkan peringatan;
- final submit ditolak bila kebijakan proyek memblokir CR tinggi;
- nilai bobot berjumlah 1 ± 0,000001.

### AC-04 Submission

- field wajib yang kosong menampilkan error spesifik;
- submit lengkap berhasil hanya sekali;
- request submit ganda bersifat idempotent;
- submitted response tidak dapat diedit;
- reopen memerlukan role, alasan, dan audit log.

### AC-05 Reporting

- PDF berisi profil, persetujuan, validasi, semua pasangan, penilaian umum, bobot, dan CR;
- CSV tidak mengeksekusi input yang diawali karakter formula;
- XLSX memiliki sheet minimal: Pakar, Validasi, Pairwise, Bobot Individual, CR, Bobot Kelompok, CVI.

---

## 9. Endpoint/Route Konseptual

### Respondent

```text
GET    /q/{token}
POST   /q/{token}/start
PATCH  /q/{token}/profile
PATCH  /q/{token}/consents
PATCH  /q/{token}/criteria-validations
PATCH  /q/{token}/pairwise/{category}
PATCH  /q/{token}/general-ratings
PATCH  /q/{token}/confirmation
GET    /q/{token}/review
POST   /q/{token}/calculate/{category}
POST   /q/{token}/submit
```

### Admin

```text
GET    /admin/projects
POST   /admin/projects
GET    /admin/projects/{project}/questionnaires
POST   /admin/questionnaires/{questionnaire}/versions
POST   /admin/versions/{version}/publish
GET    /admin/versions/{version}/experts
POST   /admin/versions/{version}/invitations
POST   /admin/invitations/{invitation}/resend
POST   /admin/invitations/{invitation}/revoke
GET    /admin/submissions/{submission}
POST   /admin/submissions/{submission}/reopen
POST   /admin/versions/{version}/analysis-runs
GET    /admin/analysis-runs/{run}
GET    /admin/exports/{type}
```

Nama route dapat disesuaikan, tetapi boundary fungsi tidak boleh dicampur.

---

## 10. Data Ekspor Minimum

### Pairwise row

```json
{
  "submission_id": "uuid",
  "expert_code": "PKR-001",
  "category_code": "TB",
  "left_criterion_code": "TB01",
  "right_criterion_code": "TB02",
  "preferred_criterion_code": "TB01",
  "intensity": 3,
  "numeric_ratio": 3,
  "note": null
}
```

### Consistency result

```json
{
  "category_code": "TB",
  "criteria_count": 7,
  "lambda_max": 7.214,
  "ci": 0.0357,
  "ri": 1.32,
  "cr": 0.0270,
  "is_consistent": true,
  "algorithm_version": "ahp-gm-v1"
}
```

---

## 11. Definition of Done

Satu fitur dianggap selesai bila:

1. kebutuhan dan acceptance criteria terpenuhi;
2. migration dan seeder tersedia;
3. authorization dan server validation tersedia;
4. test positif dan negatif tersedia;
5. lint/static analysis lulus;
6. UI memiliki loading, success, empty, dan error state;
7. dokumentasi diperbarui;
8. tidak ada data dummy yang hardcoded di production path.

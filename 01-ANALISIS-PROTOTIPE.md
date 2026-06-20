# Analisis Prototipe HTML Kuesioner Pakar AHP

## 1. Ringkasan

Prototipe merupakan aplikasi kuesioner satu halaman berbasis HTML, CSS, dan JavaScript murni. Aplikasi dirancang untuk memperoleh penilaian pakar terhadap kriteria penentuan nilai limit awal aset e-lelang menggunakan AHP, dengan konteks penelitian AHP–SAW.

Alur kuesioner terdiri dari 11 langkah:

1. Sampul
2. Profil pakar
3. Pernyataan kesediaan
4. Validasi kriteria
5. Petunjuk AHP
6. Perbandingan Tanah dan Bangunan
7. Perbandingan Kendaraan
8. Perbandingan Elektronik
9. Penilaian umum model
10. Konfirmasi akhir
11. Ringkasan dan ekspor

## 2. Inventaris Fungsi yang Sudah Ada

### 2.1 Data penelitian

Konfigurasi penelitian masih ditulis langsung dalam konstanta JavaScript:

- judul penelitian;
- judul kuesioner;
- peneliti;
- program studi/institusi;
- kontak;
- email;
- estimasi waktu.

### 2.2 Kategori dan kriteria

Terdapat tiga kategori aset:

| Kode | Kategori | Jumlah kriteria | Jumlah pasangan AHP |
|---|---|---:|---:|
| TB | Tanah dan Bangunan | 7 | 21 |
| KD | Kendaraan | 7 | 21 |
| EL | Elektronik | 6 | 15 |
|  | **Total** | **20** | **57** |

Jumlah pasangan dihasilkan otomatis dengan rumus `n(n-1)/2`.

### 2.3 Data yang dikumpulkan

- profil pakar;
- kategori kompetensi;
- pengalaman profesional;
- empat pernyataan persetujuan;
- validasi relevansi 20 kriteria;
- saran per kriteria;
- 57 perbandingan berpasangan AHP;
- catatan per pasangan dan per kategori;
- enam penilaian umum skala Likert;
- konfirmasi serta tanda tangan elektronik berbentuk teks.

Secara keseluruhan fungsi progres menghitung **101 elemen jawaban utama**.

### 2.4 Fitur antarmuka

- stepper horizontal;
- indikator progres global;
- status bagian lengkap/sebagian;
- tab kategori validasi;
- slider AHP dari -8 hingga +8;
- visual timbangan untuk memperjelas arah kepentingan;
- tampilan responsif;
- dukungan `prefers-reduced-motion`;
- gaya fokus keyboard;
- cetak browser;
- ekspor JSON;
- ekspor CSV;
- pembuatan email melalui `mailto:`;
- reset kuesioner.

## 3. Kekuatan Prototipe

1. **Model domain sudah jelas.** Kategori, kriteria, skala relevansi, skala Saaty, dan penilaian umum telah terdefinisi.
2. **Alur pengguna terstruktur.** Responden tidak berhadapan dengan seluruh pertanyaan sekaligus.
3. **Visual AHP mudah dipahami.** Timbangan dan slider mengurangi kesalahan interpretasi dibandingkan input angka biasa.
4. **Desain konsisten.** Warna, radius, tipografi, dan komponen form memakai design token yang seragam.
5. **Responsif dan cukup aksesibel.** Terdapat fokus keyboard dan pengurangan animasi.
6. **Ekspor awal tersedia.** JSON dan CSV dapat dipakai untuk validasi konsep sebelum backend selesai.
7. **State data terorganisasi.** Struktur `profil`, `persetujuan`, `validasi`, `perbandingan`, `umum`, dan `konfirmasi` dapat dijadikan dasar DTO/API.

## 4. Kekurangan dan Risiko Produksi

### P0 — Kritis

#### 4.1 Tidak ada backend dan basis data

Jawaban tidak tersimpan di server. Peneliti bergantung pada responden untuk mengunduh lalu mengirim berkas secara manual. Risiko kehilangan data sangat tinggi.

**Perbaikan:** buat endpoint autosave, submission final, dashboard respons, dan database terpusat.

#### 4.2 Penyimpanan draft memakai API nonstandar

Kode menggunakan `window.storage`, yang bukan API browser standar. Pada browser biasa fungsi ini hampir pasti tidak tersedia sehingga autosave menjadi no-op tanpa pemberitahuan.

**Perbaikan:** autosave ke backend. `localStorage` hanya digunakan sebagai cache sementara dan mekanisme pemulihan saat jaringan gagal.

#### 4.3 Belum ada perhitungan AHP

Prototipe hanya merekam arah dan intensitas. Belum tersedia:

- matriks reciprocal;
- bobot prioritas;
- nilai eigen maksimum;
- Consistency Index;
- Consistency Ratio;
- flag konsistensi;
- agregasi antarpakar.

**Perbaikan:** implementasikan service AHP di backend dan tampilkan umpan balik CR per kategori.

#### 4.4 Tidak ada validasi final yang mengikat

Pengguna dapat melompat lewat stepper dan mencapai halaman selesai walaupun data wajib belum lengkap.

**Perbaikan:** aturan validasi server-side, validasi per langkah, dan larangan final submit sebelum persyaratan terpenuhi.

#### 4.5 Klaim cetak tidak sesuai implementasi

Tombol cetak menjalankan `window.print()` saat halaman ringkasan aktif. Halaman tersebut tidak memuat seluruh jawaban detail, sehingga hasil cetak bukan “tampilan lengkap seluruh jawaban”.

**Perbaikan:** hasilkan halaman laporan khusus atau PDF server-side.

### P1 — Tinggi

#### 4.6 Bug nilai tanggal persetujuan

Kolom tanggal menampilkan `todayISO()` bila state kosong, tetapi nilai tersebut tidak otomatis dimasukkan ke state. Akibatnya tanggal terlihat terisi di layar, sementara progres dan hasil ekspor dapat tetap kosong.

**Perbaikan:** inisialisasikan tanggal di state saat membuat submission atau gunakan binding nilai default yang benar.

#### 4.7 Data master hardcoded

Perubahan judul, kriteria, pernyataan, dan skala memerlukan edit source code. Tidak ada versi kuesioner.

**Perbaikan:** sediakan master data dan lifecycle `draft → published → archived`; versi yang sudah menerima respons tidak boleh diubah.

#### 4.8 Tidak ada autentikasi dan otorisasi

Tidak ada panel peneliti, role, token responden, pembatasan akses, atau audit log.

**Perbaikan:** autentikasi admin/peneliti, invitation token untuk pakar, policy, dan audit trail.

#### 4.9 Tanda tangan elektronik hanya berupa teks

Pernyataan “setara dengan tanda tangan basah” terlalu kuat bila tidak didukung mekanisme autentikasi, bukti persetujuan, timestamp, dan kebijakan hukum yang sesuai.

**Perbaikan:** ubah narasi menjadi “konfirmasi elektronik”, simpan timestamp, versi dokumen persetujuan, token undangan, serta hash data final. Konsultasikan kebutuhan legal bila tanda tangan berkekuatan hukum diperlukan.

#### 4.10 Risiko CSV formula injection

Input pengguna dimasukkan ke CSV tanpa menetralkan nilai yang diawali `=`, `+`, `-`, atau `@`. Spreadsheet dapat menafsirkannya sebagai formula.

**Perbaikan:** sanitasi formula CSV dan sediakan ekspor XLSX dari server.

### P2 — Menengah

#### 4.11 Draft merge tidak aman terhadap perubahan skema

`Object.assign(freshState(), parsed)` hanya melakukan shallow merge. Perubahan struktur kriteria dapat menghasilkan state parsial atau error.

**Perbaikan:** versioned schema, migration draft, dan merge rekursif tervalidasi.

#### 4.12 UX beban kognitif tinggi

Seluruh responden diminta mengisi 57 pasangan, meskipun kompetensinya hanya satu kategori. Ini dapat memicu kelelahan dan jawaban asal.

**Perbaikan:** peneliti dapat menentukan kategori wajib per pakar. Sistem menampilkan hanya kategori yang ditugaskan, dengan opsi menambah kategori lain bila diperlukan.

#### 4.13 Tidak ada recovery dan konflik data

Tidak ada indikator status autosave, retry, revision number, atau penanganan dua tab.

**Perbaikan:** gunakan optimistic locking (`version`), status “menyimpan/tersimpan/gagal”, retry, dan cache lokal.

#### 4.14 Tidak ada analisis validitas isi

Skala SR/R/KR/TR sudah tersedia, tetapi belum dihitung menjadi I-CVI atau S-CVI.

**Perbaikan:** petakan SR dan R sebagai relevan, lalu hitung I-CVI serta S-CVI/Ave dengan dokumentasi metode yang dapat dikonfigurasi.

## 5. Keputusan Ruang Lingkup

### MVP

MVP berfokus pada:

- pengelolaan penelitian dan versi kuesioner;
- undangan pakar;
- pengisian kuesioner dengan autosave;
- validasi dan final submission;
- perhitungan AHP individual;
- Consistency Ratio;
- agregasi bobot antarpakar;
- analisis CVI;
- dashboard dan ekspor.

### Di luar MVP

- pengelolaan aset lelang;
- normalisasi atribut alternatif;
- perhitungan dan pemeringkatan SAW;
- integrasi sistem e-lelang eksternal;
- tanda tangan digital tersertifikasi;
- aplikasi mobile native.

Modul SAW dapat menjadi fase berikutnya setelah bobot kriteria AHP tervalidasi.

## 6. Rekomendasi Transformasi UI

Prototipe tidak perlu dibuang. Gunakan sebagai referensi visual dan pecah menjadi komponen:

- `QuestionnaireShell.vue`
- `QuestionnaireStepper.vue`
- `ProgressBar.vue`
- `ExpertProfileStep.vue`
- `ConsentStep.vue`
- `CriteriaValidationStep.vue`
- `AhpInstructionStep.vue`
- `PairwiseCategoryStep.vue`
- `PairwiseCard.vue`
- `GeneralAssessmentStep.vue`
- `FinalConfirmationStep.vue`
- `SubmissionReview.vue`
- `AutosaveIndicator.vue`

Setiap komponen hanya menangani tampilan. Validasi, autosave, perhitungan, dan otorisasi harus berada pada layer yang tepat.

# ERD Sistem Kuesioner Pakar AHP

Diagram lengkap tersedia pada `erd-kuesioner-ahp.mmd`.

## 1. Prinsip Desain Data

1. **Versioning:** seluruh respons selalu merujuk ke satu `questionnaire_version`. Master versi yang telah dipublikasikan tidak dapat diedit.
2. **Auditability:** data mentah perbandingan tidak ditimpa oleh hasil perhitungan.
3. **Reproducibility:** hasil AHP menyimpan `algorithm_version` dan waktu kalkulasi.
4. **Canonical pair:** satu pasangan kriteria hanya disimpan sekali dalam urutan kiri-kanan yang tetap.
5. **Draft safety:** submission memiliki `lock_version` untuk mencegah konflik autosave.
6. **Privacy:** token disimpan sebagai hash; IP bila diperlukan disimpan sebagai hash, bukan nilai mentah.

## 2. Kelompok Entitas

### 2.1 Pengguna dan proyek

- `users`
- `research_projects`
- `research_project_members`
- `audit_logs`

Satu proyek dapat dimiliki dan dikelola oleh beberapa pengguna. Role minimal: `owner`, `researcher`, dan `viewer`.

### 2.2 Definisi kuesioner

- `questionnaires`
- `questionnaire_versions`
- `asset_categories`
- `criteria`
- `consent_items`
- `general_statements`

`questionnaires` adalah identitas logis. `questionnaire_versions` adalah snapshot yang benar-benar diisi responden.

### 2.3 Pakar dan undangan

- `experts`
- `competency_options`
- `expert_competencies`
- `invitations`

`assigned_category_ids` pada MVP dapat berupa JSON karena hanya merupakan konfigurasi undangan. Bila kebutuhan query semakin kompleks, ubah menjadi tabel pivot `invitation_categories`.

### 2.4 Jawaban

- `submissions`
- `submission_consents`
- `criterion_validations`
- `pairwise_comparisons`
- `general_ratings`
- `submission_signatures`

### 2.5 Hasil analisis

- `ahp_consistency_results`
- `ahp_individual_weights`
- `ahp_group_runs`
- `ahp_group_weights`

Hasil analisis dapat dihapus dan dihitung ulang tanpa menghapus jawaban mentah.

## 3. Aturan Kolom Pairwise

`pairwise_comparisons` menyimpan:

- `left_criterion_id`;
- `right_criterion_id`;
- `preferred_criterion_id`, nullable bila intensitas 1;
- `intensity`, integer 1–9;
- `numeric_ratio`, nilai canonical dari kiri terhadap kanan.

Contoh:

- kiri lebih penting dengan intensitas 5 → `numeric_ratio = 5`;
- kanan lebih penting dengan intensitas 5 → `numeric_ratio = 0.2`;
- sama penting → `numeric_ratio = 1`, `preferred_criterion_id = null`.

`numeric_ratio` boleh dihitung saat query, tetapi menyimpannya mempermudah audit dan ekspor. Server tetap harus memverifikasi konsistensi dengan `preferred_criterion_id` dan `intensity`.

## 4. Constraint dan Indeks Wajib

### Unique constraints

```text
research_project_members (research_project_id, user_id)
questionnaire_versions (questionnaire_id, version_number)
asset_categories (questionnaire_version_id, code)
criteria (asset_category_id, code)
expert_competencies (expert_id, competency_option_id)
submission_consents (submission_id, consent_item_id)
criterion_validations (submission_id, criterion_id)
general_ratings (submission_id, general_statement_id)
ahp_individual_weights (submission_id, criterion_id)
ahp_consistency_results (submission_id, asset_category_id)
ahp_group_weights (ahp_group_run_id, criterion_id)
```

Untuk pairwise:

```text
pairwise_comparisons
(submission_id, asset_category_id, left_criterion_id, right_criterion_id)
```

### Check constraints/application validation

- `experience_years >= 0`;
- `intensity BETWEEN 1 AND 9`;
- `rating BETWEEN 1 AND 5`;
- `relevance_code IN ('SR','R','KR','TR')`;
- `left_criterion_id != right_criterion_id`;
- kedua kriteria berasal dari kategori yang sama;
- `preferred_criterion_id` harus salah satu dari kiri atau kanan;
- jika `intensity = 1`, preferred boleh null;
- jika `intensity > 1`, preferred wajib terisi;
- `weight BETWEEN 0 AND 1`;
- `cr_threshold` default 0.10.

### Indeks pencarian

- `invitations(token_hash)` unique;
- `invitations(status, expires_at)`;
- `submissions(questionnaire_version_id, status)`;
- `submissions(expert_id, questionnaire_version_id)`;
- `submissions(last_saved_at)`;
- `pairwise_comparisons(submission_id, asset_category_id)`;
- `criterion_validations(criterion_id, relevance_code)`;
- `audit_logs(research_project_id, created_at)`.

## 5. Lifecycle Data

### Questionnaire version

```text
DRAFT → PUBLISHED → ARCHIVED
```

- `DRAFT`: master dapat diedit.
- `PUBLISHED`: struktur dikunci, undangan dapat dikirim.
- `ARCHIVED`: tidak menerima undangan baru, data tetap dapat dianalisis.

### Invitation

```text
DRAFT → SENT → OPENED → COMPLETED
                 ├→ EXPIRED
                 └→ REVOKED
```

### Submission

```text
DRAFT → IN_REVIEW → SUBMITTED → LOCKED
          ↑             │
          └── REOPENED ─┘
```

Rekomendasi penyederhanaan MVP:

```text
DRAFT → SUBMITTED
          │
          └→ REOPENED → SUBMITTED
```

## 6. Snapshot dan Immutability

Saat final submit:

1. validasi kelengkapan dijalankan;
2. kalkulasi AHP dijalankan;
3. checksum payload final dibuat;
4. `submitted_at` diisi;
5. status menjadi `SUBMITTED`;
6. jawaban tidak dapat diubah kecuali peneliti melakukan reopen;
7. tindakan reopen dicatat di audit log.

## 7. Data yang Tidak Perlu Disimpan

- sudut rotasi visual timbangan;
- posisi slider -8 sampai +8 sebagai format utama;
- label kategori yang dapat diperoleh dari foreign key;
- progress per field bila dapat dihitung ulang.

Posisi slider merupakan concern frontend. Backend menerima bentuk domain: `preferred_criterion_id` dan `intensity`.

<?php

namespace Database\Seeders;

use App\Models\AssetCategory;
use App\Models\ConsentItem;
use App\Models\Criterion;
use App\Models\GeneralStatement;
use App\Models\Questionnaire;
use App\Models\QuestionnaireVersion;
use App\Models\ResearchProject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AHPQuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        // 0. User
        $user = \App\Models\User::firstOrCreate(
            ['email' => 'admin@ahpexperts.test'],
            [
                'name' => 'Admin AHP',
                'password' => bcrypt('password'),
            ]
        );

        // 1. Project
        $project = ResearchProject::create([
            'created_by' => $user->id,
            'code' => 'AHP-001',
            'title' => 'Sistem Pendukung Keputusan Nilai Limit Aset E-Lelang Menggunakan AHP-SAW',
            'researcher_name' => 'Peneliti Utama',
            'institution' => 'Universitas Indonesia',
            'status' => 'active',
        ]);

        // 2. Questionnaire
        $questionnaire = Questionnaire::create([
            'research_project_id' => $project->id,
            'name' => 'Penentuan Bobot Kriteria Nilai Limit Aset E-Lelang Menggunakan Analytical Hierarchy Process',
            'description' => 'Kuesioner ini disusun untuk memperoleh penilaian pakar mengenai tingkat kepentingan kriteria.',
        ]);

        // 3. Version
        $version = QuestionnaireVersion::create([
            'questionnaire_id' => $questionnaire->id,
            'version_number' => 1,
            'public_title' => 'Penentuan Bobot Kriteria Nilai Limit Aset E-Lelang',
            'introduction' => "Yth. Bapak/Ibu Pakar,\n\nKuesioner ini disusun untuk memperoleh penilaian pakar mengenai tingkat kepentingan kriteria yang digunakan dalam penentuan rekomendasi nilai limit awal aset lelang.\n\nPenelitian menggunakan metode Analytical Hierarchy Process (AHP) untuk menentukan bobot kriteria dan Simple Additive Weighting (SAW) untuk menghitung nilai preferensi serta pemeringkatan aset. Kriteria dibedakan berdasarkan tiga kategori aset: Tanah dan Bangunan, Kendaraan, dan Elektronik.\n\nJawaban Bapak/Ibu akan digunakan secara akademis sebagai dasar pembentukan bobot kriteria. Identitas responden akan dijaga kerahasiaannya dan dapat ditampilkan dalam laporan penelitian menggunakan kode pakar.",
            'status' => 'published',
            'estimated_minutes' => 25,
            'published_at' => now(),
        ]);

        // 4. Consents
        $consents = [
            "Saya bersedia menjadi responden pakar dalam penelitian ini.",
            "Penilaian diberikan berdasarkan pengetahuan dan pengalaman profesional saya.",
            "Saya memahami bahwa hasil penilaian digunakan untuk kepentingan akademik.",
            "Saya memberikan izin kepada peneliti untuk mengolah jawaban dalam bentuk anonim."
        ];
        foreach ($consents as $idx => $statement) {
            ConsentItem::create([
                'questionnaire_version_id' => $version->id,
                'statement' => $statement,
                'is_required' => true,
                'display_order' => $idx + 1,
            ]);
        }

        // 5. Categories & Criteria
        $categoriesData = [
            [
                'code' => 'TB', 'name' => 'Tanah dan Bangunan', 'description' => 'Kategori Tanah dan Bangunan',
                'criteria' => [
                    ['code' => 'TB01', 'name' => 'Lokasi dan Aksesibilitas', 'def' => 'Kemudahan akses, kondisi jalan, dan kedekatan dengan pusat kegiatan'],
                    ['code' => 'TB02', 'name' => 'Legalitas', 'def' => 'Kejelasan dan kekuatan dokumen kepemilikan aset'],
                    ['code' => 'TB03', 'name' => 'Luas', 'def' => 'Luas tanah dan/atau luas bangunan yang dapat dimanfaatkan'],
                    ['code' => 'TB04', 'name' => 'Kondisi Fisik', 'def' => 'Kondisi struktur, material, serta tingkat kerusakan bangunan'],
                    ['code' => 'TB05', 'name' => 'Fasilitas Sekitar', 'def' => 'Ketersediaan fasilitas pendidikan, kesehatan, perdagangan, dan transportasi'],
                    ['code' => 'TB06', 'name' => 'Lingkungan dan Risiko', 'def' => 'Tingkat risiko banjir, longsor, pencemaran, keamanan, atau gangguan lingkungan'],
                    ['code' => 'TB07', 'name' => 'Potensi Pengembangan', 'def' => 'Peluang renovasi, perubahan fungsi, atau pengembangan aset'],
                ]
            ],
            [
                'code' => 'KD', 'name' => 'Kendaraan', 'description' => 'Kategori Kendaraan',
                'criteria' => [
                    ['code' => 'KD01', 'name' => 'Kondisi Mesin', 'def' => 'Kondisi komponen mesin dan kelayakan operasional kendaraan'],
                    ['code' => 'KD02', 'name' => 'Performa', 'def' => 'Kualitas akselerasi, pengereman, kemudi, dan kenyamanan operasi'],
                    ['code' => 'KD03', 'name' => 'Kilometer', 'def' => 'Jarak tempuh yang menggambarkan intensitas penggunaan kendaraan'],
                    ['code' => 'KD04', 'name' => 'Tahun Produksi', 'def' => 'Tahun pembuatan sebagai indikator umur dan depresiasi'],
                    ['code' => 'KD05', 'name' => 'Riwayat Kendaraan', 'def' => 'Riwayat servis, kecelakaan, kepemilikan, pajak, dan dokumen'],
                    ['code' => 'KD06', 'name' => 'Merek atau Model', 'def' => 'Reputasi merek, permintaan pasar, dan ketersediaan suku cadang'],
                    ['code' => 'KD07', 'name' => 'Kondisi Fisik', 'def' => 'Kondisi eksterior, interior, rangka, cat, dan kelengkapan bodi'],
                ]
            ],
            [
                'code' => 'EL', 'name' => 'Elektronik', 'description' => 'Kategori Elektronik',
                'criteria' => [
                    ['code' => 'EL01', 'name' => 'Kondisi Barang', 'def' => 'Kondisi fisik, tingkat kerusakan, dan kualitas tampilan perangkat'],
                    ['code' => 'EL02', 'name' => 'Spesifikasi Teknis', 'def' => 'Kapasitas dan konfigurasi perangkat sesuai jenis elektronik'],
                    ['code' => 'EL03', 'name' => 'Performa atau Fungsi', 'def' => 'Kemampuan perangkat menjalankan fungsi utamanya'],
                    ['code' => 'EL04', 'name' => 'Usia Pemakaian', 'def' => 'Lama penggunaan dan tingkat keusangan teknologi'],
                    ['code' => 'EL05', 'name' => 'Merek', 'def' => 'Reputasi produsen, kualitas, serta permintaan pasar'],
                    ['code' => 'EL06', 'name' => 'Kelengkapan', 'def' => 'Ketersediaan aksesori, kotak, dokumen, pengisi daya, dan garansi'],
                ]
            ]
        ];

        foreach ($categoriesData as $idx => $catData) {
            $cat = AssetCategory::create([
                'questionnaire_version_id' => $version->id,
                'code' => $catData['code'],
                'name' => $catData['name'],
                'display_order' => $idx + 1,
            ]);

            foreach ($catData['criteria'] as $cIdx => $critData) {
                Criterion::create([
                    'asset_category_id' => $cat->id,
                    'code' => $critData['code'],
                    'name' => $critData['name'],
                    'definition' => $critData['def'],
                    'display_order' => $cIdx + 1,
                ]);
            }
        }

        // 6. General Statements
        $statementsUmum = [
            "Kriteria telah mewakili karakteristik utama setiap kategori aset",
            "Pemisahan kriteria berdasarkan kategori aset sudah tepat",
            "Kriteria dapat digunakan dalam proses penilaian aset lelang",
            "Kriteria dapat dipahami dan diukur secara operasional",
            "Model dapat membantu meningkatkan konsistensi penentuan nilai limit awal",
            "Hasil model layak digunakan sebagai rekomendasi awal bagi pengambil keputusan"
        ];
        
        foreach ($statementsUmum as $idx => $stmt) {
            GeneralStatement::create([
                'questionnaire_version_id' => $version->id,
                'statement' => $stmt,
                'display_order' => $idx + 1,
            ]);
        }
    }
}

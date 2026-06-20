<?php

namespace Database\Seeders;

use App\Models\ResearchProject;
use App\Models\Questionnaire;
use App\Enums\QuestionnaireVersionStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionnaireSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Asumsikan ada project pertama
            $project = ResearchProject::first();

            if (!$project) {
                $this->command->warn('Tolong jalankan DatabaseSeeder (atau buat ResearchProject) terlebih dahulu.');
                return;
            }

            // Buat Kuesioner
            $questionnaire = Questionnaire::create([
                'research_project_id' => $project->id,
                'name' => 'Kuesioner Kualitas Layanan (WebQual 4.0)',
                'description' => 'Kuesioner untuk mengukur kualitas layanan website menggunakan metode AHP.',
            ]);

            // Buat Versi 1
            $version = $questionnaire->versions()->create([
                'version_number' => 1,
                'status' => QuestionnaireVersionStatus::Draft,
                'public_title' => 'Evaluasi Kualitas Website Akademik',
                'introduction' => 'Terima kasih atas partisipasi Anda dalam survei ini. Data Anda akan dijaga kerahasiaannya.',
                'estimated_minutes' => 15,
            ]);

            // Consent Items
            $version->consentItems()->create([
                'statement' => 'Saya bersedia mengisi kuesioner ini secara sukarela.',
                'display_order' => 1,
                'is_required' => true,
            ]);

            // General Statements
            $version->generalStatements()->create([
                'statement' => 'Secara keseluruhan, saya puas dengan website ini.',
                'display_order' => 1,
                'is_required' => true,
            ]);
            $version->generalStatements()->create([
                'statement' => 'Saya akan merekomendasikan website ini kepada orang lain.',
                'display_order' => 2,
                'is_required' => false,
            ]);

            // Categories & Criteria (WebQual 4.0 example)
            $catUsability = $version->categories()->create([
                'code' => 'US',
                'name' => 'Usability (Kualitas Penggunaan)',
                'display_order' => 1,
            ]);
            $catUsability->criteria()->createMany([
                ['code' => 'US1', 'name' => 'Mudah dipelajari', 'display_order' => 1],
                ['code' => 'US2', 'name' => 'Mudah bernavigasi', 'display_order' => 2],
                ['code' => 'US3', 'name' => 'Desain menarik', 'display_order' => 3],
            ]);

            $catInfo = $version->categories()->create([
                'code' => 'IQ',
                'name' => 'Information Quality (Kualitas Informasi)',
                'display_order' => 2,
            ]);
            $catInfo->criteria()->createMany([
                ['code' => 'IQ1', 'name' => 'Informasi akurat', 'display_order' => 1],
                ['code' => 'IQ2', 'name' => 'Informasi relevan', 'display_order' => 2],
            ]);

            $catService = $version->categories()->create([
                'code' => 'SQ',
                'name' => 'Service Interaction Quality (Kualitas Interaksi)',
                'display_order' => 3,
            ]);
            $catService->criteria()->createMany([
                ['code' => 'SQ1', 'name' => 'Aman bertransaksi', 'display_order' => 1],
                ['code' => 'SQ2', 'name' => 'Reputasi baik', 'display_order' => 2],
            ]);
        });
    }
}

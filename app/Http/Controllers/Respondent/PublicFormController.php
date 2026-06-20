<?php

namespace App\Http\Controllers\Respondent;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use App\Models\QuestionnaireVersion;
use Illuminate\Http\Request;

class PublicFormController extends Controller
{
    public function start(Request $request, $versionId)
    {
        $version = QuestionnaireVersion::where('status', 'published')->findOrFail($versionId);

        // Periksa apakah ada expert_id di sesi untuk version yang sama
        $expertId = $request->session()->get('respondent_expert_id');
        $sessionVersionId = $request->session()->get('respondent_version_id');

        if (!$expertId || $sessionVersionId != $versionId) {
            // Buat record expert dummy/kosong
            $expert = Expert::create([
                'expert_code' => 'PUB-' . strtoupper(uniqid()),
                'full_name' => 'Responden',
                'email' => uniqid() . '@public.respondent',
                'institution' => '-',
                'position' => '-',
                'education' => '-',
                'expertise_field' => '-',
                'experience_years' => 0,
                'experience_summary' => null,
            ]);
            $expertId = $expert->id;
        }

        // Set session
        $request->session()->put('respondent_expert_id', $expertId);
        $request->session()->put('respondent_version_id', $version->id);
        $request->session()->forget('respondent_invitation_id'); // Tidak menggunakan undangan

        return redirect()->route('respondent.intro');
    }
}

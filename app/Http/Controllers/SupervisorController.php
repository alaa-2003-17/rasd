<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Assessment;
use App\Models\ReviewComment;
use App\Models\User;
use App\Models\Governorate;
use Barryvdh\DomPDF\Facade\Pdf;
class SupervisorController extends Controller
{
    public function dashboard()
    {
        $assessments = Assessment::with(['building.neighborhood.governorate', 'engineer'])
            ->latest()
            ->get();

        return view('supervisor.dashboard', compact('assessments'));
    }

    public function review($id)
    {
        $assessment = Assessment::with([
            'building.neighborhood.governorate',
            'engineer',
            'items',
            'comments.supervisor'
        ])->findOrFail($id);

        return view('supervisor.review', compact('assessment'));
    }

    public function approve($id)
    {
        $assessment = Assessment::findOrFail($id);
        $assessment->update([
            'status'        => 'Approved',
            'supervisor_id' => Auth::id(),
            'reviewed_at'   => now(),
        ]);

        return redirect()->route('supervisor.dashboard')
            ->with('success', 'تم اعتماد التقييم بنجاح!');
    }

    public function returnForRevision(Request $request, $id)
    {
        $request->validate([
            'comment_text' => 'required|string|min:3',
        ]);

        $assessment = Assessment::findOrFail($id);
        $assessment->update([
            'status'        => 'Needs Revision',
            'supervisor_id' => Auth::id(),
            'reviewed_at'   => now(),
        ]);

        ReviewComment::create([
            'assessment_id' => $assessment->id,
            'supervisor_id' => Auth::id(),
            'comment_text'  => $request->comment_text,
        ]);

        return redirect()->route('supervisor.dashboard')
            ->with('success', 'تم إرجاع التقييم للمهندس مع إضافة ملاحظات التعديل.');
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('supervisor.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:Engineer,Supervisor',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'تم إنشاء حساب المستخدم بنجاح!');
    }

    public function statistics()
    {
        $totalApproved = Assessment::where('status', 'Approved')->count();

        $byGovernorate = Governorate::withCount(['neighborhoods as approved_count' => function ($query) {
            $query->join('buildings', 'neighborhoods.id', '=', 'buildings.neighborhood_id')
                  ->join('assessments', 'buildings.id', '=', 'assessments.building_id')
                  ->where('assessments.status', 'Approved');
        }])->get();

        return view('supervisor.statistics', compact('totalApproved', 'byGovernorate'));
    }

    public function downloadPdf($id)
    {
        $assessment = Assessment::with(['building.neighborhood.governorate', 'engineer', 'items'])
            ->where('status', 'Approved')
            ->findOrFail($id);

        $buildingName = $this->formatArabic($assessment->building->building_name);
        $location     = $this->formatArabic(
            $assessment->building->neighborhood->governorate->governorate_name . ' - ' .
            $assessment->building->neighborhood->neighborhood_name
        );
        $engineerName = $this->formatArabic($assessment->engineer->name);

        $pdf = Pdf::loadView('supervisor.pdf_report', compact(
            'assessment', 'buildingName', 'location', 'engineerName'
        ));

        return $pdf->download('rasd-report-' . $assessment->building->building_number . '.pdf');
    }
    // دالة ربط وعكس الحروف العربية للـ PDF بدون مكتبات خارجية
    private function formatArabic($text)
    {
        if (empty($text)) return '';

        $arabicGlyphs = [
            'ا' => ['ﺎ', 'ﺎ', 'ا', 'ا'], 'أ' => ['ﺄ', 'ﺄ', 'أ', 'أ'], 'إ' => ['ﺈ', 'ﺈ', 'إ', 'إ'], 'آ' => ['ﺂ', 'ﺂ', 'آ', 'آ'],
            'ب' => ['ﺐ', 'ﺒ', 'ﺑ', 'ب'], 'ت' => ['ﺖ', 'ﺘ', 'ﺗ', 'ت'], 'ث' => ['ﺚ', 'ﺜ', 'ﺛ', 'ث'], 'ج' => ['ﺞ', 'ﺠ', 'ﺟ', 'ج'],
            'ح' => ['ﺢ', 'ﺤ', 'ﺣ', 'ح'], 'خ' => ['ﺦ', 'ﺨ', 'ﺧ', 'خ'], 'د' => ['ﺪ', 'ﺪ', 'د', 'د'], 'ذ' => ['ﺬ', 'ﺬ', 'ذ', 'ذ'],
            'ر' => ['ﺮ', 'ﺮ', 'ر', 'ر'], 'ز' => ['ﺰ', 'ﺰ', 'ز', 'ز'], 'س' => ['ﺲ', 'ﺴ', 'ﺳ', 'س'], 'ش' => ['ﺶ', 'ﺸ', 'ﺷ', 'ش'],
            'ص' => ['ﺺ', 'ﺼ', 'ﺻ', 'ص'], 'ض' => ['ﺾ', 'ﻀ', 'ﺿ', 'ض'], 'ط' => ['ﻂ', 'ﻄ', 'ﻃ', 'ط'], 'ظ' => ['ﻆ', 'ﻈ', 'ﻇ', 'ظ'],
            'ع' => ['ﻊ', 'ﻌ', 'ﻋ', 'ع'], 'غ' => ['ﻎ', 'ﻐ', 'ﻏ', 'غ'], 'ف' => ['ﻒ', 'ﻔ', 'ﻓ', 'ف'], 'ق' => ['ﻖ', 'ﻘ', 'ﻗ', 'ق'],
            'ك' => ['ﻚ', 'ﻜ', 'ﻛ', 'ك'], 'ل' => ['ﻞ', 'ﻠ', 'ﻟ', 'ل'], 'م' => ['ﻢ', 'ﻤ', 'ﻣ', 'م'], 'ن' => ['ﻦ', 'ﻨ', 'ﻧ', 'ن'],
            'ه' => ['ﻪ', 'ﻬ', 'ﻫ', 'ه'], 'ة' => ['ﺔ', 'ﺔ', 'ة', 'ة'], 'و' => ['ﻮ', 'ﻮ', 'و', 'و'], 'ؤ' => ['ﺆ', 'ﺆ', 'ؤ', 'ؤ'],
            'ي' => ['ﻲ', 'ﻴ', 'ﻳ', 'ي'], 'ى' => ['ﻰ', 'ﻰ', 'ى', 'ى'], 'ئ' => ['ﺊ', 'ﺌ', 'ﺋ', 'ئ'], 'ء' => ['ء', 'ء', 'ء', 'ء'],
        ];
        $nonJoiners = ['ا', 'أ', 'إ', 'آ', 'د', 'ذ', 'ر', 'ز', 'و', 'ؤ', 'ة', 'ى', 'ء'];

        $words = explode(' ', $text);
        $formattedWords = [];

        foreach ($words as $word) {
            $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
            $len = count($chars);
            $shaped = [];

            for ($i = 0; $i < $len; $i++) {
                $curr = $chars[$i];
                if (!isset($arabicGlyphs[$curr])) {
                    $shaped[] = $curr;
                    continue;
                }
                $prev = ($i > 0) ? $chars[$i - 1] : null;
                $next = ($i < $len - 1) ? $chars[$i + 1] : null;

                $canJoinPrev = $prev && isset($arabicGlyphs[$prev]) && !in_array($prev, $nonJoiners);
                $canJoinNext = $next && isset($arabicGlyphs[$next]) && !in_array($curr, $nonJoiners);

                if ($canJoinPrev && $canJoinNext) $shaped[] = $arabicGlyphs[$curr][1];
                elseif ($canJoinPrev) $shaped[] = $arabicGlyphs[$curr][0];
                elseif ($canJoinNext) $shaped[] = $arabicGlyphs[$curr][2];
                else $shaped[] = $arabicGlyphs[$curr][3];
            }
            $formattedWords[] = implode('', array_reverse($shaped));
        }

        return implode(' ', array_reverse($formattedWords));
    }


}

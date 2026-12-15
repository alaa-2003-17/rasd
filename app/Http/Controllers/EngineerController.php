<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Governorate;
use App\Models\Neighborhood;
use App\Models\Building;
use App\Models\Assessment;
use App\Models\AssessmentItem;

class EngineerController extends Controller
{
    public function dashboard()
    {
        $buildings = Building::with(['neighborhood.governorate', 'assessment'])
            ->where('engineer_id', Auth::id())
            ->latest()
            ->get();

        return view('engineer.dashboard', compact('buildings'));
    }

    public function create()
    {
        $governorates = Governorate::all();
        return view('engineer.create_assessment', compact('governorates'));
    }

    public function getNeighborhoods($governorate_id)
    {
        $neighborhoods = Neighborhood::where('governorate_id', $governorate_id)->get();
        return response()->json($neighborhoods);
    }

    // دالة حساب مؤشر الضرر الموزون (الأعمدة والأساسات هما الأهم بوزن 35% لكل منهما)
    private function calculateWeightedDamage(array $categories): float
    {
        $damageScores = [
            'No Damage'       => 0,
            'Slight Damage'   => 25,
            'Moderate Damage' => 50,
            'Severe Damage'   => 75,
            'Destruction'     => 100,
        ];

        // الأوزان الهندسية للعناصر الإنشائية (المجموع = 1.00)
        $structuralWeights = [
            'Columns'     => 0.35, // الأعمدة: 35% (الأهم)
            'Foundations' => 0.35, // الأساسات: 35% (الأهم)
            'Slabs'       => 0.15, // الأسقف: 15%
            'Walls'       => 0.10, // الجدران: 10%
            'Stairs'      => 0.05, // الأدراج: 5%
        ];

        $weightedTotal = 0;
        foreach ($categories as $category => $level) {
            $score = $damageScores[$level] ?? 0;
            $weight = $structuralWeights[$category] ?? 0;
            $weightedTotal += ($score * $weight);
        }

        // قاعدة أمان هندسية: إذا دُمرت الأعمدة أو الأساسات كلياً، لا يقل مؤشر الخطورة الإجمالي عن 85%
        $columnsDestroyed = ($categories['Columns'] ?? '') === 'Destruction';
        $foundationsDestroyed = ($categories['Foundations'] ?? '') === 'Destruction';

        if (($columnsDestroyed || $foundationsDestroyed) && $weightedTotal < 85) {
            return 85.00;
        }

        return round($weightedTotal, 2);
    }

    public function store(Request $request)
    {
        $request->validate([
            'building_name'    => 'required|string|max:255',
            'building_number'  => 'required|string|max:50',
            'number_of_floors' => 'required|integer|min:1',
            'neighborhood_id'  => 'required|exists:neighborhoods,id',
            'detailed_address' => 'nullable|string',
            'categories'       => 'required|array|size:5',
            'categories.*'     => 'required|in:No Damage,Slight Damage,Moderate Damage,Severe Damage,Destruction',
        ]);

        $damageIndicator = $this->calculateWeightedDamage($request->categories);

        DB::transaction(function () use ($request, $damageIndicator) {
            $building = Building::create([
                'building_name'    => $request->building_name,
                'building_number'  => $request->building_number,
                'number_of_floors' => $request->number_of_floors,
                'detailed_address' => $request->detailed_address,
                'engineer_id'      => Auth::id(),
                'neighborhood_id'  => $request->neighborhood_id,
            ]);

            $assessment = Assessment::create([
                'building_id'      => $building->id,
                'engineer_id'      => Auth::id(),
                'assessment_date'  => now()->toDateString(),
                'damage_indicator' => $damageIndicator,
                'status'           => 'Pending',
                'submitted_at'     => now(),
            ]);

            foreach ($request->categories as $category => $level) {
                AssessmentItem::create([
                    'assessment_id'       => $assessment->id,
                    'structural_category' => $category,
                    'damage_level'        => $level,
                ]);
            }
        });

        return redirect()->route('engineer.dashboard')
            ->with('success', 'تم تسجيل المبنى وحساب مؤشر الضرر الموزون وإرسال التقييم للمشرف بنجاح!');
    }

    public function edit($id)
    {
        $assessment = Assessment::with(['building.neighborhood.governorate', 'items', 'comments.supervisor'])
            ->where('engineer_id', Auth::id())
            ->where('status', 'Needs Revision')
            ->findOrFail($id);

        $governorates = Governorate::all();
        $neighborhoods = Neighborhood::where('governorate_id', $assessment->building->neighborhood->governorate_id)->get();

        return view('engineer.edit_assessment', compact('assessment', 'governorates', 'neighborhoods'));
    }

    public function update(Request $request, $id)
    {
        $assessment = Assessment::where('engineer_id', Auth::id())
            ->where('status', 'Needs Revision')
            ->findOrFail($id);

        $request->validate([
            'building_name'    => 'required|string|max:255',
            'building_number'  => 'required|string|max:50',
            'number_of_floors' => 'required|integer|min:1',
            'neighborhood_id'  => 'required|exists:neighborhoods,id',
            'detailed_address' => 'nullable|string',
            'categories'       => 'required|array|size:5',
            'categories.*'     => 'required|in:No Damage,Slight Damage,Moderate Damage,Severe Damage,Destruction',
        ]);

        $damageIndicator = $this->calculateWeightedDamage($request->categories);

        DB::transaction(function () use ($request, $assessment, $damageIndicator) {
            $assessment->building->update([
                'building_name'    => $request->building_name,
                'building_number'  => $request->building_number,
                'number_of_floors' => $request->number_of_floors,
                'detailed_address' => $request->detailed_address,
                'neighborhood_id'  => $request->neighborhood_id,
            ]);

            $assessment->update([
                'damage_indicator' => $damageIndicator,
                'status'           => 'Pending',
                'submitted_at'     => now(),
            ]);

            foreach ($request->categories as $category => $level) {
                AssessmentItem::where('assessment_id', $assessment->id)
                    ->where('structural_category', $category)
                    ->update(['damage_level' => $level]);
            }
        });

        return redirect()->route('engineer.dashboard')
            ->with('success', 'تم تعديل التقييم وإعادة إرساله للمراجعة بنجاح!');
    }
}

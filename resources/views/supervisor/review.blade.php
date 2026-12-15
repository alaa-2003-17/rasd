<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مراجعة التقييم - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">مراجعة تقييم المبنى: {{ $assessment->building->building_name }}</h5>
            <a href="{{ route('supervisor.dashboard') }}" class="btn btn-sm btn-light">رجوع</a>
        </div>

        <div class="card-body">
            <h6 class="text-primary border-bottom pb-2">1. بيانات المبنى</h6>
            <div class="row mb-4">
                <div class="col-md-4"><strong>رقم المبنى:</strong> {{ $assessment->building->building_number }}</div>
                <div class="col-md-4"><strong>عدد الطوابق:</strong> {{ $assessment->building->number_of_floors }}</div>
                <div class="col-md-4"><strong>الموقع:</strong> {{ $assessment->building->neighborhood->governorate->governorate_name }} - {{ $assessment->building->neighborhood->neighborhood_name }}</div>
                <div class="col-md-6 mt-2"><strong>العنوان التفصيلي:</strong> {{ $assessment->building->detailed_address ?? 'غير محدد' }}</div>
                <div class="col-md-6 mt-2"><strong>مؤشر الضرر الموزون:</strong> <span class="badge bg-danger fs-6">{{ $assessment->damage_indicator }}%</span></div>
            </div>

            <h6 class="text-primary border-bottom pb-2">2. تقييم العناصر الإنشائية وأوزانها</h6>
            @php
                $categoryDetails = [
                    'Columns'     => ['name' => 'الأعمدة (Columns) - عنصر حرج', 'weight' => '35%'],
                    'Foundations' => ['name' => 'الأساسات (Foundations) - عنصر حرج', 'weight' => '35%'],
                    'Slabs'       => ['name' => 'الأسقف (Slabs)', 'weight' => '15%'],
                    'Walls'       => ['name' => 'الجدران (Walls)', 'weight' => '10%'],
                    'Stairs'      => ['name' => 'الأدراج (Stairs)', 'weight' => '5%'],
                ];
            @endphp
            <table class="table table-bordered text-center mb-4">
                <thead class="table-light">
                    <tr>
                        <th>العنصر الإنشائي</th>
                        <th>الوزن الهندسي</th>
                        <th>مستوى الضرر المسجل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assessment->items as $item)
                        @php $isCritical = in_array($item->structural_category, ['Columns', 'Foundations']); @endphp
                        <tr class="{{ $isCritical ? 'table-danger' : '' }}">
                            <td class="fw-bold">{{ $categoryDetails[$item->structural_category]['name'] ?? $item->structural_category }}</td>
                            <td><span class="badge {{ $isCritical ? 'bg-danger' : 'bg-secondary' }}">{{ $categoryDetails[$item->structural_category]['weight'] ?? '-' }}</span></td>
                            <td><strong>{{ $item->damage_level }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($assessment->comments->count() > 0)
                <h6 class="text-danger border-bottom pb-2">سجل ملاحظات المراجعة السابقة</h6>
                <ul class="list-group mb-4">
                    @foreach($assessment->comments as $comment)
                        <li class="list-group-item">
                            <strong>{{ $comment->supervisor->name }}:</strong> {{ $comment->comment_text }}
                            <span class="text-muted small d-block">{{ $comment->created_at }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if($assessment->status !== 'Approved')
                <div class="row g-3 border-top pt-3">
                    <div class="col-md-4">
                        <form method="POST" action="{{ route('supervisor.assessments.approve', $assessment->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2">اعتماد التقييم نهائياً (Approve)</button>
                        </form>
                    </div>

                    <div class="col-md-8">
                        <form method="POST" action="{{ route('supervisor.assessments.return', $assessment->id) }}" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="comment_text" class="form-control" placeholder="اكتب سبب الإرجاع للتعديل هنا..." required>
                            <button type="submit" class="btn btn-warning px-4">إرجاع للتعديل</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-success mb-0">هذا التقييم معتمد نهائياً.</div>
            @endif
        </div>
    </div>
</div>

</body>
</html>

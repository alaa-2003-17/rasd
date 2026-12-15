<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مبنى وتقييم الأضرار - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">تسجيل مبنى جديد وتقييم الأضرار الإنشائية</h5>
            <a href="{{ route('engineer.dashboard') }}" class="btn btn-sm btn-light">رجوع للوحة التحكم</a>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('engineer.assessments.store') }}">
                @csrf

                <h6 class="text-primary border-bottom pb-2 mb-3">1. البيانات الأساسية للمبنى والموقع الجغرافي</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">اسم المبنى / المالك</label>
                        <input type="text" name="building_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">رقم المبنى</label>
                        <input type="text" name="building_number" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">عدد الطوابق</label>
                        <input type="number" name="number_of_floors" class="form-control" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">المحافظة</label>
                        <select id="governorate" class="form-select" required>
                            <option value="">-- اختر المحافظة --</option>
                            @foreach($governorates as $gov)
                                <option value="{{ $gov->id }}">{{ $gov->governorate_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحي</label>
                        <select name="neighborhood_id" id="neighborhood" class="form-select" required disabled>
                            <option value="">-- اختر المحافظة أولاً --</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">تفاصيل العنوان (اختياري)</label>
                        <input type="text" name="detailed_address" class="form-control" placeholder="مثال: بجوار مسجد...">
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3">2. تقييم الأضرار للعناصر الإنشائية الخمسة (حسب الأهمية الإنشائية)</h6>
                @php
                    $categories = [
                        'Columns'     => ['label' => 'الأعمدة (Columns)', 'weight' => '35%', 'critical' => true],
                        'Foundations' => ['label' => 'الأساسات (Foundations)', 'weight' => '35%', 'critical' => true],
                        'Slabs'       => ['label' => 'الأسقف (Slabs)', 'weight' => '15%', 'critical' => false],
                        'Walls'       => ['label' => 'الجدران (Walls)', 'weight' => '10%', 'critical' => false],
                        'Stairs'      => ['label' => 'الأدراج (Stairs)', 'weight' => '5%', 'critical' => false],
                    ];
                    $levels = [
                        'No Damage'       => 'لا يوجد ضرر (No Damage)',
                        'Slight Damage'   => 'ضرر طفيف (Slight Damage)',
                        'Moderate Damage' => 'ضرر متوسط (Moderate Damage)',
                        'Severe Damage'   => 'ضرر جسيم (Severe Damage)',
                        'Destruction'     => 'دمار كلي (Destruction)',
                    ];
                @endphp

                <div class="row g-3 mb-4">
                    @foreach($categories as $key => $info)
                        <div class="col-md-6">
                            <div class="p-3 rounded border {{ $info['critical'] ? 'border-danger bg-danger bg-opacity-10' : 'bg-white' }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold mb-0 {{ $info['critical'] ? 'text-danger' : '' }}">
                                        {{ $info['label'] }}
                                        @if($info['critical'])
                                            <span class="badge bg-danger ms-1">عنصر حرج</span>
                                        @endif
                                    </label>
                                    <span class="badge {{ $info['critical'] ? 'bg-danger' : 'bg-secondary' }}">الوزن: {{ $info['weight'] }}</span>
                                </div>
                                <select name="categories[{{ $key }}]" class="form-select {{ $info['critical'] ? 'border-danger' : '' }}" required>
                                    <option value="">-- حدد مستوى الضرر --</option>
                                    @foreach($levels as $val => $text)
                                        <option value="{{ $val }}">{{ $text }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-success px-4">حفظ وإرسال التقييم للمراجعة</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('governorate').addEventListener('change', function() {
    const govId = this.value;
    const neighborhoodSelect = document.getElementById('neighborhood');

    neighborhoodSelect.innerHTML = '<option value="">جاري التحميل...</option>';
    neighborhoodSelect.disabled = true;

    if (govId) {
        fetch(`/engineer/neighborhoods/${govId}`)
            .then(response => response.json())
            .then(data => {
                neighborhoodSelect.innerHTML = '<option value="">-- اختر الحي --</option>';
                data.forEach(item => {
                    neighborhoodSelect.innerHTML += `<option value="${item.id}">${item.neighborhood_name}</option>`;
                });
                neighborhoodSelect.disabled = false;
            });
    } else {
        neighborhoodSelect.innerHTML = '<option value="">-- اختر المحافظة أولاً --</option>';
    }
});
</script>

</body>
</html>

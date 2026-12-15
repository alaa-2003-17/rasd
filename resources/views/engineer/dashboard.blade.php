<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المهندس - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand fw-bold">منصة رصد | لوحة المهندس ({{ Auth::user()->name }})</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-outline-light">تسجيل الخروج</button>
    </form>
</nav>

<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>المباني والتقييمات المسجلة</h4>
        <a href="{{ route('engineer.assessments.create') }}" class="btn btn-primary">+ إضافة مبنى وتقييم جديد</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>اسم المبنى</th>
                        <th>رقم المبنى</th>
                        <th>الموقع (المحافظة - الحي)</th>
                        <th>مؤشر الضرر</th>
                        <th>حالة التقييم</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buildings as $building)
                        <tr>
                            <td>{{ $building->id }}</td>
                            <td>{{ $building->building_name }}</td>
                            <td>{{ $building->building_number }}</td>
                            <td>{{ $building->neighborhood->governorate->governorate_name }} - {{ $building->neighborhood->neighborhood_name }}</td>
                            <td><strong>{{ $building->assessment->damage_indicator ?? 0 }}%</strong></td>
                            <td>
                                @php $status = $building->assessment->status ?? ''; @endphp
                                @if($status == 'Pending')
                                    <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                @elseif($status == 'Approved')
                                    <span class="badge bg-success">معتمد</span>
                                @elseif($status == 'Needs Revision')
                                    <span class="badge bg-danger">يحتاج تعديل</span>
                                @endif
                            </td>
                            <td>
                                @if($status == 'Needs Revision')
                                    <a href="{{ route('engineer.assessments.edit', $building->assessment->id) }}" class="btn btn-sm btn-warning">تعديل وإعادة إرسال</a>
                                @else
                                    <span class="text-muted small">لا يوجد إجراء</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted py-4">لا توجد مبانٍ مسجلة حتى الآن. اضغط على "إضافة مبنى وتقييم جديد" للبدء.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

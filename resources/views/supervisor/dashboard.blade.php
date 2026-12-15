<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة تحكم المشرف - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">منصة رصد | لوحة المشرف ({{ Auth::user()->name }})</span>
    <div class="d-flex gap-2">
        <a href="{{ route('supervisor.statistics') }}" class="btn btn-sm btn-outline-warning">الإحصائيات</a>
        <a href="{{ route('supervisor.users') }}" class="btn btn-sm btn-outline-info">إدارة المستخدمين</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-light">تسجيل الخروج</button>
        </form>
    </div>
</nav>

<div class="container my-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h4 class="mb-3">سجلات تقييم أضرار المباني</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>اسم المبنى</th>
                        <th>الموقع</th>
                        <th>المهندس المُقيِّم</th>
                        <th>مؤشر الضرر</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assessments as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->building->building_name }}</td>
                            <td>{{ $item->building->neighborhood->governorate->governorate_name }} - {{ $item->building->neighborhood->neighborhood_name }}</td>
                            <td>{{ $item->engineer->name }}</td>
                            <td><strong>{{ $item->damage_indicator }}%</strong></td>
                            <td>
                                @if($item->status == 'Pending')
                                    <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                @elseif($item->status == 'Approved')
                                    <span class="badge bg-success">معتمد</span>
                                @elseif($item->status == 'Needs Revision')
                                    <span class="badge bg-danger">يحتاج تعديل</span>
                                @endif
                            </td>
                            <td class="d-flex justify-content-center gap-2">
                                <a href="{{ route('supervisor.assessments.review', $item->id) }}" class="btn btn-sm btn-primary">مراجعة</a>
                                @if($item->status == 'Approved')
                                    <a href="{{ route('supervisor.assessments.pdf', $item->id) }}" class="btn btn-sm btn-danger">تقرير PDF</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-muted py-4">لا توجد تقييمات مقدمة حتى الآن.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

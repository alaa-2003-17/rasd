<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الإحصائيات - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/chart.umd.js') }}"></script>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>لوحة الإحصائيات والتقارير المعتمدة</h4>
        <a href="{{ route('supervisor.dashboard') }}" class="btn btn-secondary">رجوع للوحة المشرف</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h6 class="text-muted">إجمالي المباني المعتمدة رسمياً</h6>
                    <h3 class="text-primary mb-0">{{ $totalApproved }} مبنى</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h6 class="text-muted">عدد المحافظات المشمولة</h6>
                    <h3 class="text-success mb-0">{{ $byGovernorate->count() }} محافظات</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">توزيع المباني المعتمدة حسب المحافظة</div>
        <div class="card-body">
            <canvas id="damageChart" height="90"
                data-labels='@json($byGovernorate->pluck("governorate_name"))'
                data-counts='@json($byGovernorate->pluck("approved_count"))'>
            </canvas>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">التفصيل الرقمي للمحافظات</div>
        <div class="card-body">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>المحافظة</th>
                        <th>عدد المباني المعتمدة</th>
                        <th>النسبة المئوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($byGovernorate as $gov)
                        @php
                            $percent = $totalApproved > 0 ? round(($gov->approved_count / $totalApproved) * 100, 1) : 0;
                        @endphp
                        <tr>
                            <td>{{ $gov->governorate_name }}</td>
                            <td><span class="badge bg-primary">{{ $gov->approved_count }}</span></td>
                            <td>{{ $percent }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('damageChart');
    const labels = JSON.parse(ctx.dataset.labels);
    const counts = JSON.parse(ctx.dataset.counts);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'عدد المباني المعتمدة',
                data: counts,
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>

</body>
</html>

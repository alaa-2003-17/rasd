<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين - منصة رصد</title>
    <link href="{{ asset('css/bootstrap.rtl.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>إدارة حسابات المهندسين والمشرفين</h4>
        <a href="{{ route('supervisor.dashboard') }}" class="btn btn-secondary">رجوع للوحة المشرف</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">إضافة مستخدم جديد</div>
        <div class="card-body">
            <form method="POST" action="{{ route('supervisor.users.store') }}" class="row g-3" autocomplete="off">
                @csrf
                <div class="col-md-3">
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="الاسم الكامل" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="اسم المستخدم (للدخول)" autocomplete="off" required>
                </div>
                <div class="col-md-3">
                    <input type="password" name="password" class="form-control" placeholder="كلمة المرور (6 أحرف+)" autocomplete="new-password" required>
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-select" required>
                        <option value="Engineer" {{ old('role') == 'Engineer' ? 'selected' : '' }}>مهندس (Engineer)</option>
                        <option value="Supervisor" {{ old('role') == 'Supervisor' ? 'selected' : '' }}>مشرف (Supervisor)</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-success w-100">إضافة</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>اسم المستخدم</th>
                        <th>الدور</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td><span class="badge bg-info text-dark">{{ $user->role }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

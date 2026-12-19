<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>التصنيفات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>التصنيفات</h2>
        <div class="d-flex gap-2">
            <a href="/products" class="btn btn-outline-primary">المنتجات</a>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">تسجيل الخروج</button>
            </form>
        </div>    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="/categories" method="POST" class="row g-3">
                @csrf
                <div class="col-md-10">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="اسم التصنيف" value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">إضافة</button>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>عدد المنتجات</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <form action="/categories/{{ $category->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categories->links() }}
</div>
</body>
</html>

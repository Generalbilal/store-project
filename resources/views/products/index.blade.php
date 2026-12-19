<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>المنتجات</h2>
        <div class="d-flex gap-2">
            <a href="/categories" class="btn btn-outline-primary">التصنيفات</a>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger">تسجيل الخروج</button>
            </form>
        </div>    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="/products" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">اختر التصنيف</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="اسم المنتج" value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <input type="text" name="price" class="form-control @error('price') is-invalid @enderror" placeholder="السعر" value="{{ old('price') }}">
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <input type="text" name="quantity" class="form-control @error('quantity') is-invalid @enderror" placeholder="الكمية" value="{{ old('quantity') }}">
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">إضافة</button>
                </div>
                <div class="col-12">
                    <input type="text" name="description" class="form-control" placeholder="الوصف (اختياري)" value="{{ old('description') }}">
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>المنتج</th>
                <th>التصنيف</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->quantity }}</td>
                <td>
                    <a href="/products/{{ $product->id }}/edit" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="/products/{{ $product->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $products->links() }}
</div>
</body>
</html>

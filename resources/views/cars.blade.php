@extends('layout')

@section('content')

<h2 class="mb-4">قائمة السيارات</h2>

<a href="/cars/create" class="btn btn-success mb-3">إضافة سيارة</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>الاسم</th>
            <th>الماركة</th>
            <th>السنة</th>
            <th>السعر</th>
        </tr>
    </thead>

    <tbody>
        @foreach($cars as $car)
        <tr>
            <a href="/cars/delete/{{ $car->id }}" class="btn btn-danger btn-sm"
   onclick="return confirm('تأكيد الحذف؟')">
   حذف
</a>
<a href="/cars/edit/{{ $car->id }}" class="btn btn-warning btn-sm">
   تعديل
</a>
            <td>{{ $car->name }}</td>
            <td>{{ $car->brand }}</td>
            <td>{{ $car->year }}</td>
            <td>{{ $car->price }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
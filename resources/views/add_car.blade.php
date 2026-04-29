@extends('layout')

@section('content')

<h2>إضافة سيارة</h2>

<form action="{{ route('cars.store') }}" method="POST">
    @csrf

    <input type="text" name="name" class="form-control mb-2" placeholder="اسم السيارة">
    <input type="text" name="brand" class="form-control mb-2" placeholder="الماركة">
  <input type="text" name="year" class="form-control mb-2" placeholder="السنة">
   <input type="text" name="price" class="form-control mb-2" placeholder="السعر">
    <button class="btn btn-primary">حفظ</button>
</form>

@endsection
@extends('layout')

@section('content')

<h2>تعديل سيارة</h2>

<form action="/cars/update/{{ $car->id }}" method="POST">
    @csrf

    <input type="text" name="name" value="{{ $car->name }}" class="form-control mb-2">
    <input type="text" name="brand" value="{{ $car->brand }}" class="form-control mb-2">
    <input type="number" name="year" value="{{ $car->year }}" class="form-control mb-2">
    <input type="number" name="price" value="{{ $car->price }}" class="form-control mb-2">

    <button class="btn btn-primary">تحديث</button>
</form>

@endsection
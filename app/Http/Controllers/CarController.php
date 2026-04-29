<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
$cars = Car::all();
    return view('cars', compact('cars'));    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('add_car');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    Car::create($request->all());

    return redirect('/cars');
}

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $car = Car::findOrFail($id);
    return view('edit_car', compact('car'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $car = Car::findOrFail($id);

    $car->update([
        'name' => $request->name,
        'brand' => $request->brand,
        'year' => $request->year,
        'price' => $request->price,
    ]);

    return redirect('/cars')->with('success', 'تم التحديث');
}

    /**
     * Remove the specified resource from storage.
     */
  public function destroy($id)
{
    $car = Car::findOrFail($id);
    $car->delete();

    return redirect('/cars')->with('success', 'تم حذف السيارة');
}
}

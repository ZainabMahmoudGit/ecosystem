<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::with('country')->get();
        return response()->json($cities);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'country_id' => 'required|exists:countries,id'
        ]);

        $city = City::create($validated);
        return response()->json($city, 201);
    }

    public function show($id)
    {
        $city = City::with('country')->findOrFail($id);
        return response()->json($city);
    }

    public function update(Request $request, $id)
    {
        $city = City::findOrFail($id);
        $city->update($request->all());
        return response()->json($city);
    }

    public function destroy($id)
    {
        City::destroy($id);
        return response()->json(['message' => 'City deleted successfully']);
    }
}

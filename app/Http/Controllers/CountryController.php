<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::with('cities')->get();
        return response()->json($countries);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $country = Country::create($validated);
        return response()->json($country, 201);
    }

    public function show($id)
    {
        $country = Country::with('cities')->findOrFail($id);
        return response()->json($country);
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);
        $country->update($request->all());
        return response()->json($country);
    }

    public function destroy($id)
    {
        Country::destroy($id);
        return response()->json(['message' => 'Country deleted successfully']);
    }
}

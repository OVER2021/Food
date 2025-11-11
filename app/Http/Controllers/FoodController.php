<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('foods.index', compact('foods'));
    }

    public function create()
    {
        return view('foods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'foodName'      => 'required|string',
            'foodPrice'     => 'required|numeric',
            'foodCategory'  => 'required|string',
            'foodCalories'  => 'nullable|integer',
            'foodAvailable' => 'boolean',
            'image'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('img/foods'), $imageName);
            $imagePath = $imageName;
        } else {
            $imagePath = null;
        }

        Food::create([
            'foodName'      => $request->foodName,
            'foodPrice'     => $request->foodPrice,
            'foodCategory'  => $request->foodCategory,
            'foodCalories'  => $request->foodCalories,
            'foodAvailable' => $request->foodAvailable ?? false,
            'image'         => $imagePath,
        ]);

        return redirect()->route('foods.index')->with('success', 'Food-item toegevoegd!');
    }

    public function show($id)
    {
        $food = Food::findOrFail($id);
        return view('foods.show', compact('food'));
    }

    public function edit($id)
    {
        $food = Food::findOrFail($id);
        return view('foods.edit', compact('food'));
    }

    public function update(Request $request, $id)
    {
        $food = Food::findOrFail($id);

        $request->validate([
            'foodName'      => 'required|string|max:50',
            'foodPrice'     => 'required|numeric',
            'foodCategory'  => 'required|string|max:50',
            'foodCalories'  => 'nullable|integer',
            'foodAvailable' => 'boolean',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        //image tandwielen:

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('img/foods'), $imageName);
            $food->image = $imageName;
        }

        $food->update([
            'foodName'      => $request->foodName,
            'foodPrice'     => $request->foodPrice,
            'foodCategory'  => $request->foodCategory,
            'foodCalories'  => $request->foodCalories,
            'foodAvailable' => $request->foodAvailable ?? false,
        ]);

        return redirect()->route('foods.index')->with('success', 'Food-item bijgewerkt!');
    }

    public function destroy($id)
    {
        $food = Food::findOrFail($id);
        if ($food->image && file_exists(public_path('img/foods/' . $food->image))) {
            unlink(public_path('img/foods/' . $food->image));
        }
        $food->delete();

        return redirect()->route('foods.index')->with('success', 'Food-item verwijderd!');
    }
}

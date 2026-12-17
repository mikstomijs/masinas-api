<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Validation\Rule;


class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Car::all();
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title'       => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'brand'       => ['required', 'string'],
        'price'       => ['required', 'numeric', 'min:0'],
        'year'        => ['required', 'integer', 'min: 1900', 'max: 2026'],
        'mileage'     => ['required', 'integer', 'min:0'],
        'model'       => ['required', 'string'],
        'fuel'        => ['required', Rule::in(['Benzīns', "Dīzelis"])],
        'transmission'=> ['required', Rule::in(['Automātiskā', "Manuālā"])],   
        'images'      => ['array', 'max:10'],
        'images.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
    ]);


    $car = Car::create([
        'title'       => $validated['title'],
        'description' => $validated['description'],
        'brand'       => $validated['brand'],
        'model'       => $validated['model'],
        'price'       => $validated['price'],
        'year'        => $validated['year'],
        'mileage'     => $validated['mileage'],
        'fuel'        => $validated['fuel'],
        'transmission'=> $validated['transmission']
    ]);

    
if ($request->hasFile('images')) {
    $isFirst = true;
    foreach ($request->file('images') as $image) {
        $folderPath = "cars/{$car->id}";
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        $path = $image->storeAs($folderPath, $filename, 'public');

        $car->images()->create([
            'image_path'  => $path,
            'is_main'     => $isFirst,
        ]);

        $isFirst = false;
    }
}

    $car->load('images');

    return response()->json([
        'message' => 'Car created successfully',
        'car' => $car
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return $car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {


        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'brand'       => ['required', 'string', 'max:255'],
            'price'       => ['required', 'numeric', 'min:0'],
            'year'        => ['required', 'numeric'],
            'mileage'     => ['required', 'numeric'],
            'fuel'        => [Rule::in(['Benzīns', "Dīzelis"])],
            'transmission'=> [Rule::in(['Automātiskā', "Manuālā"])],   
            'images'      => ['array', 'max:10'],
            'images.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $car->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'address'     => $validated['address'],
            'price'       => $validated['price'],
        ]);

        if ($request->hasFile('images')) {
            $isFirstImage = !$car->images()->exists();

            foreach ($request->file('images') as $image) {
                $path = $image->store("cars/{$car->id}", 'public');

                $car->images()->create([
                    'image_path' => $path,
                    'is_main' => $isFirstImage,
                ]);

                $isFirstImage = false;
            }
        }

        $car->load('images');

        return response()->json([
            'message' => 'Car updated successfully',
            'property' => $car,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

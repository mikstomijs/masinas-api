<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\CarImage;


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
        'address'     => ['required', 'string', 'max:500'],
        'price'       => ['required', 'numeric', 'min:0'],
        'images'      => ['array', 'max:10'],
        'images.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
    ]);


    $property = $request->user()->properties()->create([
        'title'       => $validated['title'],
        'description' => $validated['description'],
        'address'     => $validated['address'],
        'price'       => $validated['price'],
    ]);

    
if ($request->hasFile('images')) {
    $isFirst = true;
    foreach ($request->file('images') as $image) {
        $folderPath = "properties/{$property->id}";
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();

        $path = $image->storeAs($folderPath, $filename, 'public');

        CarImage::create([
            'property_id' => $property->id,
            'image_path'  => $path,
            'is_main'     => $isFirst,
        ]);

        $isFirst = false;
    }
}

    $property->load('images');

    return response()->json([
        'message' => 'Property created successfully',
        'property' => $property
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(Car $property)
    {
        return $property;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $property)
    {
        abort_unless(
            $property->user()->whereKey($request->user()->getKey())->exists(),
            403
        );

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'address'     => ['required', 'string', 'max:500'],
            'price'       => ['required', 'numeric', 'min:0'],
            'images'      => ['array', 'max:10'],
            'images.*'    => ['image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $property->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'address'     => $validated['address'],
            'price'       => $validated['price'],
        ]);

        if ($request->hasFile('images')) {
            $isFirstImage = !$property->images()->exists();

            foreach ($request->file('images') as $image) {
                $path = $image->store("properties/{$property->id}", 'public');

                $property->images()->create([
                    'image_path' => $path,
                    'is_main' => $isFirstImage,
                ]);

                $isFirstImage = false;
            }
        }

        $property->load('images');

        return response()->json([
            'message' => 'Property updated successfully',
            'property' => $property,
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

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Car;
use App\Models\CarImage;
class CarImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $car_id)
    {

        $images = CarImage::where('car_id', $car_id)->get();

        return response()->json($images, 200);
    }

    public function main()
    {
        $images = CarImage::where('is_main', true)->get();

        return response()->json($images, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, CarImage $carImage)
    {


        $nextMainImage = $carImage->is_main
            ? $carImage->property->images()
                ->where('id', '!=', $carImage->id)
                ->orderBy('id')
                ->first()
            : null;

        Storage::disk('public')->delete($carImage->image_path);
        $carImage->delete();

        if ($nextMainImage) {
            $nextMainImage->update(['is_main' => true]);
        }

        return response()->noContent();
    }
}

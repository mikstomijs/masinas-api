<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Car;
use App\Models\CarImage;
class PropertyImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $property_id)
    {

        $images = Car::where('property_id', $property_id)->get();

        return response()->json($images, 200);
    }

    public function main()
    {
        $images = PropertyImage::where('is_main', true)->get();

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
    public function destroy(Request $request, PropertyImage $propertyImage)
    {
        abort_unless(
            $propertyImage->property()->where('user_id', $request->user()->getKey())->exists(),
            403
        );

        $nextMainImage = $propertyImage->is_main
            ? $propertyImage->property->images()
                ->where('id', '!=', $propertyImage->id)
                ->orderBy('id')
                ->first()
            : null;

        Storage::disk('public')->delete($propertyImage->image_path);
        $propertyImage->delete();

        if ($nextMainImage) {
            $nextMainImage->update(['is_main' => true]);
        }

        return response()->noContent();
    }
}

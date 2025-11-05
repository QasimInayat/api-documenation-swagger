<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBrandRequest;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/brands",
     *     summary="Get all brands",
     *     tags={"Brands"},
     *     @OA\Response(
     *         response=200,
     *         description="List of brands",
     *         @OA\JsonContent(type="array",
     *            @OA\Items(
     *                @OA\Property(property="id", type="integer"),
     *                @OA\Property(property="name", type="string"),
     *                @OA\Property(property="slug", type="string")
     *            )
     *         )
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Brand::query()->latest()->get());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/brands",
     *     summary="Create a new brand",
     *     security={{"bearerAuth":{}}},
     *     tags={"Brands"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Nike"),
     *             @OA\Property(property="slug", type="string", example="nike")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Brand created")
     * )
     */
    public function store(StoreBrandRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? str($data['name'])->slug();
        $brand = Brand::create($data);
        return response()->json($brand, 201);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/brands/{id}",
     *     summary="Update brand",
     *     security={{"bearerAuth":{}}},
     *     tags={"Brands"},
     *     @OA\Parameter(name="id", in="path", required=true, description="Brand ID"),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="slug", type="string")
     *     )),
     *     @OA\Response(response=200, description="Brand updated"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(StoreBrandRequest $request, $id)
    {
        $brand = Brand::findOrFail($id);
        $data = $request->validated();
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = str($data['name'])->slug();
        }
        $brand->update($data);
        return response()->json($brand);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/brands/{id}",
     *     summary="Delete brand",
     *     security={{"bearerAuth":{}}},
     *     tags={"Brands"},
     *     @OA\Parameter(name="id", in="path", required=true, description="Brand ID"),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVariationRequest;
use App\Models\Product;
use App\Models\ProductVariation;

class VariationController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/products/{id}/variations",
     *     summary="List variations for a product",
     *     tags={"Variations"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function indexByProduct($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product->variations()->get());
    }

    /**
     * @OA\Post(
     *     path="/api/v1/products/{id}/variations",
     *     summary="Create variation for a product",
     *     security={{"bearerAuth":{}}},
     *     tags={"Variations"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="attribute", type="string", example="color"),
     *         @OA\Property(property="value", type="string", example="Black"),
     *         @OA\Property(property="price", type="number", example=155),
     *         @OA\Property(property="stock", type="integer", example=10),
     *         @OA\Property(property="sku", type="string", example="NAZ-BLK"),
     *         @OA\Property(property="attributes_json", type="object", example={"color":"Black","size":"42"})
     *     )),
     *     @OA\Response(response=201, description="Created")
     * )
     */
    public function store(StoreVariationRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();
        $variation = ProductVariation::create([
            'product_id' => $product->id,
            'sku' => $data['sku'] ?? null,
            'stock' => $data['stock'] ?? 0,
            'price' => $data['price'] ?? $product->price,
            'attribute' => $data['attribute'] ?? null,
            'value' => $data['value'] ?? null,
            'attributes_json' => $data['attributes_json'] ?? null,
        ]);
        return response()->json($variation, 201);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/variations/{id}",
     *     summary="Update variation",
 *     security={{"bearerAuth":{}}},
     *     tags={"Variations"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="attribute", type="string"),
     *         @OA\Property(property="value", type="string"),
     *         @OA\Property(property="price", type="number"),
     *         @OA\Property(property="stock", type="integer"),
     *         @OA\Property(property="sku", type="string"),
     *         @OA\Property(property="attributes_json", type="object")
     *     )),
     *     @OA\Response(response=200, description="Updated")
     * )
     */
    public function update(StoreVariationRequest $request, $id)
    {
        $variation = ProductVariation::findOrFail($id);
        $variation->update($request->validated());
        return response()->json($variation);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/variations/{id}",
     *     summary="Delete variation",
     *     security={{"bearerAuth":{}}},
     *     tags={"Variations"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=204, description="Deleted")
     * )
     */
    public function destroy($id)
    {
        $variation = ProductVariation::findOrFail($id);
        $variation->delete();
        return response()->noContent();
    }
}

<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/products",
     *     summary="Get list of products",
     *     tags={"Products"},
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index()
    {
        $products = Product::with(['brand:id,name', 'category:id,name', 'variations'])->latest()->paginate(15);
        return response()->json($products);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/products/{id}",
     *     summary="Get single product",
     *     tags={"Products"},
     *     @OA\Parameter(name="id", in="path", required=true, description="Product ID"),
     *     @OA\Response(response=200, description="Success"),
     *     @OA\Response(response=404, description="Product not found")
     * )
     */
    public function show($id)
    {
        $product = Product::with(['brand', 'category', 'variations'])->findOrFail($id);
        return response()->json($product);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/products",
     *     summary="Create product with variations",
     *     security={{"bearerAuth":{}}},
     *     tags={"Products"},
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             required={"name", "brand_id", "category_id", "price"},
     *             @OA\Property(property="name", type="string", example="Nike Air Zoom"),
     *             @OA\Property(property="brand_id", type="integer", example=1),
     *             @OA\Property(property="category_id", type="integer", example=2),
     *             @OA\Property(property="price", type="number", example=150),
     *             @OA\Property(property="description", type="string", example="Latest running shoe"),
     *             @OA\Property(
     *                 property="variations",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="attribute", type="string", example="size"),
     *                     @OA\Property(property="value", type="string", example="42"),
     *                     @OA\Property(property="price", type="number", example=150),
     *                     @OA\Property(property="stock", type="integer", example=12),
     *                     @OA\Property(property="sku", type="string", example="NAZ-BLK-42"),
     *                     @OA\Property(property="attributes_json", type="object", example={"color":"Black","size":"42"})
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Product created")
     * )
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        $product = DB::transaction(function () use ($data) {
            $payload = [
                'name' => $data['name'],
                'brand_id' => $data['brand_id'],
                'category_id' => $data['category_id'],
                'price' => $data['price'],
                'description' => $data['description'] ?? null,
                'slug' => str($data['name'])->slug(),
            ];

            $product = Product::create($payload);

            if (!empty($data['variations'])) {
                foreach ($data['variations'] as $v) {
                    ProductVariation::create([
                        'product_id' => $product->id,
                        'sku' => $v['sku'] ?? null,
                        'stock' => $v['stock'] ?? 0,
                        'price' => $v['price'] ?? $payload['price'],
                        'attribute' => $v['attribute'] ?? null,
                        'value' => $v['value'] ?? null,
                        'attributes_json' => $v['attributes_json'] ?? null,
                    ]);
                }
            }

            return $product->load(['brand', 'category', 'variations']);
        });

        return response()->json($product, 201);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/products/{id}",
     *     summary="Update product",
     *     security={{"bearerAuth":{}}},
     *     tags={"Products"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="brand_id", type="integer"),
     *         @OA\Property(property="category_id", type="integer"),
     *         @OA\Property(property="price", type="number"),
     *         @OA\Property(property="description", type="string")
     *     )),
     *     @OA\Response(response=200, description="Product updated"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(StoreProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();

        if (isset($data['name'])) {
            $data['slug'] = str($data['name'])->slug();
        }

        $product->update($data);
        return response()->json($product->load(['brand', 'category', 'variations']));
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/products/{id}",
     *     summary="Delete product",
     *     security={{"bearerAuth":{}}},
     *     tags={"Products"},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->noContent();
    }
}

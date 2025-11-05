<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/categories",
     *     summary="Get all categories",
     *     tags={"Categories"},
     *     @OA\Response(response=200, description="Success")
     * )
     */
    public function index()
    {
        $categories = Category::query()->latest()->get();
        return response()->json($categories);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/categories",
     *     summary="Create category",
     *     security={{"bearerAuth":{}}},
     *     tags={"Categories"},
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Shoes"),
     *             @OA\Property(property="slug", type="string", example="shoes"),
     *             @OA\Property(property="parent_id", type="integer", example=null)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Category created")
     * )
     */
    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? str($data['name'])->slug();
        $category = Category::create($data);
        return response()->json($category, 201);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/categories/{id}",
     *     summary="Update category",
     *     security={{"bearerAuth":{}}},
     *     tags={"Categories"},
     *     @OA\Parameter(name="id", in="path", required=true, description="Category ID"),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="slug", type="string"),
     *         @OA\Property(property="parent_id", type="integer")
     *     )),
     *     @OA\Response(response=200, description="Category updated"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function update(StoreCategoryRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validated();
        if (!isset($data['slug']) && isset($data['name'])) {
            $data['slug'] = str($data['name'])->slug();
        }
        $category->update($data);
        return response()->json($category);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/categories/{id}",
     *     summary="Delete category",
     *     security={{"bearerAuth":{}}},
     *     tags={"Categories"},
     *     @OA\Parameter(name="id", in="path", required=true, description="Category ID"),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return response()->noContent();
    }
}

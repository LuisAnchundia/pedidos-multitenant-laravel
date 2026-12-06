<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query()->orderBy('name');

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $perPage = min(max((int) $request->integer('per_page', 15), 1), 100);

        return ProductResource::collection($query->paginate($perPage));
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $product = Product::query()->create($request->validated());

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(int $producto): ProductResource
    {
        $product = Product::query()->findOrFail($producto);

        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, int $producto): ProductResource
    {
        $product = Product::query()->findOrFail($producto);
        $product->update($request->validated());

        return new ProductResource($product->fresh());
    }

    public function destroy(int $producto): JsonResponse
    {
        $product = Product::query()->findOrFail($producto);

        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return response()->json([
                'message' => 'El producto tiene pedidos asociados y fue desactivado para preservar la integridad referencial.',
                'data' => new ProductResource($product->fresh()),
            ], Response::HTTP_OK);
        }

        $product->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente.',
        ], Response::HTTP_OK);
    }
}

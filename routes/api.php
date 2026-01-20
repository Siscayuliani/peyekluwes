<?php

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/categories', function () {
    return Category::select('id', 'name', 'slug')->orderBy('name')->get();
});

Route::get('/products', function (Request $r) {
    $q = Product::query()->with('category');
    if ($search = $r->get('search')) {
        $q->where('name', 'like', '%' . $search . '%');
    }
    if ($cat = $r->get('category_id')) {
        $q->where('category_id', $cat);
    }
    if ($min = $r->get('min_price')) {
        $q->where('price', '>=', $min);
    }
    if ($max = $r->get('max_price')) {
        $q->where('price', '<=', $max);
    }
    if ($sort = $r->get('sort')) {
        match ($sort) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'newest' => $q->orderByDesc('created_at'),
            default => $q->orderByDesc('created_at'),
        };
    } else {
        $q->orderByDesc('created_at');
    }
    return $q->paginate(12);
});

Route::get('/products/{id}', function (int $id) {
    return Product::with('category')->findOrFail($id);
});

// Admin minimal: guarded by middleware auth:sanctum + role check (belum diaktifkan)
Route::middleware([])->group(function () {
    Route::post('/admin/products', function (Request $r) {
        $data = $r->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable',
        ]);
        $product = Product::create($data);
        return response()->json($product, 201);
    });

    Route::put('/admin/products/{id}', function (Request $r, int $id) {
        $product = Product::findOrFail($id);
        $data = $r->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug,' . $product->id,
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable',
        ]);
        $product->update($data);
        return $product;
    });

    Route::delete('/admin/products/{id}', function (int $id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'deleted']);
    });
});


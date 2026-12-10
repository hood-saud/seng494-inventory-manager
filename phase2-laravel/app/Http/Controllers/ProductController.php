<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'page' => ['nullable', 'integer', 'min:1', 'max:1000000'], 'stock' => ['nullable', 'in:low']]);
        $products = Product::with('supplier')
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(fn ($q) => $q->where('name', 'like', '%'.$term.'%')->orWhere('sku', 'like', '%'.$term.'%')))
            ->when($filters['supplier_id'] ?? null, fn ($q, $id) => $q->where('supplier_id', $id))
            ->when(($filters['stock'] ?? '') === 'low', fn ($q) => $q->where('quantity', '<=', 5))
            ->when($request->query('sort') === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($request->query('sort') === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($request->query('sort') === 'quantity_asc', fn ($query) => $query->orderBy('quantity'))
            ->when($request->query('sort') === 'quantity_desc', fn ($query) => $query->orderByDesc('quantity'))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();        if ($request->ajax()) {
            return view('products.results', compact('products'));
        }

        return view('products.index', compact('products') + ['suppliers' => Supplier::orderBy('name')->get(),
            'stats' => ['products' => Product::count(), 'units' => Product::sum('quantity'), 'low' => Product::where('quantity', '<=', 5)->count()]]);
    }

    public function create()
    {
        return view('products.form', ['product' => new Product(['quantity' => 0]), 'suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('products', 'local');
        if ($path) {
            $data['image_path'] = $path;
        }
        try {
            $product = Product::create($data);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            } throw $exception;
        }

        return to_route('products.show', $product)->with('success', 'Product added.');
    }

    public function show(Product $product)
    {
        return view('products.show', ['product' => $product->load('supplier')]);
    }

    public function edit(Product $product)
    {
        return view('products.form', compact('product') + ['suppliers' => Supplier::orderBy('name')->get()]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->safe()->except('image');
        $oldPath = $product->image_path;
        $path = $request->file('image')?->store('products', 'local');
        if ($path) {
            $data['image_path'] = $path;
        }
        try {
            $product->update($data);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            } throw $exception;
        }
        if ($path && $oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return to_route('products.show', $product)->with('success', 'Product updated.');
    }

    public function confirmDelete(Product $product)
    {
        return view('confirm-delete', ['name' => $product->name, 'action' => route('products.destroy', $product), 'back' => route('products.show', $product)]);
    }

    public function destroy(Product $product)
    {
        $path = $product->image_path;
        $product->delete();
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return to_route('products.index')->with('success', 'Product deleted.');
    }

    public function image(Product $product)
    {
        abort_unless($product->image_path && Storage::disk('local')->exists($product->image_path), 404);

        return Storage::disk('local')->response($product->image_path,null,['X-Content-Type-Options' => 'nosniff']);
    }
}

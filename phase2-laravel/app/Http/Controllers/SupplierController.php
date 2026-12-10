<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupplierRequest;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['page' => ['nullable', 'integer', 'min:1', 'max:1000000']]);

        return view('suppliers.index', ['suppliers' => Supplier::withCount('products')->orderBy('name')->paginate(12)]);
    }

    public function create()
    {
        return view('suppliers.form', ['supplier' => new Supplier]);
    }

    public function store(SupplierRequest $request)
    {
        $supplier = Supplier::create($request->validated());

        return to_route('suppliers.show', $supplier)->with('success', 'Supplier added.');
    }

    public function show(Supplier $supplier, Request $request)
    {
        $request->validate(['page' => ['nullable', 'integer', 'min:1', 'max:1000000']]);

        return view('suppliers.show', compact('supplier') + ['products' => $supplier->products()->with('supplier')->latest('id')->paginate(12)]);
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.form', compact('supplier'));
    }

    public function update(SupplierRequest $request, Supplier $supplier)
    {
        $supplier->update($request->validated());

        return to_route('suppliers.show', $supplier)->with('success', 'Supplier updated.');
    }

    public function confirmDelete(Supplier $supplier)
    {
        return view('confirm-delete', ['name' => $supplier->name, 'action' => route('suppliers.destroy', $supplier), 'back' => route('suppliers.show', $supplier)]);
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->exists()) {
            return back()->with('error', 'Reassign or delete this supplier’s products first.');
        }
        try {
            $supplier->delete();
        } catch (QueryException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            return back()->with('error', 'This supplier is still linked to products.');
        }

        return to_route('suppliers.index')->with('success','Supplier deleted.');
    }
}

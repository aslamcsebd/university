<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::select('id', 'name', 'contact_person', 'phone', 'status')
            ->withCount('stocks')->latest()->orderByDesc('id')->paginate($this->adminRowsPerPage())->withQueryString();
        return view('inventory.suppliers', compact('suppliers'));
    }

    public function create()
    {
        return view('inventory.supplier-form', ['supplier' => new Supplier]);
    }

    public function store(Request $request)
    {
        Supplier::create($this->validated($request));

        return redirect()->route('suppliers.index')->with('success', 'Supplier added.');
    }

    public function edit(Supplier $supplier)
    {
        return view('inventory.supplier-form', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validated($request, $supplier));

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated.');
    }

    private function validated(Request $request, ?Supplier $supplier = null): array
    {
        $uniqueName = Rule::unique('suppliers', 'name');
        if ($supplier) {
            $uniqueName->ignore($supplier);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);
    }
}

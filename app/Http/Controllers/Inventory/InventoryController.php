<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\ItemIssue;
use App\Models\Store;
use App\Models\Staff;
use App\Models\Student;
use App\Support\PermissionCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $tab = in_array($request->query('tab'), ['items', 'issues'], true) ? $request->query('tab') : 'items';

        $items = $issues = null;
        $allItems = $issueItems = collect();
        if ($tab === 'items') {
            $query = Item::with(['category', 'store'])->latest()->orderByDesc('id');
            if ($request->filled('search'))   { $query->where('name', 'like', '%'.$request->search.'%'); }
            if ($request->filled('category')) { $query->where('category_id', $request->category); }
            $items = $query->paginate($this->adminRowsPerPage())->withQueryString();
            $allItems = Item::orderBy('name')->get(['id', 'name']);
        } else {
            $issueQuery = ItemIssue::with('item');
            if ($request->filled('item')) {
                $issueQuery->whereHas('item', fn ($q) => $q->where('name', 'like', '%'.$request->item.'%'));
            }
            $issues = $issueQuery->orderByDesc('issued_at')->orderByDesc('id')->paginate($this->adminRowsPerPage())->withQueryString();
            $issueItems = Item::whereHas('issues')->orderBy('name')->get(['id', 'name']);
        }

        $categories = ItemCategory::orderBy('name')->get();
        $stores     = Store::orderBy('name')->get();
        $lowStock   = Item::whereRaw('quantity <= min_threshold')->count();

        $recipients = [];
        $issuableItems = collect();
        if ($tab === 'items' && PermissionCatalog::canVisit($request->user(), 'inventory.issue')) {
            $recipients = [
                'student' => Student::active()->where('is_active', true)->orderBy('first_name')->get()
                    ->mapWithKeys(fn (Student $student) => [$student->id => $student->full_name.' ('.$student->student_id.')']),
                'staff' => Staff::active()->orderBy('first_name')->get()
                    ->mapWithKeys(fn (Staff $staff) => [$staff->id => $staff->full_name.' ('.$staff->employee_id.')']),
                'department' => Department::where('status', 'active')->orderBy('name')->pluck('name', 'id'),
            ];
            $issuableItems = Item::where('status', 'active')->where('quantity', '>', 0)->orderBy('name')->get();
        }

        return view('inventory.index', compact('tab', 'items', 'issues', 'categories', 'stores', 'lowStock', 'allItems', 'issueItems', 'recipients', 'issuableItems'));
    }

    public function storeItem(Request $request)
    {
        $validated = $request->validate([
            'category_id'   => 'required|exists:item_categories,id',
            'store_id'      => 'required|exists:stores,id',
            'name'          => 'required|string|max:255',
            'code'          => 'nullable|string|max:50|unique:items,code',
            'unit'          => 'required|string|max:50',
            'min_threshold' => 'nullable|numeric|min:0',
            'is_consumable' => 'boolean',
        ]);
        $validated['is_consumable'] = $request->boolean('is_consumable', true);
        Item::create($validated);
        return back()->with('success', 'Item added.');
    }

    public function stockIn(Request $request)
    {
        $validated = $request->validate([
            'item_id'       => 'required|uuid',
            'supplier_id'   => ['nullable', Rule::exists('suppliers', 'id')->withoutTrashed()],
            'quantity'      => 'required|numeric|min:0.01',
            'unit_cost'     => 'nullable|numeric|min:0',
            'purchase_date' => 'required|date',
            'invoice_no'    => 'nullable|string|max:100',
        ]);
        $validated['total_cost']  = ($validated['unit_cost'] ?? 0) * $validated['quantity'];
        $validated['received_by'] = auth()->id();
        $validated['unit_cost'] ??= 0;
        DB::transaction(function () use ($validated) {
            $item = Item::where('status', 'active')->lockForUpdate()->findOrFail($validated['item_id']);
            $item->stocks()->create($validated);
            $item->increment('quantity', $validated['quantity']);
        }, 3);
        return back()->with('success', 'Stock added successfully.');
    }

    public function issueItem(Request $request)
    {
        if ($request->filled('recipient')) {
            $recipient = $request->validate(['recipient' => 'required|string'])['recipient'];
            [$type, $id] = array_pad(explode(':', $recipient, 2), 2, null);
            $request->merge(['issued_to_type' => $type, 'issued_to_id' => $id]);
        }
        $validated = $request->validate([
            'item_id'              => 'required|uuid',
            'quantity'             => 'required|numeric|min:0.01',
            'issued_to_id'         => 'required|uuid',
            'issued_to_type'       => 'required|in:staff,student,department',
            'purpose'              => 'nullable|string',
            'expected_return_date' => 'nullable|date|after_or_equal:today',
        ]);

        $recipientQuery = match ($validated['issued_to_type']) {
            'student' => Student::active()->where('is_active', true),
            'staff' => Staff::active(),
            'department' => Department::where('status', 'active'),
        };
        DB::transaction(function () use ($recipientQuery, $validated) {
            if (! $recipientQuery->whereKey($validated['issued_to_id'])->exists()) {
                throw ValidationException::withMessages(['recipient' => 'Choose an active recipient.']);
            }
            $item = Item::where('status', 'active')->lockForUpdate()->findOrFail($validated['item_id']);
            if ($item->quantity < $validated['quantity']) {
                throw ValidationException::withMessages(['quantity' => "Insufficient stock. Available: {$item->quantity} {$item->unit}"]);
            }

            $item->issues()->create($validated + ['issued_by' => auth()->id()]);
            $item->decrement('quantity', $validated['quantity']);
        }, 3);
        return back()->with('success', 'Item issued.');
    }

    // Stores & Categories
    public function storeStore(Request $request)
    {
        $request->validate(['name'=>'required|string|max:255|unique:stores,name','location'=>'nullable|string']);
        Store::create($request->only('name','location','description'));
        return back()->with('success', 'Store added.');
    }

    public function storeCat(Request $request)
    {
        $request->validate(['name'=>'required|string|max:100|unique:item_categories,name']);
        ItemCategory::create(['name'=>$request->name]);
        return back()->with('success', 'Category added.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\ExpenseType;
use App\Traits\HesabatAparan;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    use HesabatAparan;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $expense_types = ExpenseType::where('deleted', 0)->get();
//        $expenses = Expense::with('getExpenseType')->orderBy('id', 'desc')->paginate(10);

        $query = Expense::query()->with('getExpenseType')->orderBy('expense_date', 'desc');

        if ($request->has('expense_type_id') && $request->filled('expense_type_id')) {
            $query->where('expense_type_id', $request->expense_type_id);
        }

        if ($request->has('expense_start_date') && $request->filled('expense_start_date')) {
            $query->where('expense_date', '>=', $request->expense_start_date);
        }

        if ($request->has('expense_end_date') && $request->filled('expense_end_date')) {
            $query->where('expense_date', '<=', $request->expense_end_date);
        }

        $expenses_sum = $query->sum('expense_amount');

        $expenses = $query->paginate(10);
        return view('pages.expenses-list.index', compact('expense_types', 'expenses', 'expenses_sum'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExpenseRequest $request)
    {
        $expense_type = ExpenseType::whereId($request->expense_type_id)->first();
        $expense = Expense::create([
            'expense_type_id' => $request->expense_type_id,
            'expense_amount' => $request->expense_amount,
            'expense_date' => $request->expense_date,
            'user_id' => auth()->id(),
        ]);

        self::qeydEt(2, $expense->id, $request->expense_amount, $request->expense_amount . ' AZN ' . $expense_type->name . ' üçün pul xərcləndi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name);

        toastr()->success('Xərc uğurla əlavə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expense $expense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ExpenseType;
use App\Http\Requests\StoreExpenseTypeRequest;
use App\Http\Requests\UpdateExpenseTypeRequest;

class ExpenseTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expenses = ExpenseType::where('deleted', 0)->get();
        return view('pages.expenses.index', compact('expenses'));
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
    public function store(StoreExpenseTypeRequest $request)
    {
        $problem = ExpenseType::create([
            'name' => $request->problem,
        ]);

        return response()->json($problem, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(ExpenseType $expenseType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExpenseType $expenseType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseTypeRequest $request, ExpenseType $expenseType)
    {
        $expenseType = ExpenseType::whereId(request()->segment(3))->firstOrFail();

        $expenseType->update([
            'name' => $request->problem,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $expenseType = ExpenseType::whereId(request()->segment(3))->firstOrFail();
        $expenseType->update([
            'deleted' => 1,
        ]);

        toastr()->success('Xərc uğurla silindi','Əla');

        return redirect()->back();
    }
}

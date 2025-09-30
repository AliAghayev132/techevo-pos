<?php

namespace App\Http\Controllers;

use App\Models\Problem;
use App\Http\Requests\StoreProblemRequest;
use App\Http\Requests\UpdateProblemRequest;

class ProblemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $problems = Problem::where('deleted', 0)->get();
        return view('pages.problems.index', compact('problems'));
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
    public function store(StoreProblemRequest $request)
    {
        $problem = Problem::create([
            'name' => $request->problem,
            'user_id' => auth()->id()
        ]);

        return response()->json($problem, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Problem $problem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Problem $problem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProblemRequest $request, Problem $problem)
    {
        $problem->update([
            'name' => $request->problem,
            'user_id' => auth()->id()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Problem $problem)
    {
        $problem->update([
            'deleted' => 1,
            'user_id' => auth()->id()
        ]);

        toastr()->success('Problem uğurla silindi','Əla');

        return redirect()->back();
    }
}

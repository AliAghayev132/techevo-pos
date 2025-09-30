<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Stock;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = '';
        if (request('category_id')) {
            $category = Category::whereId(request('category_id'))->firstOrFail();
        }

        $categories = Category::orderBy('order_no', 'asc')->get();
        return view('pages.categories.index', [
            'category' => $category,
            'categories' => $categories,
        ]);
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
    public function store(StoreCategoryRequest $request)
    {
        Category::create([
            'name' => $request->name,
        ]);

        toastr()->success('Kateqoriya yadda saxlanıldı', 'Əla');
        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update([
            'name' => $request->name,
        ]);

        toastr()->success('Kateqoriya redaktə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Stock::where('category_id', $category->id)->update([
            'category_id' => 0
        ]);

        $category->delete();
        toastr()->success('Kateqoriya uğurla silindi', 'Əla');

        return redirect()->route('categories.index');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order_no');
        foreach ($order as $index => $id) {
            $category = Category::find($id);
            if ($category) {
                $category->order_no = $index;
                $category->save();
            }
        }

        return response()->json(['success' => true]);
    }
}

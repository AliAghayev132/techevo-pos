<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Stock;
use App\Http\Requests\StoreStockRequest;
use App\Http\Requests\UpdateStockRequest;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('order_no', 'asc')->get();
        if (\request('sort_by') == 'category' && request()->has('category_id')) {
            $stocks = Stock::orderBy('id', 'desc')
                ->where('category_id', \request('category_id'))
                ->where('say', '>', 0)
                ->get();
        } else {
            $stocks = Stock::orderBy('id', 'desc')->get();
        }
        return view('pages.stocks.index', compact('stocks', 'categories'));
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
    public function store(StoreStockRequest $request)
    {
        if (request()->has('action') && request()->post('action') == 'update') {
            $stock = Stock::whereId($request->stock_id)->first();

            $stock->update([
                'model' => $request->model,
                'xususiyyetler' => $request->xususiyyetler,
                'mehsulun_kodu' => $request->barcode,
                'nagd' => $request->nagd,
                'birkart' => $request->birkart,
            ]);

            return response()->json([
                'message' => 'Stok uğurla redaktə edildi'
            ], 200);
        }
        $stock = Stock::create([
            'model' => $request->model,
            'xususiyyetler' => $request->xususiyyetler,
            'mehsulun_kodu' => $request->barcode,
            'nagd' => $request->nagd,
            'birkart' => $request->birkart,
        ]);

        return response()->json($stock, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($mehsulun_kodu)
    {
        $stock = Stock::where('mehsulun_kodu', $mehsulun_kodu)->first();

        return response()->json($stock, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stock $stock)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStockRequest $request, Stock $stock)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stock $stock)
    {
        $stock->delete();

        toastr()->success('Stok uğurla silindi', 'Əla');

        return redirect()->back();
    }

    public function stockCategory(Request $request)
    {
        $this->validate($request, [
            'stock_id' => 'required|exists:stocks,id',
            'category_id' => 'required|exists:categories,id'
        ], [], [
            'stock_id' => 'Stok',
            'category_id' => 'Kateqoriya',
        ]);

        $stock = Stock::with('getCategory')->whereId($request->stock_id)->firstOrFail();
        $stock->update([
            'category_id' => $request->category_id,
        ]);
    }
}

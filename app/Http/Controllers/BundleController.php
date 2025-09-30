<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Http\Requests\StoreBundleRequest;
use App\Http\Requests\UpdateBundleRequest;
use App\Models\Bundle_Stocks;
use App\Models\BundleStocks;
use App\Models\Category;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BundleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::with('getStocks')->get();
        $stocks = Stock::orderBy('mehsulun_kodu', 'asc')->get();

        return view('includes.yeni-sablon', [
            'categories' => $categories,
            'stocks' => $stocks
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBundleRequest $request)
    {
        if ($request->has('name')) {
            $bundle = Bundle::create([
                'name' => $request->name,
                'user_id' => auth()->id(),
            ]);

            return response()->json($bundle, 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Bundle $bundle)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bundle $bundle)
    {
        $categories = Category::with('getStocks')->orderBy('order_no')->get();
        $bundle->loadMissing('getParts.getStock.getCategory');
        $ortaMayaResults = DB::table('input_products')
            ->select('stock_id', DB::raw('ROUND(SUM(count * maya_deyeri) / SUM(count), 2) as orta_maya'))
            ->groupBy('stock_id')
            ->pluck('orta_maya', 'stock_id')
            ->toArray();

        return view('includes.yeni-sablon', [
            'categories' => $categories,
            'bundle' => $bundle,
            'ortaMayaResults' => $ortaMayaResults
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBundleRequest $request, Bundle $bundle)
    {
        if ($request->has('name')) {
            $bundle->update([
                'name' => $request->name
            ]);
        } else {
            BundleStocks::where('bundle_id', $bundle->id)->delete();

            foreach ($request->bundle_stocks as $bundle_stock) {
                BundleStocks::create([
                    'bundle_id' => \request()->segment(3),
                    'stock_id' => $bundle_stock['bundle_stock_id'],
                    'quantity' => $bundle_stock['quantity'],
                    'cost' => $bundle_stock['cost'],
                ]);
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bundle $bundle)
    {
        //
    }
}

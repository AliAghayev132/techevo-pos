<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Sale;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\SerialNumber;
use App\Models\Stock;
use App\Traits\HesabatAparan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    use HesabatAparan;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request('receipt_no')) {
            $sales = Sale::with('getStock', 'getSerialNumbers')->where('receipt_no', request('receipt_no'))->get()->toArray();
            $stocks = Stock::orderBy('mehsulun_kodu', 'asc')->get();

            $discount_amount = Discount::where('receipt_no', \request('receipt_no'))->first();

            $categories = Category::with('getStocks')->get();
            $bundles = Bundle::orderBy('id','desc')->get();

            return view('pages.sale.index', [
                'sales' => $sales,
                'stocks' => $stocks,
                'discount_amount' => $discount_amount,
                'categories' => $categories,
                'bundles' => $bundles,
            ]);
        } elseif (request('stock_id')) {
            $stock = Stock::whereId(request('stock_id'))->firstOrFail();
            $sales = Sale::with('getStock', 'getWorker')->where('finished',1)->orderByDesc('id')->where('stock_id', request('stock_id'))->paginate(5);

            return view('pages.sale.receipts', [
                'sales' => $sales,
                'stock' => $stock,
            ]);
        } else {
            abort(404);
        }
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
    public function store(StoreSaleRequest $request)
    {
        $stock = Stock::where('mehsulun_kodu', $request->search_product)->first();

        $checkSaleFinished = Sale::where('receipt_no', $request->receipt_no)->first();

        if ($checkSaleFinished && $checkSaleFinished->finished == 1) {
            return response()->json([
                'errors' => [
                    'finished' => 'Satış sonlandırılmışdır. Satışa davam edə bilməzsiniz.'
                ]
            ], 422);
        }

        $saleCheck = Sale::where('stock_id', $stock->id)->where('receipt_no', $request->receipt_no)->first();

        if ($saleCheck) {
            $saleCheck->update([
                'user_id' => auth()->user()->id,
                'customer_id' => $request->customer_id,
                'stock_id' => $stock->id,
                'count' => $request->count,
                'receipt_no' => $request->receipt_no,
                'sale_price' => $request->cost,
                'description' => $request->description,
            ]);

            SerialNumber::where('sale_id', $saleCheck->id)->delete();
            foreach ($request->serialNumbers as $serialNumber) {
                SerialNumber::create([
                    'serial_number' => $serialNumber,
                    'sale_id' => $saleCheck->id
                ]);
            }

            $sale = Sale::with('getStock')->whereId($saleCheck->id)->first();
            $update = 'true';
        } else {
            $sale = Sale::create([
                'user_id' => auth()->user()->id,
                'customer_id' => $request->customer_id,
                'stock_id' => $stock->id,
                'count' => $request->count,
                'receipt_no' => $request->receipt_no,
                'sale_price' => $request->cost,
                'description' => $request->description,
            ]);


            foreach ($request->serialNumbers as $serialNumber) {
                SerialNumber::create([
                    'serial_number' => $serialNumber,
                    'sale_id' => $sale->id
                ]);
            }

            $sale = Sale::with('getStock')->whereId($sale->id)->first();
            $update = 'false';
        }


        return response()->json([
            'update' => $update,
            'sale' => $sale,
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($receipt_no)
    {
        $sales = Sale::where('receipt_no', $receipt_no)->where('finished', 0)->get();

        $action = true;
        foreach ($sales as $sale) {
            $stock = Stock::whereId($sale->stock_id)->first();
            if ($stock) {
                $result = $stock->say - $sale->count;
                if ($result < 0) {
                    $action = false;
                    break;
                }
            } else {
                $action = false;
                break;
            }
        }

        if ($action) {
            DB::beginTransaction();

            try {
                $total = 0;
                foreach ($sales as $sale) {
                    $stock = Stock::whereId($sale->stock_id)->first();

                    $stock->update([
                        'say' => $stock->say - $sale->count
                    ]);

                    $sale->update([
                        'finished' => 1
                    ]);

                    $total += $sale->sale_price;
                }

                self::qeydEt(1, $receipt_no, $total, '<a href="' . str_replace(config('app.url'), '', route('sale.index', ['receipt_no' => $receipt_no, 'follow' => 1])) . '" class="btn btn-primary" target="_blank">' . $receipt_no . '</a> qəbzi üzrə ' . $total . ' AZN -lik satış oldu. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'create');

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
            }

            return response()->json([
                'message' => 'Satış tamamlandı'
            ], 200);
        }

        return response()->json([
            'message' => 'Bir şeylər yanlış gedir'
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSaleRequest $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }

    public function receipts()
    {
        $searchedReceipt = request('receipt_no');
        $customer_id = request('customer_id',null);

        $receipts = DB::table(DB::raw('(
            SELECT
                s.receipt_no,
                s.finished,
                s.customer_id,
                s.created_at,
                CONCAT(u.name, " ", u.last_name) AS full_name,
                CONCAT(c.name, " ", c.last_name) AS customer_name,
                ROW_NUMBER() OVER (PARTITION BY s.receipt_no ORDER BY s.created_at DESC) AS rn
            FROM
                sales s
            INNER JOIN
                users u ON s.user_id = u.id
            LEFT JOIN
                customers c ON s.customer_id = c.id
            WHERE
                s.finished = 1
                ' . ($searchedReceipt ? "AND s.receipt_no LIKE '%$searchedReceipt%'" : '') . '
                ' . ($customer_id !== null ? "AND c.id = $customer_id" : '') . '
                order by s.id desc
        ) AS RankedSales'))
            ->where('rn', 1);

        if($customer_id !== null)
        {
            $receipts = $receipts->get();
            return response()->json($receipts,200);
        }

        $receipts = $receipts->paginate(20);

        return view('pages.sale.sales', [
            'receipts' => $receipts
        ]);
    }

    public function discount(Request $request)
    {
        $this->validate($request, [
            'discount_amount' => 'required|numeric|between:0,100000',
            'receipt_no' => 'required|integer'
        ], [], [
            'discount_amount' => 'Endirim',
            'receipt_no' => 'Qəbz nömrəsi'
        ]);

        $check_discount = Discount::where('receipt_no', $request->receipt_no)->first();
        if (!$check_discount) {
            Discount::create([
                'discount_amount' => $request->discount_amount,
                'receipt_no' => $request->receipt_no,
            ]);

            return response()->json('true', 200);
        } else {
            return response()->json('false', 200);
        }
    }
}

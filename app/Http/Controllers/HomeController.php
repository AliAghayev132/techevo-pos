<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\KassaHesabati;
use App\Models\Note;
use App\Models\Sale;
use App\Models\Stock;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return Renderable
     */
    public function index()
    {
        $start_hours = ' 00:00:00';
        $finished_hours = ' 23:59:59';
        if (\request('start') && !\request('end')) {
            $start = \request('start') . $start_hours;
            $end = Carbon::now()->format('Y-m-d') . $finished_hours;
        } elseif (!\request('start') && \request('end')) {
            $start = '1994-02-18' . $start_hours;
            $end = \request('end') . $finished_hours;
        } elseif (\request('start') && \request('end')) {
            $start = \request('start') . $start_hours;
            $end = \request('end') . $finished_hours;
        } else {
            $start = '1994-02-18' . $start_hours;
            $end = Carbon::now()->format('Y-m-d') . $finished_hours;
        }

        // ----- start ----//
        $saleEnd = Sale::selectRaw('SUM(sale_price) as total_sales')
            ->where('finished', 1)
            ->whereDate('created_at', '<=', $end)
            ->first()->total_sales;

        $saleStart = Sale::selectRaw('SUM(sale_price) as total_sales')
            ->where('finished', 1)
            ->whereDate('created_at', '<=', $start)
            ->first()->total_sales;

        $cashStart = Stock::selectRaw('SUM(say * nagd) as cash')
            ->whereDate('created_at', '<=', $start)
            ->pluck('cash')
            ->first();

        $cashEnd = Stock::selectRaw('SUM(say * nagd) as cash')
            ->whereDate('created_at', '<=', $end)
            ->pluck('cash')
            ->first();

        $birkartStart = Stock::selectRaw('SUM(say * birkart) as birkart')
            ->whereDate('created_at', '<=', $start)
            ->pluck('birkart')
            ->first();

        $birkartEnd = Stock::selectRaw('SUM(say * birkart) as birkart')
            ->whereDate('created_at', '<=', $end)
            ->pluck('birkart')
            ->first();

        $mayaStart = Stock::leftJoin('input_products', 'input_products.stock_id', '=', 'stocks.id')
            ->leftJoin('invoices', 'invoices.id', '=', 'input_products.invoice_id')
            ->whereDate('invoices.date', '<=', $start)
            ->selectRaw('SUM(input_products.count * input_products.maya_deyeri) as mayaStart')
            ->pluck('mayaStart')
            ->first();


        $mayaEnd = Invoice::leftJoin('input_products', 'invoices.id', '=', 'input_products.invoice_id')
            ->whereDate('invoices.date', '<=', $end)
            ->selectRaw('SUM(input_products.count * input_products.maya_deyeri) as maya')
            ->pluck('maya')
            ->first();

        $query = Expense::query();

        $query->where('expense_date', '>=', date('Y-m-') . '01');

        $expenses_sum = $query->sum('expense_amount');

        $startYMD = Carbon::parse($start)->format('Y-m-d');
        $endYMD = Carbon::parse($end)->format('Y-m-d');

        $t1_saled_cost = DB::table(DB::raw('(SELECT
        sl.stock_id,
        SUM(sl.count) AS say,
        calculateSalesItemCost(sl.stock_id, "' . $startYMD . '") AS MayaDeyeri
        FROM sales sl
        GROUP BY sl.stock_id
        ) as sub'))
            ->select(DB::raw('SUM(MayaDeyeri) as total_cost'))
            ->first();

        $t2_saled_cost = DB::table(DB::raw('(SELECT
        sl.stock_id,
        SUM(sl.count) AS say,
        calculateSalesItemCost(sl.stock_id, "' . $endYMD . '") AS MayaDeyeri
        FROM sales sl
        GROUP BY sl.stock_id
        ) as sub'))
            ->select(DB::raw('SUM(MayaDeyeri) as total_cost'))
            ->first();

        $totalMaya = Invoice::leftJoin('input_products', 'invoices.id', '=', 'input_products.invoice_id')
            ->whereDate('invoices.date', '<=', Carbon::now()->format('Y-m-d') . ' 23:59:59')
            ->selectRaw('SUM(input_products.count * input_products.maya_deyeri) as maya')
            ->pluck('maya')
            ->first();

        $totalSatilmisMalinMayaDeyeri = DB::table(DB::raw('(SELECT
        sl.stock_id,
        SUM(sl.count) AS say,
        calculateSalesItemCost(sl.stock_id, "' . Carbon::now()->format('Y-m-d') . ' 23:59:59' . '") AS MayaDeyeri
        FROM sales sl
        GROUP BY sl.stock_id
        ) as sub'))
            ->select(DB::raw('SUM(MayaDeyeri) as total_cost'))
            ->first();

        $discount = Discount::whereBetween('created_at', [$start, $end])->sum('discount_amount');
//        dd([$start, $end]);

        $subquery = DB::table('sales')
            ->leftJoin('discounts', 'sales.receipt_no', '=', 'discounts.receipt_no')
            ->select(
                'sales.user_id',
                'sales.receipt_no',
                DB::raw('SUM(sales.sale_price) as total_sales'),
                DB::raw('IFNULL(MAX(discounts.discount_amount), 0) as total_discount')
            )
            ->where('sales.finished', 1)
            ->whereBetween('sales.created_at', [$start, $end])
            ->groupBy('sales.receipt_no', 'sales.user_id');

        $results = DB::table(DB::raw("({$subquery->toSql()}) as sub"))
            ->mergeBindings($subquery)
            ->leftJoin('users', 'sub.user_id', '=', 'users.id')
            ->select(
                'sub.user_id',
                DB::raw('CONCAT(users.name, " ", users.last_name) as full_name'),
                DB::raw('SUM(sub.total_sales - sub.total_discount) as total_amount')
            )
            ->groupBy('sub.user_id', DB::raw('CONCAT(users.name, " ", users.last_name)'))
            ->orderBy('total_amount', 'desc')
            ->get();


        $kenar_results = KassaHesabati::selectRaw('CONCAT(users.name, " ", users.last_name) as full_name, kassa_hesabatis.helper_relation_id as user_id, SUM(kassa_hesabatis.satis_qiymeti) as total_satis, SUM(kassa_hesabatis.satis_qiymeti - kassa_hesabatis.maya_qiymeti) as kenar_profit')
            ->leftJoin('users', 'kassa_hesabatis.helper_relation_id', '=', 'users.id')
            ->groupBy('kassa_hesabatis.helper_relation_id', 'full_name')
            ->where('kassa_hesabatis.kassa_emeliyyatlari_id', 6)
            ->where('kassa_hesabatis.created_at', '>', $start)
            ->where('kassa_hesabatis.created_at', '<', $end)
            ->get();


//        dd($kenar_results);

        $kassa = DB::table('kassa_hesabatis')
            ->join('kassa_emeliyyatlaris', 'kassa_hesabatis.kassa_emeliyyatlari_id', '=', 'kassa_emeliyyatlaris.id')
            ->select(
                DB::raw('SUM(CASE WHEN kassa_emeliyyatlaris.input_output = 1 THEN kassa_hesabatis.amount ELSE 0 END) as input_amounts'),
                DB::raw('SUM(CASE WHEN kassa_emeliyyatlaris.input_output = 2 THEN kassa_hesabatis.amount ELSE 0 END) as output_amounts')
            )
            ->first();

        $income = DB::table('tickets')
            ->where('status_id', 2)
            ->whereBetween('updated_at', [$start, $end])
            ->sum(DB::raw('cost - maya'));

        // laptop start

        $laptop1Satis = Sale::selectRaw('SUM(sales.sale_price) as total_sales')
            ->join('stocks', 'sales.stock_id', '=', 'stocks.id') // sales və stocks cədvəllərini əlaqələndiririk
            ->where('sales.finished', 1) // yalnız tamamlanmış satışlar
            ->where('stocks.category_id', 11) // yalnız category_id = 11
            ->whereDate('sales.created_at', '<=', $end) // tarixə görə filtr
            ->first()->total_sales;

        $laptop2Satis = Sale::selectRaw('SUM(sales.sale_price) as total_sales')
            ->join('stocks', 'sales.stock_id', '=', 'stocks.id') // sales və stocks cədvəllərini əlaqələndiririk
            ->where('sales.finished', 1) // yalnız tamamlanmış satışlar
            ->where('stocks.category_id', 11) // yalnız category_id = 11
            ->whereDate('sales.created_at', '<=', $start) // tarixə görə filtr
            ->first()->total_sales;

        $laptop1_maya = DB::table(DB::raw('(SELECT
            sl.stock_id,
            SUM(sl.count) AS say,
            calculateSalesItemCost(sl.stock_id, "' . $startYMD . '") AS MayaDeyeri
            FROM sales sl
            JOIN stocks st ON st.id = sl.stock_id
            WHERE st.category_id = 11
            GROUP BY sl.stock_id
        ) as sub'))
            ->select(DB::raw('SUM(MayaDeyeri) as total_cost'))
            ->first();

        $laptop2_maya = DB::table(DB::raw('(SELECT
            sl.stock_id,
            SUM(sl.count) AS say,
            calculateSalesItemCost(sl.stock_id, "' . $endYMD . '") AS MayaDeyeri
            FROM sales sl
            JOIN stocks st ON st.id = sl.stock_id
            WHERE st.category_id = 11
            GROUP BY sl.stock_id
        ) as sub'))
            ->select(DB::raw('SUM(MayaDeyeri) as total_cost'))
            ->first();


        $laptop_maya = $laptop2_maya->total_cost - $laptop1_maya->total_cost;


        $laptop_discount = Discount::selectRaw('SUM(discounts.discount_amount) as total_discount')
            ->join('sales', 'sales.receipt_no', '=', 'discounts.receipt_no') // Discounts və Sales əlaqəsi
            ->join('stocks', 'sales.stock_id', '=', 'stocks.id') // Sales və Stocks əlaqəsi
            ->where('stocks.category_id', 11) // Yalnız category_id = 11 olanlar
            ->whereBetween('discounts.created_at', [$start, $end]) // Tarix intervalı
            ->first()->total_discount;


        $laptop_qazanc = ($laptop1Satis - $laptop2Satis) - $laptop_maya;



        // laptop end

        return view('home', [
            'laptop_qazanc' => $laptop_qazanc,
            'laptop_discount' => $laptop_discount,
            'income' => $income,
            'mayaStart' => $mayaStart,
            'saleStart' => $saleStart,
            'cashStart' => $cashStart,
            'birkartStart' => $birkartStart,
            'mayaEnd' => $mayaEnd,
            'saleEnd' => $saleEnd,
            'cashEnd' => $cashEnd,
            'birkartEnd' => $birkartEnd,
            'expenses_sum' => $expenses_sum,
            't1_saled_cost' => $t1_saled_cost->total_cost,
            't2_saled_cost' => $t2_saled_cost->total_cost,
            'start' => $start,
            'end' => $end,
            'totalMaya' => $totalMaya,
            'totalSatilmisMalinMayaDeyeri' => $totalSatilmisMalinMayaDeyeri->total_cost,
            'discount' => $discount,
            'results' => $results,
            'kenar_results' => $kenar_results,
            'kassa' => $kassa,
        ]);
    }
}

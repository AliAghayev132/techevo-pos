<?php

namespace App\Http\Controllers;

use App\Models\InputProduct;
use App\Http\Requests\StoreInputProductRequest;
use App\Http\Requests\UpdateInputProductRequest;
use App\Models\Stock;
use App\Traits\HesabatAparan;

class InputProductController extends Controller
{
    use HesabatAparan;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = InputProduct::with('getStock')->where('invoice_id', request()->segment(3))->orderBy('id', 'desc')->get();
        $stocks = Stock::orderBy('mehsulun_kodu', 'asc')->get();
        return view('pages.input-products.index', [
            'products' => $products,
            'stocks' => $stocks,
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
    public function store(StoreInputProductRequest $request)
    {
        $stock = Stock::where('mehsulun_kodu', $request->search_product)->first();

        $check_invoice = InputProduct::where('invoice_id', $request->invoice_id)->where('stock_id', $stock->id)->first();

        if ($check_invoice) {
            $stock->update([
                'say' => $stock->say - $check_invoice->count
            ]);

            $check_invoice->update([
                'count' => $request->count,
                'maya_deyeri' => $request->maya_deyeri,
            ]);


            $stock->update([
                'say' => $stock->say + $request->count
            ]);

            $check_invoice = InputProduct::with('getInvoice')->where('invoice_id', $request->invoice_id)->where('stock_id', $stock->id)->first();

            self::qeydEt(3, $check_invoice->id, ($request->count * $request->maya_deyeri), '<a href="' . str_replace(config('app.url'), '', route('input-products.index', ['invoice_id' => $request->invoice_id])) . '" class="btn btn-primary" target="_blank">' . $check_invoice->getInvoice->name . '</a> fakturası üzrə ' . $request->count . ' ədəd ' . $stock->model . ' - ' . $stock->xususiyyetler . '(' . $stock->mehsulun_kodu . ') məhsula ' . ($request->count * $request->maya_deyeri) . ' AZN pul verildi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'update');

            return response()->json([
                'product' => $check_invoice,
                'update' => 'true'
            ], 200);
        }

        $input = InputProduct::create([
            'invoice_id' => $request->invoice_id,
            'stock_id' => $stock->id,
            'count' => $request->count,
            'maya_deyeri' => $request->maya_deyeri,
        ]);

        $stock->update([
            'say' => $stock->say + $request->count
        ]);

        $product = InputProduct::with('getStock', 'getInvoice')->orderByDesc('id')->first();

        self::qeydEt(3, $input->id, $request->count * $request->maya_deyeri, '<a href="' . str_replace(config('app.url'), '', route('input-products.index', ['invoice_id' => $request->invoice_id])) . '" class="btn btn-primary" target="_blank">' . $product->getInvoice->name . '</a> fakturası üzrə ' . $request->count . ' ədəd ' . $stock->model . ' - ' . $stock->xususiyyetler . '(' . $stock->mehsulun_kodu . ') məhsula ' . ($request->count * $request->maya_deyeri) . ' AZN pul verildi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name);

        return response()->json([
            'product' => $product,
            'update' => 'false'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(InputProduct $inputProduct)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InputProduct $inputProduct)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInputProductRequest $request, InputProduct $inputProduct)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $input_product = InputProduct::with('getStock')->whereId(request()->segment(5))->firstOrFail();
        if ($input_product->getStock->say - $input_product->count < 0) {
            toastr()->error('Stok mənfiyə düşür.Görünür siz bu məhsuldan artıq satış etmisiniz');
            return redirect()->back();
        }
        $input_product->getStock->update([
            'say' => $input_product->getStock->say - $input_product->count
        ]);

        $input_product->delete();

        self::qeydEt(8, $input_product->invoice_id, ($input_product->count * $input_product->maya_deyeri), '<a href="' . str_replace(config('app.url'), '', route('input-products.index', ['invoice_id' => $input_product->invoice_id])) . '" class="btn btn-primary" target="_blank">' . $input_product->getInvoice->name . '</a> fakturası üzrə ' . $input_product->count . ' vahid ' . $input_product->getStock->model . ' - ' . $input_product->getStock->xususiyyetler . '(' . $input_product->getStock->mehsulun_kodu . ') məhsul tam iadə olundu və ' . ($input_product->count * $input_product->maya_deyeri) . ' AZN pul kassaya geri qaytarıldı. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'create');

        toastr()->success('Uğurla silindi', 'Əla');
        return redirect()->back();
    }
}

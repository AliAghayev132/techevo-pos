<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoice = '';
        if (request('invoice_id')) {
            $invoice = Invoice::whereId(request('invoice_id'))->firstOrFail();
        }

        $invoices = Invoice::orderBy('date', 'desc')->orderBy('id', 'desc')->get();
        return view('pages.invoices.index', [
            'invoice' => $invoice,
            'invoices' => $invoices,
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
    public function store(StoreInvoiceRequest $request)
    {
        Invoice::create([
            'name' => $request->name,
            'date' => $request->date,
            'user_id' => auth()->id(),
        ]);

        toastr()->success('Faktura yadda saxlanıldı', 'Əla');
        return redirect()->route('invoices.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $invoice->update([
            'name' => $request->name,
            'date' => $request->date,
            'user_id' => auth()->id(),
        ]);

        toastr()->success('Faktura redaktə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $products = $invoice->loadMissing('getInputProducts.getStock')->getInputProducts;
        $action = true;
        foreach ($products as $product) {
            if ($product->getStock->say < $product->count) {
                $action = false;
            }
        }

        if (!$action) {
            toastr()->error('Faktura silinə bilmədi. Çünki, stokda fakturadakından az məhsul var. Yəqin ki, artıq fakturadakı məhsullardan alınıb.', 'Xəta');
            return redirect()->back();
        }

        foreach ($products as $product) {
            $product->getStock->update([
                'say' => $product->getStock->say - $product->count
            ]);
        }

        $invoice->delete();

        toastr()->success('Faktura uğurla silindi', 'Əla');

        return redirect()->route('invoices.index');
    }
}

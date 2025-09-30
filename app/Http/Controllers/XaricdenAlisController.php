<?php

namespace App\Http\Controllers;

use App\Models\CatdirilmaStatusu;
use App\Models\InputProduct;
use App\Models\Invoice;
use App\Models\MehsuluAdinaQebulEden;
use App\Models\Stock;
use App\Models\XaricdenAlis;
use App\Http\Requests\StoreXaricdenAlisRequest;
use App\Http\Requests\UpdateXaricdenAlisRequest;
use App\Traits\HesabatAparan;

class XaricdenAlisController extends Controller
{
    use HesabatAparan;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stocks = Stock::orderBy('id', 'desc')->get();
        $statuses = CatdirilmaStatusu::where('deleted', 0)->orderBy('id', 'desc')->get();
        $mehsuluAdinaQebulEdenler = MehsuluAdinaQebulEden::where('deleted', 0)->get();

        $alises = XaricdenAlis::with('getStock', 'getStatus', 'getQebulEden')
            ->orderBy('id', 'desc')
            ->where('deleted', 0)
            ->paginate(20);

        $alis = '';
        $invoices = '';
        if (request('alis_id')) {
            $alis = XaricdenAlis::with('getStock', 'getStatus', 'getQebulEden')->whereId(request('alis_id'))->firstOrFail();

            $invoices = Invoice::orderBy('date', 'desc')->get();
        }
        return view('pages.xaricden-alislar.index', compact('stocks', 'statuses', 'mehsuluAdinaQebulEdenler', 'alises', 'alis', 'invoices'));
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
    public function store(StoreXaricdenAlisRequest $request)
    {
        XaricdenAlis::create([
            'stok_id' => $request->stok_id,
            'catdirilma_statusus_id' => $request->catdirilma_statusus_id,
            'birinin_qiymeti' => $request->birinin_qiymeti,
            'count' => $request->count,
            'mehsulu_adina_qebul_eden_id' => $request->mehsulu_adina_qebul_eden_id,
            'sifaris_verilme_tarixi' => $request->sifaris_verilme_tarixi,
            'catdirilma_saytinda_beyan_olunma' => $request->catdirilma_saytinda_beyan_olunma,
            'catdirilma_qiymeti' => $request->catdirilma_qiymeti,
            'gomruk_saytinda_beyan_olunma' => $request->gomruk_saytinda_beyan_olunma,
            'gomruk_rusumu' => $request->gomruk_rusumu,
            'user_id' => auth()->id()
        ]);

        $alis = XaricdenAlis::with('getStock', 'getStatus', 'getQebulEden')->orderBy('id', 'desc')->first();

        $total = $request->birinin_qiymeti * $request->count + $request->catdirilma_qiymeti + $request->gomruk_rusumu;

        self::qeydEt(7, $alis->id, $total, '<a href="' . str_replace(config('app.url'), '', route('alislar.index', ['alis_id' => $alis->id])) . '" class="btn btn-primary" target="_blank">' . $alis->getStock->model . ' - ' . $alis->getStock->xususiyyetler . ' - ' . $alis->getStock->mehsulun_kodu . '</a> məhsuluna ' . $total . ' AZN pul verildi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'create');

        return response()->json($alis, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $alis = XaricdenAlis::whereId($id)->firstOrFail();
        $alis->update([
            'deleted' => 1
        ]);

        $total = $alis->birinin_qiymeti * $alis->count + $alis->catdirilma_qiymeti + $alis->gomruk_rusumu;
        self::qeydEt(7, $alis->id, $total, '<a href="' . str_replace(config('app.url'), '', route('alislar.index', ['alis_id' => $alis->id])) . '" class="btn btn-primary" target="_blank">' . $alis->getStock->model . ' - ' . $alis->getStock->xususiyyetler . ' - ' . $alis->getStock->mehsulun_kodu . '</a> məhsulu geri qaytarıldı və ' . $total . ' AZN pul kassaya daxil edildi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'create');
        toastr()->success('Məlumat uğurla silindi', 'Əla');

        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(XaricdenAlis $xaricdenAlis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateXaricdenAlisRequest $request, $id)
    {
        $xaricdenAlis = XaricdenAlis::whereId($id)->where('deleted', 0)->firstOrFail();

        if ($xaricdenAlis->catdirilma_statusus_id == 1) {
            return response()->json([
                'errors' => [
                    'stop_action' => 'Bu məhsul artıq bir dəfə çatdı statusunu aldığına görə siz heç bir əməliyyat apara bilməzsiniz'
                ]
            ], 422);
        }

        if ($request->catdirilma_statusus_id == 1) {
            $stock = Stock::where('id', $request->stok_id)->firstOrFail();

            $check_invoice = InputProduct::where('invoice_id', $request->selected_invoice_id)->where('stock_id', $stock->id)->first();

            if ($check_invoice) {
                return response()->json([
                    'errors' => [
                        'old_invoice' => 'Bu faktura üzrə artıq 1 dəfə məhsul almısınız'
                    ]
                ], 422);
            } else {
                $maya_deyeri = round(($request->birinin_qiymeti * $request->count + $request->catdirilma_qiymeti + $request->gomruk_rusumu) / $request->count, 2);

                InputProduct::create([
                    'invoice_id' => $request->selected_invoice_id,
                    'stock_id' => $stock->id,
                    'count' => $request->count,
                    'maya_deyeri' => $maya_deyeri,
                ]);

                $stock->update([
                    'say' => $stock->say + $request->count
                ]);
            }
        }

        $xaricdenAlis->update([
            'stok_id' => $request->stok_id,
            'catdirilma_statusus_id' => $request->catdirilma_statusus_id,
            'birinin_qiymeti' => $request->birinin_qiymeti,
            'count' => $request->count,
            'mehsulu_adina_qebul_eden_id' => $request->mehsulu_adina_qebul_eden_id,
            'sifaris_verilme_tarixi' => $request->sifaris_verilme_tarixi,
            'catdirilma_saytinda_beyan_olunma' => $request->catdirilma_saytinda_beyan_olunma,
            'catdirilma_qiymeti' => $request->catdirilma_qiymeti,
            'gomruk_saytinda_beyan_olunma' => $request->gomruk_saytinda_beyan_olunma,
            'gomruk_rusumu' => $request->gomruk_rusumu,
            'invoice_id' => $request->catdirilma_statusus_id == 1 ? $request->selected_invoice_id : null,
            'user_id' => auth()->id()
        ]);

        $alis = XaricdenAlis::with('getStock', 'getStatus', 'getQebulEden')->whereId($id)->firstOrFail();

        $total = $request->birinin_qiymeti * $request->count + $request->catdirilma_qiymeti + $request->gomruk_rusumu;

        self::qeydEt(7, $alis->id, $total, '<a href="' . str_replace(config('app.url'), '', route('alislar.index', ['alis_id' => $alis->id])) . '" class="btn btn-primary" target="_blank">' . $alis->getStock->model . ' - ' . $alis->getStock->xususiyyetler . ' - ' . $alis->getStock->mehsulun_kodu . '</a> məhsuluna ' . $total . ' AZN pul verildi. <br/> <b>Əməliyyatı aparan:<b/> ' . auth()->user()->name . ' ' . auth()->user()->last_name, 'update');

        return response()->json($alis, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}

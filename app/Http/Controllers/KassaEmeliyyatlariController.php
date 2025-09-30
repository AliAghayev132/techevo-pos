<?php

namespace App\Http\Controllers;

use App\Models\KassaEmeliyyatlari;
use App\Http\Requests\StoreKassaEmeliyyatlariRequest;
use App\Http\Requests\UpdateKassaEmeliyyatlariRequest;

class KassaEmeliyyatlariController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kassas = KassaEmeliyyatlari::where('deleted', 0)->get();
        return view('pages.kassa.emeliyyatlar.index', compact('kassas'));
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
    public function store(StoreKassaEmeliyyatlariRequest $request)
    {
        $kassa_emeliyyati = KassaEmeliyyatlari::create([
            'emeliyyat_adi' => $request->emeliyyat_adi,
            'input_output' => $request->input_output,
            'system_other' => 1
        ]);

        return response()->json($kassa_emeliyyati, 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(KassaEmeliyyatlari $kassaEmeliyyatlari)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KassaEmeliyyatlari $kassaEmeliyyatlari)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKassaEmeliyyatlariRequest $request, KassaEmeliyyatlari $kassaEmeliyyati)
    {
        $kassaEmeliyyati = KassaEmeliyyatlari::whereId(request()->segment(3))->firstOrFail();

        $kassaEmeliyyati->update([
            'emeliyyat_adi' => $request->emeliyyat_adi,
            'input_output' => $request->input_output,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $kassaEmeliyyati = KassaEmeliyyatlari::whereId(request()->segment(3))->firstOrFail();
        $kassaEmeliyyati->update([
            'deleted' => 1,
        ]);

        toastr()->success('Kassa əməliyyatı uğurla silindi','Əla');

        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\MehsuluAdinaQebulEden;
use App\Http\Requests\StoreMehsuluAdinaQebulEdenRequest;
use App\Http\Requests\UpdateMehsuluAdinaQebulEdenRequest;

class MehsuluAdinaQebulEdenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $qebul_eden = '';
        if (request('qebul_eden_id')) {
            $qebul_eden = MehsuluAdinaQebulEden::whereId(request('qebul_eden_id'))->firstOrFail();
        }

        $qebul_edenler = MehsuluAdinaQebulEden::orderBy('id', 'desc')->where('deleted', 0)->get();
        return view('pages.mehsulu-qebul-edenler.index', [
            'qebul_eden' => $qebul_eden,
            'qebul_edenler' => $qebul_edenler,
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
    public function store(StoreMehsuluAdinaQebulEdenRequest $request)
    {
        MehsuluAdinaQebulEden::create([
            'full_name' => $request->full_name,
            'fin' => $request->fin,
        ]);

        toastr()->success('Yadda saxlanıldı', 'Əla');
        return redirect()->route('mehsulu-adina-qebul-edenler.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(MehsuluAdinaQebulEden $mehsuluAdinaQebulEden)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MehsuluAdinaQebulEden $mehsuluAdinaQebulEden)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMehsuluAdinaQebulEdenRequest $request, $id)
    {
        $mehsuluAdinaQebulEden = MehsuluAdinaQebulEden::whereId($id)->firstOrFail();

        $mehsuluAdinaQebulEden->update([
            'full_name' => $request->full_name,
            'fin' => $request->fin,
        ]);

        toastr()->success('Yadda saxlanıldı', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mehsuluAdinaQebulEden = MehsuluAdinaQebulEden::whereId($id)->firstOrFail();

        $mehsuluAdinaQebulEden->update([
            'deleted' => 1
        ]);

        toastr()->success('Uğurla silindi', 'Əla');

        return redirect()->route('mehsulu-adina-qebul-edenler.index');
    }
}

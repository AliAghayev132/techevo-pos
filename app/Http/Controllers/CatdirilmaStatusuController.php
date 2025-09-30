<?php

namespace App\Http\Controllers;

use App\Models\CatdirilmaStatusu;
use App\Http\Requests\StoreCatdirilmaStatusuRequest;
use App\Http\Requests\UpdateCatdirilmaStatusuRequest;

class CatdirilmaStatusuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = '';
        if (request('status_id')) {
            $status = CatdirilmaStatusu::whereId(request('status_id'))->where('system_other', 1)->firstOrFail();
        }

        $statuses = CatdirilmaStatusu::orderBy('id', 'desc')->where('deleted',0)->get();
        return view('pages.catdirilma-statuslari.index', [
            'status' => $status,
            'statuses' => $statuses,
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
    public function store(StoreCatdirilmaStatusuRequest $request)
    {
        CatdirilmaStatusu::create([
            'name' => $request->name,
            'system_other' => 1,
        ]);

        toastr()->success('Status yadda saxlanıldı', 'Əla');
        return redirect()->route('catdirilma-statuslari.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(CatdirilmaStatusu $catdirilmaStatusu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CatdirilmaStatusu $catdirilmaStatusu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCatdirilmaStatusuRequest $request, $id)
    {
        $status = CatdirilmaStatusu::whereId($id)->where('system_other', 1)->firstOrFail();

        $status->update([
            'name' => $request->name,
        ]);

        toastr()->success('Status redaktə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $status = CatdirilmaStatusu::whereId($id)->where('system_other', 1)->firstOrFail();

        $status->update([
            'deleted' => 1,
        ]);

        toastr()->success('Status silindi', 'Əla');
        return redirect()->back();
    }
}

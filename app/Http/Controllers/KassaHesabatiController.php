<?php

namespace App\Http\Controllers;

use App\Models\KassaEmeliyyatlari;
use App\Models\KassaHesabati;
use App\Http\Requests\StoreKassaHesabatiRequest;
use App\Http\Requests\UpdateKassaHesabatiRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class KassaHesabatiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = DB::table('kassa_hesabatis')
            ->join('kassa_emeliyyatlaris', 'kassa_hesabatis.kassa_emeliyyatlari_id', '=', 'kassa_emeliyyatlaris.id')
            ->select(
                DB::raw('SUM(CASE WHEN kassa_emeliyyatlaris.input_output = 1 THEN kassa_hesabatis.amount ELSE 0 END) as input_amounts'),
                DB::raw('SUM(CASE WHEN kassa_emeliyyatlaris.input_output = 2 THEN kassa_hesabatis.amount ELSE 0 END) as output_amounts')
            )
            ->first();


        $notes = KassaHesabati::with('getOperation')->orderBy('id', 'desc')->orderBy('id', 'desc')->paginate(20);

        $kassa_emeliyyatlaris = KassaEmeliyyatlari::where('system_other', 1)->get();

        $workers = User::all();

        return view('pages.hesab-qeydleri.index', [
            'notes' => $notes,
            'result' => $result,
            'kassa_emeliyyatlaris' => $kassa_emeliyyatlaris,
            'workers' => $workers,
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
    public function store(StoreKassaHesabatiRequest $request)
    {
        if ($request->kassa_emeliyyatlari_id == 4 || $request->kassa_emeliyyatlari_id == 5) {
            $data = [
                'kassa_emeliyyatlari_id' => $request->kassa_emeliyyatlari_id,
                'helper_relation_id' => 0,
                'worker_id' => auth()->id(),
                'amount' => $request->amount,
                'description' => $request->description,
            ];
        } else {
            $data = [
                'kassa_emeliyyatlari_id' => $request->kassa_emeliyyatlari_id,
                'helper_relation_id' => $request->kassa_emeliyyatlari_id == 6 ? $request->user_id : 0,
                'worker_id' => auth()->id(),
                'amount' => $request->satis_qiymeti - $request->amount,
                'description' => $request->description,
            ];
        }


        if ($request->kassa_emeliyyatlari_id == 6) {
            $data['maya_qiymeti'] = $request->amount;
            $data['satis_qiymeti'] = $request->satis_qiymeti;
        }

        KassaHesabati::create($data);

        toastr()->success('Əməliyyat uğurla başa çatdı', 'Əla');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(KassaHesabati $kassaHesabati)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KassaHesabati $kassaHesabati)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKassaHesabatiRequest $request, KassaHesabati $kassaHesabati)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KassaHesabati $kassaHesabati)
    {
        //
    }
}

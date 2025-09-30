<?php

namespace App\Http\Controllers;

use App\Models\KassaHesabati;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkersController extends Controller
{
    public function index()
    {
        $workers = User::where('id', '>', 1)->get();

        return view('pages.workers.index', [
            'workers' => $workers,
        ]);
    }

    public function blocker(Request $request)
    {
        $rules = [
            'id' => 'required|exists:users,id',
        ];
        if ($request->has('action') && $request->action == 'passwordUpdate') {
            $rules['password'] = 'required|min:8|max:40';
        } else {
            $rules['checked'] = ['required', Rule::in([0, 1])];
        }

        $this->validate($request, $rules, [], [
            'id' => 'İşçi',
            'checked' => 'Bloker',
            'password' => 'Şifrə',
        ]);

        $worker = User::whereId($request->id)->first();

        if ($request->has('action') && $request->action == 'passwordUpdate') {
            $worker->update([
                'password' => bcrypt($request->password)
            ]);
        } else {
            $worker->update([
                'is_blocked' => $request->checked
            ]);
        }
    }

    public function kenardanSatisHesabatlari($id)
    {
        $hesabats = KassaHesabati::query()->with('getAccountWriter', 'getOutSeller')
            ->where('kassa_emeliyyatlari_id', 6)
            ->where('helper_relation_id', $id)
            ->orderBy('id', 'desc');

        if (\request()->has('start_date') && \request()->filled('start_date')) {
            $hesabats->where('created_at', '>=', \request('start_date').' 00:00:00');
        }

        if (\request()->has('end_date') && \request()->filled('end_date')) {
            $hesabats->where('created_at', '<=', \request('end_date').' 23:59:59');
        }

        $hesabat_sum = $hesabats->sum('amount');

        $hesabats = $hesabats->paginate(1);

        return view('pages.kenardan-satis.index', [
            'hesabats' => $hesabats,
            'hesabat_sum' => $hesabat_sum
        ]);
    }
}

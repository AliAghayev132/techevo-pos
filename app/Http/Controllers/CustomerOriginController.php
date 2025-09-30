<?php

namespace App\Http\Controllers;

use App\Models\CustomerOrigin;
use App\Http\Requests\StoreCustomerOriginRequest;
use App\Http\Requests\UpdateCustomerOriginRequest;
use Illuminate\Http\Request;

class CustomerOriginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer_origin = '';
        if (request('customer_origin_id')) {
            $customer_origin = CustomerOrigin::whereId(request('customer_origin_id'))->firstOrFail();
        }

        $customer_origins = CustomerOrigin::orderBy('order_no', 'asc')->get();
        return view('pages.customer-origin.index', [
            'customer_origin' => $customer_origin,
            'customer_origins' => $customer_origins,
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
    public function store(StoreCustomerOriginRequest $request)
    {
        CustomerOrigin::create([
            'name' => $request->name,
        ]);

        toastr()->success('Mənbə yadda saxlanıldı', 'Əla');
        return redirect()->route('customer-origins.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(CustomerOrigin $origin)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CustomerOrigin $origin)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerOriginRequest $request)
    {
        $customer_origin = CustomerOrigin::whereId(request()->segment(3))->firstOrFail();
        $customer_origin->update([
            'name' => $request->name
        ]);

        toastr()->success('Mənbə redaktə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $customer_origin = CustomerOrigin::whereId(request()->segment(3))->firstOrFail();
        $customer_origin->delete();

        toastr()->success('Mənbə uğurla silindi', 'Əla');

        return redirect()->route('customer-origins.index');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order_no');
        foreach ($order as $index => $id) {
            $customer_origin = CustomerOrigin::find($id);
            if ($customer_origin) {
                $customer_origin->order_no = $index;
                $customer_origin->save();
            }
        }

        return response()->json(['success' => true]);
    }

    public function customer_origins_list()
    {
        $id = request('id');
        $search = request('term', null);

        if ($id) {
            $item = CustomerOrigin::where('id', $id)->first();
            if ($item) {
                return response()->json(['data' => $item]);
            }

            return response()->json([
                'error' => 'Məlumat tapılmadı'
            ], 404);

        }

        $customerOrigins = CustomerOrigin::when($search !== null, function ($query) use ($search) {
                    $query->whereRaw("REPLACE(name, ' ', '') LIKE ?", ['%' . str_replace(' ', '', $search) . '%']);
            })
            ->orderBy('order_no', 'asc')
            ->paginate(15);

        return response()->json($customerOrigins);
    }

}

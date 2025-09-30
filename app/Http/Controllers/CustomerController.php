<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Models\CustomerOrigin;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer = '';
        if (request('customer_id')) {
            $customer = Customer::whereId(request('customer_id'))->where('deleted', 0)->with('getCustomerOrigins')->firstOrFail();
        }

        $customers = Customer::where('deleted', 0)->orderBy('order_no', 'asc')->orderBy('id', 'desc')->with('getCustomerOrigins')->paginate(20);
        $customer_origins = CustomerOrigin::orderBy('order_no', 'asc')->get();

        return view('pages.customers.index', [
            'customer' => $customer,
            'customers' => $customers,
            'customer_origins' => $customer_origins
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
    public function store(StoreCustomerRequest $request)
    {
        $phone = preg_replace("/[^0-9]/", "", $request->phone);

        $customer = Customer::create([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'phone' => $phone,
            'birthday' => $request->birthday,
            'customer_origin_id' => $request->customer_origin_id,
        ]);

        if($request->has('method') && $request->method === 'ajax') return response()->json($customer);

        toastr()->success('Müştəri yadda saxlanıldı', 'Əla');
        return redirect()->route('customers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $phone = preg_replace("/[^0-9]/", "", request('phone'));

        $customer = Customer::where('phone', $phone)->where('deleted', '0')->with('getCustomerOrigins')->first();
        if ($customer) return response()->json($customer, 200);

        return response()->json($customer, 404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request)
    {
        $customer = Customer::whereId(request()->segment(3))->where('deleted', 0)->firstOrFail();

        $phone = preg_replace("/[^0-9]/", "", $request->phone);
        $customer->update([
            'name' => $request->name,
            'last_name' => $request->last_name,
            'phone' => $phone,
            'birthday' => $request->birthday,
            'customer_origin_id' => $request->customer_origin_id,
        ]);

        toastr()->success('Müştəri redaktə edildi', 'Əla');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $customer = Customer::whereId(request()->segment(3))->where('deleted', 0)->firstOrFail();
        $customer->update([
            'deleted' => 1
        ]);

        toastr()->success('Müştəri silindi', 'Əla');
        return redirect()->back();
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order_no');
        foreach ($order as $index => $id) {
            $customer = Customer::find($id);
            if ($customer) {
                $customer->order_no = $index;
                $customer->save();
            }
        }

        return response()->json(['success' => true]);
    }

    public function customers_list()
    {
        $id = request('id');
        $search = request('term', null);

        if ($id) {
            $item = Customer::where('id', $id)->first();
            if ($item) {
                return response()->json(['data' => $item]);
            }

            return response()->json([
                'error' => 'Məlumat tapılmadı'
            ], 404);
        }

        $customers = Customer::when($search !== null, function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->whereRaw("REPLACE(name, ' ', '') LIKE ?", ['%' . str_replace(' ', '', $search) . '%'])
                    ->orWhereRaw("REPLACE(last_name, ' ', '') LIKE ?", ['%' . str_replace(' ', '', $search) . '%'])
                    ->orWhereRaw("REPLACE(phone, ' ', '') LIKE ?", ['%' . str_replace(' ', '', $search) . '%']);
            });
        })
            ->orderBy('order_no')
            ->paginate(15);

        return response()->json($customers);
    }
}

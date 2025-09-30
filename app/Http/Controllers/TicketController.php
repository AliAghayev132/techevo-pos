<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerOrigin;
use App\Models\Problem;
use App\Models\Status;
use App\Models\Ticket;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use App\Models\TicketWorks;
use Carbon\Carbon;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customer_id = request('customer_id',null);

        $tickets = Ticket::with('getWorker', 'getCustomer','getCustomerOrigin' ,'getWorks', 'getStatus')
            ->orderBy('id', 'desc')
            ->when($customer_id !== null,static function($query) use ($customer_id){
                $query->where('customer_id', $customer_id);
            })
            ->where('deleted', 0);

        if($customer_id !== null)
        {
            $tickets = $tickets->with('getWorks.getProblem')->get()->map(function ($ticket) {
                $ticket->created_formatted_date = Carbon::parse($ticket->created_at)->format('d-m-Y H:i');
                return $ticket;
            });
            return response()->json($tickets,200);
        }

        $tickets = $tickets->paginate(20);

        $problems = Problem::where('deleted', 0)->get();
        $statuses = Status::where('deleted', 0)->get();

        return view('pages.tickets.index', compact('tickets', 'problems', 'statuses'));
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
    public function store(StoreTicketRequest $request)
    {
        $phone = preg_replace("/[^0-9]/", "", request('phone'));

        if($request->ticket_id == '') {
            $customer = Customer::where('phone', $phone)->first();
            if ($customer) {
                $customer->update([
                    'name' => $request->name,
                    'last_name' => $request->last_name,
                    'phone' => $phone,
                    'birthday' => $request->birthday,
                    'customer_origin_id' => $request->customer_origin_id
                ]);
            } else {
                $customer = Customer::create([
                    'name' => $request->name,
                    'last_name' => $request->last_name,
                    'phone' => $phone,
                    'birthday' => $request->birthday,
                    'customer_origin_id' => $request->customer_origin_id
                ]);
            }

            $ticket = Ticket::create([
                'worker_id' => auth()->id(),
                'customer_id' => $customer->id,
                'status_id' => $request->status_id,
                'description' => $request->description,
                'cost' => $request->cost,
                'maya' => $request->maya,
            ]);

            foreach ($request->problem_id as $problem) {
                TicketWorks::create([
                    'ticket_id' => $ticket->id,
                    'problem_id' => $problem,
                ]);
            }

            $ticket = Ticket::with('getWorker', 'getCustomer', 'getCustomerOrigin', 'getProblem', 'getStatus', 'getWorks.getProblem')
                ->latest()
                ->first();
        } else {
            $ticket = Ticket::with('getWorker', 'getCustomer', 'getStatus', 'getCustomerOrigin' ,'getWorks')
                ->whereId($request->ticket_id)
                ->first();

            $ticket->getCustomer->update([
                'name' => $request->name,
                'last_name' => $request->last_name,
                'phone' => $phone,
                'birthday' => $request->birthday,
                'customer_origin_id' => $request->customer_origin_id
            ]);

            $ticket->update([
                'worker_id' => auth()->id(),
                'customer_id' => $ticket->getCustomer->id,
                'status_id' => $request->status_id,
                'description' => $request->description,
                'cost' => $request->cost,
                'maya' => $request->maya,
            ]);

            TicketWorks::where('ticket_id', $ticket->id)->delete();

            foreach ($request->problem_id as $problem) {
                TicketWorks::create([
                    'ticket_id' => $ticket->id,
                    'problem_id' => $problem,
                ]);
            }

            $ticket = Ticket::with('getWorker', 'getCustomer', 'getStatus','getCustomerOrigin', 'getWorks.getProblem')
                ->whereId($request->ticket_id)
                ->first();
        }

        return response()->json([
            'message' => 'Ticket yadda saxlanıldı',
            'ticket' => $ticket
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $ticket = Ticket::with('getWorker', 'getCustomer', 'getWorks', 'getStatus')
            ->whereId(request()->segment(3))
            ->firstOrFail();

        $customer_origin_id = $ticket->getCustomer->customer_origin_id;
        $customer_origin = '';

        if($customer_origin_id !== null)
        {
            $customer_origin = CustomerOrigin::whereId($customer_origin_id)->firstOrFail();
        }

        $ticket->get_customer_origin = $customer_origin;

        return response()->json($ticket, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTicketRequest $request, Ticket $ticket)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ticket $ticket)
    {
        //
    }
}

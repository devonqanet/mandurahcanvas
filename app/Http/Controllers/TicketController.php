<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use App\Models\User;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function dashboard()
    {
        return view('ticketmanage.dashboard');
    }

    public function index()
    {
        $tickets = Cache::tags(['tickets'])->remember('tickets_all', 3600, function () {
            return Ticket::where('status', '1')->get();
        });
        
        return view('ticketmanage.tickets.index', compact('tickets'));
    }

    public function create()
    {
        if(!Auth::user()->hasPermission('create-post'))
        {
            return view('admin.401');
        }

        return view('ticketmanage.tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mobile' => 'required',
            'startdate' => 'required',
            'enddate' => 'required',
            'ticketprice' => 'required'
        ]);

        $ticket = new Ticket;

        $ticket->name = $request->name;
        $ticket->mobile = $request->mobile;
        $ticket->startdate = $request->startdate;
        $ticket->enddate = $request->enddate;
        $ticket->amount = $request->ticketprice;

        if($ticket->save())
        {
            // Invalidate the 'all' cache so the next request gets fresh data
            Cache::tags(['tickets'])->forget('tickets_all');

            return response()->json([
                'status' => 200,
                'message' => 'Ticket create successfully!',
                'redirect_url' => route('ticket.index')
            ]);
        }
    }

    public function edit($id)
    {
        if(!Auth::user()->hasPermission('edit-post'))
        {
            return view('admin.401');
        }

        $ticket = Cache::tags(['tickets'])->remember("ticket_{$id}", 3600, function () use ($id) {
            return Ticket::findOrFail($id);
        });
    
        return view('ticketmanage.tickets.edit', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'mobile' => 'required',
            'startdate' => 'required',
            'enddate' => 'required',
            'ticketprice' => 'required'
        ]);

        $ticket = Ticket::findOrFail($id);

        $ticket->name = $request->name;
        $ticket->mobile = $request->mobile;
        $ticket->startdate = $request->startdate;
        $ticket->enddate = $request->enddate;
        $ticket->amount = $request->ticketprice;

        if($ticket->update())
        {
            Cache::tags(['tickets'])->forget("ticket_{$id}");
            Cache::tags(['tickets'])->forget('tickets_all');

            return response()->json([
                'status' => 200,
                'message' => 'Ticket update successfully!',
                'redirect_url' => route('ticket.index')
            ]);
        }
    }

    public function delete(Request $request, $id)
    {
        if(!Auth::user()->hasPermission('delete-post'))
        {
            return response()->json([
                'status' => 403,
                'message' => 'Sorry! You are not allowed'
            ], 403);
        }

        $ticket = Ticket::findOrFail($id);
        $ticket->delete();
        
        Cache::tags(['tickets'])->forget("ticket_{$id}");
        Cache::tags(['tickets'])->forget('tickets_all');

        return response()->json([
            'status' => 200,
            'message' => 'Ticket deleted successfully!',
            'redirect_url' => route('ticket.index')
        ]);
        
    }
}

<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Event $event): View
    {
        Gate::authorize('manage', $event);
        $tickets = $event->tickets()->paid()->with('user')->latest('paid_at')->get();

        return view('organizer.guests', [
            'event' => $event,
            'tickets' => $tickets,
            'sold' => $tickets->sum('quantity'),
            'inside' => $tickets->whereNotNull('checked_in_at')->sum('quantity'),
        ]);
    }

    public function checkIn(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        $code = strtoupper(preg_replace('/[^a-z0-9]/i', '', $request->validate(['code' => ['required', 'string', 'max:20']])['code']));
        $ticket = $event->tickets()->paid()->with('user')->where('code', $code)->first();
        if (! $ticket) {
            return back()->with('error', __('Code inconnu pour cet événement.'));
        }
        // Only one of two simultaneous scans can win.
        $entered = $event->tickets()->whereKey($ticket->id)->whereNull('checked_in_at')->update(['checked_in_at' => now()]);
        if (! $entered) {
            return back()->with('error', __('Billet déjà utilisé à :time.', ['time' => $ticket->checked_in_at?->isoFormat('LT') ?? now()->isoFormat('LT')]));
        }

        return back()->with('status', __('Entrée validée : :name, :count place(s).', ['name' => $ticket->user->name, 'count' => $ticket->quantity]));
    }
}

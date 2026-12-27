<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Services\Checkout;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(private Checkout $checkout) {}

    public function index(Request $request): View
    {
        [$past, $upcoming] = $request->user()->tickets()->paid()->with('event')->get()
            ->sortBy('event.date_start')
            ->partition(fn (Ticket $ticket) => $ticket->event->date_end->isPast());

        return view('tickets.index', ['upcoming' => $upcoming, 'past' => $past->reverse()]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $quantity = (int) $request->validate(['quantity' => ['required', 'integer', 'between:1,'.Ticket::MAX]])['quantity'];

        // The price always comes from the event, and the row lock stops two buyers from taking the last seat.
        $ticket = DB::transaction(function () use ($request, $event, $quantity) {
            $event = Event::lockForUpdate()->findOrFail($event->id);
            if ($event->isPast()) {
                throw ValidationException::withMessages(['quantity' => __('Cet événement a déjà commencé.')]);
            }
            // A new attempt replaces the buyer's own unpaid one instead of holding seats twice.
            $event->tickets()->where('user_id', $request->user()->id)->whereNull('paid_at')->whereNull('stripe_session')->delete();
            if ($event->remaining() < $quantity) {
                throw ValidationException::withMessages(['quantity' => __('Il ne reste pas assez de places.')]);
            }

            return $event->tickets()->create(['user_id' => $request->user()->id, 'price' => $event->price, 'quantity' => $quantity]);
        });

        if ($ticket->total() === 0) {
            $ticket->markPaid();

            return redirect()->route('tickets.show', $ticket)->with('status', __('C’est réservé ! Voici votre billet.'));
        }

        return $this->checkout->isDemo()
            ? redirect()->route('tickets.demo', $ticket)
            : redirect()->away($this->checkout->start($ticket));
    }

    /** Return address after Stripe: the payment is checked with Stripe before anything is confirmed. */
    public function paid(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->own($request, $ticket);
        if (! $ticket->isPaid() && ! $this->checkout->isPaid($ticket)) {
            return redirect()->route('events.show', $ticket->event)->with('error', __('Le paiement n’a pas été confirmé.'));
        }
        $ticket->markPaid();

        return redirect()->route('tickets.show', $ticket)->with('status', __('Paiement reçu ! Voici votre billet.'));
    }

    public function demo(Request $request, Ticket $ticket): View|RedirectResponse
    {
        $this->own($request, $ticket);
        abort_unless($this->checkout->isDemo(), 404);
        if ($ticket->isPaid()) {
            return redirect()->route('tickets.show', $ticket);
        }

        return view('tickets.demo', ['ticket' => $ticket]);
    }

    public function payDemo(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->own($request, $ticket);
        abort_unless($this->checkout->isDemo(), 404);
        if ($ticket->isExpired()) {
            return redirect()->route('events.show', $ticket->event)->with('error', __('Cette réservation a expiré. Recommencez.'));
        }
        $ticket->markPaid();

        return redirect()->route('tickets.show', $ticket)->with('status', __('Paiement simulé. Voici votre billet.'));
    }

    public function show(Request $request, Ticket $ticket): View
    {
        $this->own($request, $ticket);
        abort_unless($ticket->isPaid(), 404);
        $svg = (new Writer(new ImageRenderer(new RendererStyle(220, 0), new SvgImageBackEnd)))->writeString($ticket->code);

        return view('tickets.show', ['ticket' => $ticket, 'qr' => preg_replace('/^<\?xml[^>]*>\s*/', '', $svg)]);
    }

    /** Someone else's ticket looks like it does not exist. */
    private function own(Request $request, Ticket $ticket): void
    {
        abort_unless($ticket->user_id === $request->user()->id, 404);
    }
}

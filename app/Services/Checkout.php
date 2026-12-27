<?php

namespace App\Services;

use App\Models\Ticket;
use Stripe\StripeClient;

/** Stripe Checkout. Without a secret key the app runs in demo mode and never contacts Stripe. */
class Checkout
{
    public function isDemo(): bool
    {
        return blank(config('stripe.sk'));
    }

    /** Creates the payment page and returns its address. */
    public function start(Ticket $ticket): string
    {
        $session = $this->stripe()->checkout->sessions->create([
            'mode' => 'payment',
            'client_reference_id' => (string) $ticket->id,
            'customer_email' => $ticket->user->email,
            'line_items' => [[
                'quantity' => $ticket->quantity,
                'price_data' => [
                    'currency' => 'mad',
                    'unit_amount' => $ticket->price * 100,
                    'product_data' => ['name' => $ticket->event->title],
                ],
            ]],
            'success_url' => route('tickets.paid', $ticket),
            'cancel_url' => route('events.show', $ticket->event),
            // Stripe accepts 30 minutes at least; it must end before the seats are released.
            'expires_at' => now()->addMinutes(Ticket::HOLD - 4)->timestamp,
        ]);
        $ticket->forceFill(['stripe_session' => $session->id])->save();

        return $session->url;
    }

    /** Asks Stripe, never the browser, whether this ticket has been paid. */
    public function isPaid(Ticket $ticket): bool
    {
        if ($this->isDemo() || ! $ticket->stripe_session) {
            return false;
        }
        $session = $this->stripe()->checkout->sessions->retrieve($ticket->stripe_session);

        return $session->payment_status === 'paid' && $session->client_reference_id === (string) $ticket->id;
    }

    private function stripe(): StripeClient
    {
        return new StripeClient(config('stripe.sk'));
    }
}

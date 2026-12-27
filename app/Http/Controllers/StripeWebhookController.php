<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

/** Confirms a ticket even when the buyer closes the tab right after paying. */
class StripeWebhookController extends Controller
{
    public function __invoke(Request $request): Response
    {
        abort_if(blank(config('stripe.webhook')), 404);
        try {
            $event = Webhook::constructEvent($request->getContent(), $request->header('Stripe-Signature', ''), config('stripe.webhook'));
        } catch (SignatureVerificationException|UnexpectedValueException) {
            abort(400);
        }
        if ($event->type === 'checkout.session.completed' && $event->data->object->payment_status === 'paid') {
            Ticket::where('stripe_session', $event->data->object->id)->first()?->markPaid();
        }

        return response()->noContent();
    }
}

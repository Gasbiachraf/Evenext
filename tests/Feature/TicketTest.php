<?php

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use App\Services\Checkout;

beforeEach(fn () => $this->user = User::factory()->create());

function buy(Event $event, int $quantity = 1, array $extra = [])
{
    return test()->actingAs(test()->user)->post(route('tickets.store', $event), ['quantity' => $quantity] + $extra);
}

it('takes the price from the event, not from the browser', function () {
    buy(Event::factory()->create(['price' => 250]), 2, ['price' => 1])->assertRedirect();

    expect(Ticket::sole())->price->toBe(250)->quantity->toBe(2)->isPaid()->toBeFalse();
});

it('gives free tickets at once', function () {
    buy(Event::factory()->create(['price' => 0]))->assertRedirect(route('tickets.show', Ticket::sole()));

    expect(Ticket::sole()->isPaid())->toBeTrue();
});

it('never sells more seats than the event has', function () {
    $event = Event::factory()->create(['capacity' => 3]);
    Ticket::factory()->for($event)->create(['quantity' => 2]);

    buy($event, 2)->assertSessionHasErrors('quantity');
    buy($event, 1)->assertSessionHasNoErrors();
    expect($event->fresh()->remaining())->toBe(0);
});

it('releases unpaid seats after a while', function () {
    $event = Event::factory()->create(['capacity' => 2]);
    Ticket::factory()->for($event)->unpaid()->create(['quantity' => 2]);
    expect($event->fresh()->remaining())->toBe(0);

    $this->travel(Ticket::HOLD + 1)->minutes();
    expect($event->fresh()->remaining())->toBe(2);
});

it('refuses bad quantities and past events', function (int $quantity) {
    buy(Event::factory()->create(), $quantity)->assertSessionHasErrors('quantity');
})->with([0, -1, 11]);

it('refuses events that have started', function () {
    buy(Event::factory()->create(['date_start' => now()->subHour()]))->assertSessionHasErrors('quantity');
});

it('does not confirm a ticket until Stripe says it is paid', function (bool $paid) {
    $this->mock(Checkout::class)->shouldReceive('isPaid')->once()->andReturn($paid);
    $ticket = Ticket::factory()->unpaid()->for($this->user)->create(['stripe_session' => 'cs_test']);

    $this->actingAs($this->user)->get(route('tickets.paid', $ticket))->assertRedirect($paid ? route('tickets.show', $ticket) : route('events.show', $ticket->event));
    expect($ticket->fresh()->isPaid())->toBe($paid);
})->with([true, false]);

it('sends buyers to Stripe when a key is set', function () {
    $mock = $this->mock(Checkout::class);
    $mock->shouldReceive('isDemo')->andReturn(false);
    $mock->shouldReceive('start')->once()->andReturn('https://checkout.stripe.com/pay');

    buy(Event::factory()->create())->assertRedirect('https://checkout.stripe.com/pay');
});

it('only offers the demo payment without a Stripe key', function () {
    $ticket = Ticket::factory()->unpaid()->for($this->user)->create();
    config(['stripe.sk' => 'sk_test_x']);
    $this->actingAs($this->user)->post(route('tickets.demo.pay', $ticket))->assertNotFound();
    expect($ticket->fresh()->isPaid())->toBeFalse();

    config(['stripe.sk' => null]);
    $this->get(route('tickets.demo', $ticket))->assertOk();
    $this->post(route('tickets.demo.pay', $ticket))->assertRedirect(route('tickets.show', $ticket));
    $this->get(route('tickets.show', $ticket))->assertOk()->assertSee($ticket->prettyCode())->assertSee('<svg', false);
    $this->get(route('tickets.index'))->assertOk()->assertSee($ticket->event->title);
});

it('hides other people’s tickets', function () {
    $ticket = Ticket::factory()->create();
    $unpaid = Ticket::factory()->unpaid()->create();
    $this->actingAs($this->user);

    $this->get(route('tickets.show', $ticket))->assertNotFound();
    $this->get(route('tickets.paid', $unpaid))->assertNotFound();
    $this->post(route('tickets.demo.pay', $unpaid))->assertNotFound();
});

it('accepts only signed Stripe webhooks', function () {
    config(['stripe.webhook' => 'whsec_test']);
    $ticket = Ticket::factory()->unpaid()->create(['stripe_session' => 'cs_1']);
    $body = json_encode(['id' => 'evt_1', 'object' => 'event', 'type' => 'checkout.session.completed', 'data' => ['object' => ['id' => 'cs_1', 'object' => 'checkout.session', 'payment_status' => 'paid']]]);
    $send = fn (string $signature) => $this->call('POST', route('stripe.webhook'), [], [], [], ['HTTP_STRIPE_SIGNATURE' => $signature], $body);

    $send('t='.time().',v1=wrong')->assertStatus(400);
    expect($ticket->fresh()->isPaid())->toBeFalse();
    $send('t='.time().',v1='.hash_hmac('sha256', time().'.'.$body, 'whsec_test'))->assertNoContent();
    expect($ticket->fresh()->isPaid())->toBeTrue();
});

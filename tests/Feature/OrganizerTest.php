<?php

use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function member(string $role): User
{
    return User::factory()->create()->assignRole($role);
}
function form(array $over = []): array
{
    return $over + ['title' => 'Concert test', 'category' => 'concert', 'date_start' => now()->addWeek()->format('Y-m-d\TH:i'), 'date_end' => now()->addWeek()->addHours(2)->format('Y-m-d\TH:i'), 'location' => 'Rabat', 'price' => 100, 'capacity' => 50];
}

it('is closed to guests and attendees', function () {
    $this->get(route('organizer.events.index'))->assertRedirect(route('login'));
    $this->actingAs(member('attendee'))->get(route('organizer.events.index'))->assertForbidden();
    $this->get(route('admin.users.index'))->assertForbidden();
});

it('publishes an event and stores the photo under a random name', function () {
    Storage::fake('public');
    $this->actingAs($user = member('organizer'));
    $this->get(route('organizer.events.create'))->assertOk();
    $this->post(route('organizer.events.store'), form(['image' => UploadedFile::fake()->image('../../evil.php.jpg')]))->assertRedirect(route('organizer.events.index'));

    $event = Event::sole();
    expect($event->user_id)->toBe($user->id)->and($event->image)->not->toContain('evil');
    Storage::disk('public')->assertExists($event->image);
    $this->get(route('organizer.events.index'))->assertOk()->assertSee('Concert test');
    $this->get(route('organizer.events.edit', $event))->assertOk();
});

it('refuses invalid events', function (array $bad, string $field) {
    $this->actingAs(member('organizer'))->post(route('organizer.events.store'), form($bad))->assertSessionHasErrors($field);
})->with([
    [['price' => -5], 'price'],
    [['capacity' => 0], 'capacity'],
    [['category' => 'x'], 'category'],
    [['date_start' => '2020-01-01T10:00'], 'date_start'],
    [['date_end' => '2020-01-01T10:00'], 'date_end'],
    [fn () => ['image' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php')], 'image'],
]);

it('keeps organizers away from each other’s events', function () {
    $event = Event::factory()->for(member('organizer'))->create();
    $this->actingAs(member('organizer'));

    $this->get(route('organizer.events.edit', $event))->assertForbidden();
    $this->put(route('organizer.events.update', $event), form())->assertForbidden();
    $this->delete(route('organizer.events.destroy', $event))->assertForbidden();
    $this->get(route('organizer.guests', $event))->assertForbidden();
    $this->get(route('organizer.events.index'))->assertDontSee($event->title);
});

it('lets an admin edit any event without taking it over', function () {
    $event = Event::factory()->for($owner = member('organizer'))->create();
    $this->actingAs(member('admin'))->put(route('organizer.events.update', $event), form(['title' => 'Nouveau titre']))->assertSessionHasNoErrors();

    expect($event->fresh())->title->toBe('Nouveau titre')->user_id->toBe($owner->id);
});

it('protects events that have sold tickets', function () {
    $event = Event::factory()->for($owner = member('organizer'))->create();
    Ticket::factory()->for($event)->create(['quantity' => 5]);
    $this->actingAs($owner);

    $this->delete(route('organizer.events.destroy', $event))->assertSessionHas('error');
    $this->put(route('organizer.events.update', $event), form(['capacity' => 4]))->assertSessionHasErrors('capacity');
    $this->delete(route('profile.destroy'), ['password' => 'password'])->assertSessionHas('error');
    $this->assertModelExists($event);
    $this->assertModelExists($owner);
});

it('counts seats and revenue from paid tickets only', function () {
    $event = Event::factory()->for($owner = member('organizer'))->create(['price' => 100]);
    Ticket::factory()->for($event)->create(['quantity' => 3, 'price' => 100]);
    Ticket::factory()->for($event)->create(['quantity' => 2, 'price' => 80]);
    Ticket::factory()->for($event)->unpaid()->create(['quantity' => 4]);

    $listed = $this->actingAs($owner)->get(route('organizer.events.index'))->assertOk()->viewData('events')->first();
    expect((int) $listed->sold)->toBe(5)->and((int) $listed->revenue)->toBe(460);
});

it('lets each ticket in only once, and only at its own event', function () {
    $event = Event::factory()->for($owner = member('organizer'))->create();
    $ticket = Ticket::factory()->for($event)->create();
    $other = Ticket::factory()->create();
    $unpaid = Ticket::factory()->for($event)->unpaid()->create();
    $this->actingAs($owner);
    $scan = fn (string $code) => $this->post(route('organizer.check-in', $event), ['code' => $code]);

    $scan(strtolower($ticket->prettyCode()))->assertSessionHas('status');
    $scan($ticket->code)->assertSessionHas('error');
    $scan($other->code)->assertSessionHas('error');
    $scan($unpaid->code)->assertSessionHas('error');
    expect($ticket->fresh()->checked_in_at)->not->toBeNull()->and($other->fresh()->checked_in_at)->toBeNull();
    $this->get(route('organizer.guests', $event))->assertOk()->assertSee($ticket->user->name);
});

it('lets an admin change roles, but not their own', function () {
    $this->actingAs($admin = member('admin'));
    $user = member('attendee');

    $this->get(route('admin.users.index'))->assertOk()->assertSee($user->email);
    $this->put(route('admin.users.update', $user), ['role' => 'organizer'])->assertSessionHas('status');
    expect($user->fresh()->roleName())->toBe('organizer');
    $this->put(route('admin.users.update', $admin), ['role' => 'attendee'])->assertForbidden();
    $this->delete(route('admin.users.destroy', $admin))->assertForbidden();
});

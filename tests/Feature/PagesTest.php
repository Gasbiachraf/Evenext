<?php

use App\Mail\ContactMailer;
use App\Models\Event;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

it('shows upcoming events, filters and search', function () {
    Event::factory()->create(['title' => 'Nuit du jazz', 'category' => 'concert', 'location' => 'Tanger']);
    Event::factory()->create(['title' => 'Atelier photo', 'category' => 'workshop', 'price' => 0]);
    Event::factory()->create(['title' => 'Hier soir', 'date_start' => now()->subDay()]);
    $titles = fn (array $q) => $this->get(route('home', $q))->assertOk()->viewData('events')->pluck('title')->sort()->values()->all();

    expect($titles([]))->toBe(['Atelier photo', 'Nuit du jazz'])
        ->and($titles(['q' => 'tanger']))->toBe(['Nuit du jazz'])
        ->and($titles(['q' => '%']))->toBe([])
        ->and($titles(['category' => 'workshop']))->toBe(['Atelier photo'])
        ->and($titles(['category' => 'nope']))->toHaveCount(2)
        ->and($titles(['free' => 1]))->toBe(['Atelier photo']);
});

it('works with no events at all', function () {
    $this->get('/')->assertOk();
    $this->get(route('events.show', 999))->assertNotFound();
});

it('shows a month and ignores a wrong one', function () {
    $event = Event::factory()->create(['date_start' => '2027-03-14 20:00', 'date_end' => '2027-03-14 22:00']);
    $this->get(route('events.calendar', ['month' => '2027-03']))->assertOk()->assertSee($event->title);
    $this->get(route('events.calendar', ['month' => '2027-04']))->assertOk()->assertDontSee($event->title);
    $this->get(route('events.calendar', ['month' => 'x']))->assertOk()->assertSee($event->title);
});

it('escapes what organizers write', function () {
    $event = Event::factory()->create(['title' => '<script>alert(1)</script>', 'description' => '<img onerror=x>']);
    $this->get(route('events.show', $event))->assertOk()->assertDontSee('<script>alert(1)', false)->assertDontSee('<img onerror', false);
});

it('switches language', function () {
    $this->post(route('locale', 'en'))->assertRedirect();
    $this->get('/')->assertSee('Your next night out');
    $this->post(route('locale', 'fr'));
    $this->get('/')->assertSee('Votre prochaine sortie');
    $event = Event::factory()->create(['capacity' => 7]);
    $this->get(route('events.show', $event))->assertSee('7 places restantes');
    $this->post(route('locale', 'en'));
    $this->get(route('events.show', $event))->assertSee('7 seats left');
    $this->post('/locale/xx')->assertNotFound();
});

it('has an English text for every French one', function () {
    $keys = collect([...File::allFiles(resource_path('views')), ...File::allFiles(app_path())])
        ->flatMap(fn ($file) => preg_match_all("/(?:__|trans_choice)\('([^']+)'/", $file->getContents(), $m) ? $m[1] : [])
        ->reject(fn ($key) => str_starts_with($key, 'auth.'))->unique();

    expect($keys->diff(array_keys(json_decode(File::get(lang_path('en.json')), true)))->all())->toBe([]);
});

it('sends the contact form', function () {
    Mail::fake();
    $this->get(route('contact'))->assertOk();
    $this->post(route('contact.store'), ['name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'Bonjour', 'message' => 'Test'])->assertSessionHas('status');
    Mail::assertSent(ContactMailer::class, fn ($mail) => $mail->hasReplyTo('sara@example.com'));
    $this->post(route('contact.store'), ['email' => 'x'])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

it('fills a demo database', function () {
    $this->seed(DatabaseSeeder::class);
    $this->get('/')->assertOk()->assertSee('Nuit du jazz');
    expect(Event::all()->every(fn (Event $e) => $e->remaining() >= 0))->toBeTrue();
});

it('brings visitors back to the event after logging in', function () {
    $event = Event::factory()->create();
    $this->get(route('login', ['next' => $event->id]));
    $this->post('/login', ['email' => $event->user->email, 'password' => 'password'])->assertRedirect(route('events.show', $event));
});

it('ignores a foreign address after logging in', function () {
    $event = Event::factory()->create();
    $this->get('/login?next=https://evil.example');
    $this->post('/login', ['email' => $event->user->email, 'password' => 'password'])->assertRedirect(route('home', absolute: false));
});

it('keeps old accounts and paid tickets when upgrading', function () {
    config(['database.connections.old' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true], 'database.default' => 'old']);
    $this->artisan('migrate', ['--path' => ['database/migrations/0001_01_01_000000_create_users_table.php', 'database/migrations/2024_04_23_144747_create_events_table.php', 'database/migrations/2024_04_23_151306_create_tickets_table.php', 'database/migrations/2024_04_26_092702_create_permission_tables.php']]);
    $now = ['created_at' => now(), 'updated_at' => now()];
    DB::table('users')->insert(['id' => 1, 'name' => 'Old', 'email' => 'old@example.com', 'password' => 'x', 'phone' => '1', 'role' => 'organizer'] + $now);
    DB::table('events')->insert(['id' => 1, 'title' => 'Old event', 'user_id' => 1, 'date_start' => now(), 'date_end' => now(), 'location' => 'Rabat', 'price' => 10, 'image' => 'a.jpg'] + $now);
    foreach ([1, 0] as $i => $paid) {
        DB::table('tickets')->insert(['id' => $i + 1, 'user_id' => 1, 'event_id' => 1, 'ticket_type' => 'normal', 'price' => 10, 'quantity' => 1, 'payedBolean' => $paid] + $now);
    }
    $this->artisan('migrate')->assertSuccessful();

    $event = Event::sole();
    expect($event->user->roleName())->toBe('organizer')->and($event->image)->toBe('img/a.jpg')
        ->and($event->tickets()->paid()->count())->toBe(1)->and($event->tickets()->whereNull('code')->count())->toBe(0);

    config(['database.default' => 'sqlite']);
});

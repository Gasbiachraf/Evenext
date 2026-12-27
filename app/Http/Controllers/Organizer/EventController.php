<?php

namespace App\Http\Controllers\Organizer;

use App\Enums\Category;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()->with('user')
            ->when(! $request->user()->hasRole('admin'), fn ($q) => $q->where('user_id', $request->user()->id))
            ->withSum(['tickets as sold' => fn ($q) => $q->paid()], 'quantity')
            ->withSum(['tickets as revenue' => fn ($q) => $q->paid()], DB::raw('price * quantity'))
            ->orderByDesc('date_start')->get();

        return view('organizer.index', ['events' => $events]);
    }

    public function create(): View
    {
        return view('organizer.form', ['event' => new Event(['category' => Category::Concert, 'price' => 0, 'capacity' => 100])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->user()->events()->create($this->data($request));

        return redirect()->route('organizer.events.index')->with('status', __('Événement publié.'));
    }

    public function edit(Event $event): View
    {
        Gate::authorize('manage', $event);

        return view('organizer.form', ['event' => $event]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        $data = $this->data($request, $event);
        $held = $event->capacity - $event->remaining();
        if ($data['capacity'] < $held) {
            throw ValidationException::withMessages(['capacity' => __('Déjà :count places vendues ou en cours de paiement.', ['count' => $held])]);
        }
        $old = $event->image;
        $event->update($data);
        if ($old && $old !== $event->image) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('organizer.events.index')->with('status', __('Événement modifié.'));
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);
        if ($event->tickets()->holding()->exists()) {
            return back()->with('error', __('Impossible de supprimer : des billets sont déjà vendus.'));
        }
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }
        $event->delete();

        return back()->with('status', __('Événement supprimé.'));
    }

    private function data(Request $request, ?Event $event = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', Rule::enum(Category::class)],
            'date_start' => ['required', 'date', ...($event ? [] : ['after:now'])],
            'date_end' => ['required', 'date', 'after:date_start'],
            'location' => ['required', 'string', 'max:160'],
            'price' => ['required', 'integer', 'between:0,20000'],
            'capacity' => ['required', 'integer', 'between:1,50000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);
        unset($data['image']);
        if ($request->hasFile('image')) {
            // store() picks a random name: the visitor's file name is never used.
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        return $data;
    }
}

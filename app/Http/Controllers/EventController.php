<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Services\Checkout;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->limit(80, '')->value());
        $category = Category::tryFrom($request->string('category')->value());
        $free = $request->boolean('free');

        $events = Event::query()->upcoming()->withHeld()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.preg_replace('/[!%_]/', '!$0', $search).'%';
                $query->where(fn ($q) => $q->whereRaw("title like ? escape '!'", [$like])->orWhereRaw("location like ? escape '!'", [$like]));
            })
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($free, fn ($query) => $query->where('price', 0))
            ->paginate(8)->withQueryString();

        return view('events.index', [
            'events' => $events,
            'next' => Event::query()->upcoming()->withHeld()->first(),
            'search' => $search,
            'category' => $category,
            'free' => $free,
        ]);
    }

    public function show(Event $event, Checkout $checkout): View
    {
        return view('events.show', [
            'event' => $event,
            'remaining' => $event->remaining(),
            'max' => min(Ticket::MAX, $event->remaining()),
            'demo' => $checkout->isDemo(),
        ]);
    }

    public function calendar(Request $request): View
    {
        $month = $request->string('month')->value();
        $first = preg_match('/^20\d\d-(0[1-9]|1[0-2])$/', $month) ? Carbon::createFromFormat('!Y-m', $month) : (Event::query()->upcoming()->first()?->date_start ?? now())->copy()->startOfMonth();

        return view('events.calendar', [
            'first' => $first,
            'days' => $first->copy()->startOfWeek(Carbon::MONDAY)->daysUntil($first->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY)),
            'events' => Event::whereBetween('date_start', [$first, $first->copy()->endOfMonth()])->orderBy('date_start')->get()
                ->groupBy(fn (Event $event) => $event->date_start->toDateString()),
        ]);
    }
}

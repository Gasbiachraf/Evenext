<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /** Organizers manage their own events; admins manage all of them. */
    public function manage(User $user, Event $event): bool
    {
        return $user->hasRole('admin') || ($user->hasRole('organizer') && $event->user_id === $user->id);
    }
}

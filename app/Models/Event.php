<?php

namespace App\Models;

use App\Enums\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'category', 'date_start', 'date_end', 'location', 'price', 'capacity', 'image'];

    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'date_start' => 'datetime',
            'date_end' => 'datetime',
            'price' => 'integer',
            'capacity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('date_start', '>', now())->orderBy('date_start');
    }

    /** Adds "held", the number of seats that are paid or being paid for. */
    public function scopeWithHeld(Builder $query): void
    {
        $query->withSum(['tickets as held' => fn (Builder $q) => $q->holding()], 'quantity');
    }

    public function remaining(): int
    {
        $held = array_key_exists('held', $this->attributes)
            ? $this->attributes['held']
            : $this->tickets()->holding()->sum('quantity');

        return max(0, $this->capacity - (int) $held);
    }

    public function isPast(): bool
    {
        return $this->date_start->isPast();
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}

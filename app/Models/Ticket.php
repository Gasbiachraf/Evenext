<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One order: a single code that lets "quantity" people in. */
class Ticket extends Model
{
    use HasFactory;

    /** Unpaid seats are kept this long, in minutes: a little more than the Stripe page lives. */
    public const HOLD = 35;

    public const MAX = 10;

    protected $fillable = ['user_id', 'price', 'quantity'];

    protected static function booted(): void
    {
        static::creating(fn (Ticket $ticket) => $ticket->code ??= self::newCode());
    }

    protected function casts(): array
    {
        return ['paid_at' => 'datetime', 'checked_in_at' => 'datetime', 'price' => 'integer', 'quantity' => 'integer'];
    }

    /** Letters and digits that cannot be confused when read aloud. */
    public static function newCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = collect(range(1, 8))->map(fn () => $alphabet[random_int(0, 31)])->implode('');
        } while (self::where('code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scopePaid(Builder $query): void
    {
        $query->whereNotNull('paid_at');
    }

    public function scopeHolding(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q->whereNotNull('paid_at')->orWhere('tickets.created_at', '>', now()->subMinutes(self::HOLD)));
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function isExpired(): bool
    {
        return ! $this->isPaid() && $this->created_at->lte(now()->subMinutes(self::HOLD));
    }

    public function total(): int
    {
        return $this->price * $this->quantity;
    }

    public function markPaid(): void
    {
        if (! $this->isPaid()) {
            $this->forceFill(['paid_at' => now()])->save();
        }
    }

    public function prettyCode(): string
    {
        return substr($this->code, 0, 4).' '.substr($this->code, 4);
    }
}

<?php

namespace App\Enums;

enum Category: string
{
    case Concert = 'concert';
    case Conference = 'conference';
    case Workshop = 'workshop';
    case Show = 'show';
    case Sport = 'sport';

    public function label(): string
    {
        return match ($this) {
            self::Concert => __('Concert'),
            self::Conference => __('Conférence'),
            self::Workshop => __('Atelier'),
            self::Show => __('Spectacle'),
            self::Sport => __('Sport'),
        };
    }

    /** Colour of the ticket stub. Navy text stays readable on all of them. */
    public function color(): string
    {
        return match ($this) {
            self::Concert => '#ff8a6b',
            self::Conference => '#7cc4ff',
            self::Workshop => '#ffd147',
            self::Show => '#c7adff',
            self::Sport => '#7fdca4',
        };
    }
}

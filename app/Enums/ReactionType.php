<?php

namespace App\Enums;

// Backed Enums are used to represent a fixed set of typed constants—such as order statuses or user roles—eliminating fragile "magic strings" across your database, models, validation, and routes

enum ReactionType: string
{
    case Like  = 'like';
    case Love  = 'love';
    case Laugh = 'laugh';
    case Wow   = 'wow';
    case Sad   = 'sad';
    case Angry = 'angry';

    public function emoji(): string
    {
        // $this (the current ReactionType instance).
        return match ($this) {
            self::Like  => '👍',
            self::Love  => '❤️',
            self::Laugh => '😂',
            self::Wow   => '😮',
            self::Sad   => '😢',
            self::Angry => '😠',
        };
    }

    // translation helper to fetch the localized text from lang/<locale>/reactions.php
    public function label(): string
    {
        return __('reactions.' . $this->value);
    }
}

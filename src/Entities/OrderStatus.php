<?php
declare(strict_types=1);
namespace App\Entities;

enum OrderStatus: string
{
    case New = 'new';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Done = 'done';
    case Cancelled = 'cancelled';

  
    public function canTransitionTo(self $to): bool
    {
        return match ($this) {
            self::New => in_array($to, [self::Paid, self::Cancelled], true),
            self::Paid => in_array($to, [self::Shipped, self::Cancelled], true),
            self::Shipped => $to === self::Done,
            self::Done, self::Cancelled => false,
        };
    }
}

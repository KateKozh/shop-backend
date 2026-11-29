<?php
declare(strict_types=1);
namespace App\Entities;

enum DeliveryMethod: string
{
    case Post = 'post';
    case Avito = 'avito';
    case Cdek = 'cdek';

    public function label(): string
    {
        return match ($this) {
            self::Post => 'Почта России',
            self::Avito => 'Авито Доставка',
            self::Cdek => 'СДЭК',
        };
    }
}

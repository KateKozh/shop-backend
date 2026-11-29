<?php
declare(strict_types=1);
namespace App\Entities;

enum Role: string
{
    case Customer = 'customer';
    case Admin = 'admin';
}

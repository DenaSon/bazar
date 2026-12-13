<?php

namespace App\Enums;

enum AccountRole: string
{
    case User = 'user';
    case Seller = 'seller';
    case Admin = 'admin';
}

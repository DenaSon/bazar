<?php

namespace App\Enums;

enum ListingPriceType: string
{
    case Fixed = 'fixed';
    case Negotiable = 'negotiable';
}

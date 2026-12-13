<?php

namespace App\Enums;

enum ListingStatus: string
{
    case PendingReview = 'pending_review';
    case Published = 'published';
    case Rejected = 'rejected';
    case Expired = 'expired';
    case Inactive = 'inactive';
}

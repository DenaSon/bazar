<?php

namespace App\Enums;

enum AccessPermission: string
{
    case AdminAccess = 'admin.access';
    case SellerAccess = 'seller.access';
    case TaxonomyManage = 'taxonomy.manage';
    case ListingsCreate = 'listings.create';
    case ListingsViewOwn = 'listings.view-own';
    case ListingsUpdateOwn = 'listings.update-own';
    case ListingsDeactivateOwn = 'listings.deactivate-own';
    case ListingsRenewOwn = 'listings.renew-own';
    case ListingsViewAny = 'listings.view-any';
    case ListingsUpdateAny = 'listings.update-any';
    case ListingsDeactivateAny = 'listings.deactivate-any';
    case ListingsModerate = 'listings.moderate';

    /** @return list<self> */
    public static function forRole(AccountRole $role): array
    {
        $own = [
            self::ListingsCreate,
            self::ListingsViewOwn,
            self::ListingsUpdateOwn,
            self::ListingsDeactivateOwn,
            self::ListingsRenewOwn,
        ];

        return match ($role) {
            AccountRole::User => $own,
            AccountRole::Seller => [...$own, self::SellerAccess],
            AccountRole::Admin => [
                ...$own,
                self::AdminAccess,
                self::TaxonomyManage,
                self::ListingsViewAny,
                self::ListingsUpdateAny,
                self::ListingsDeactivateAny,
                self::ListingsModerate,
            ],
        };
    }
}

<?php

namespace App\Modules\Store\Support;

use App\Modules\Settings\Models\Setting;

class Store
{
    /** The store is closed until the owner switches it on in Admin > Settings. */
    public static function enabled(): bool
    {
        return Setting::value('store_enabled') === '1';
    }
}

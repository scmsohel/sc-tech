<?php

namespace App\Modules\Store\Models;

use Illuminate\Database\Eloquent\Model;

/** One row per file download (for the per-order limit and for checking abuse). */
class Download extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['order_id', 'product_id', 'file_index', 'ip'];
}
